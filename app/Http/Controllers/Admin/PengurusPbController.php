<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengurusPb;
use App\Models\Wilayah;
use App\Models\User;
use App\Models\Cabor;
use App\Models\Atlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PengurusPbController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = PengurusPb::with(['cabors', 'regency', 'verification.verifier']);

        if ($user->hasRole('pemprov')) {
            $kode = $user->kode_pemprov;
            if ($kode) {
                $idPengurus = intval(substr($kode, -3));
                $query->where('id', $idPengurus);
            } else {
                $query->where('id', 0);
            }
        }

        if ($request->has('search') && !empty($request->search)) {
            $keyword = $request->search;
            $query->where(function($q) use ($keyword) {
                $q->where('nama_singkat', 'LIKE', "%{$keyword}%")
                  ->orWhere('nama_lengkap', 'LIKE', "%{$keyword}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status == 'pending') {
                $query->where(function($q) {
                    $q->whereDoesntHave('verification')
                      ->orWhereHas('verification', function($subQ) {
                          $subQ->where('status', 'pending');
                      });
                });
            } else {
                $query->whereHas('verification', function($q) use ($request) {
                    $q->where('status', $request->status);
                });
            }
        }

        $items = $query->latest()->paginate(20)->withQueryString();

        $totalPengurus = PengurusPb::count();
        
        $totalVerified = PengurusPb::whereHas('verification', function($q) {
            $q->where('status', 'verified');
        })->count();

        $totalPending = PengurusPb::where(function($q) {
            $q->whereDoesntHave('verification')
              ->orWhereHas('verification', function($subQ) {
                  $subQ->where('status', 'pending');
              });
        })->count();

        return view('admin.pengurus-pb.index', compact('items', 'totalPengurus', 'totalVerified', 'totalPending'));
    }

    public function create()
    {
        if (Auth::user()->hasRole('pemprov')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menambah data.');
        }

        $provinces = Wilayah::whereRaw('CHAR_LENGTH(kode) = 2')->orderBy('nama', 'asc')->get();

        return view('admin.pengurus-pb.create', [
            'provinces' => $provinces,
            'pengurusPb' => new PengurusPb() 
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_singkat' => 'required|string|max:50',
            'nama_lengkap' => 'required|string|max:255',
            'email_resmi'  => 'required|email|unique:users,email',
            'logo'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'file_sk'      => 'nullable|mimes:pdf|max:5120',
            'password'     => 'required|min:6|confirmed',
            'province_id'  => 'nullable',
        ]);

        DB::beginTransaction();

        try {
            $data = $request->except(['password', 'password_confirmation']);

            if ($request->hasFile('logo')) {
                $data['logo'] = $request->file('logo')->store('uploads/logo_cabor', 'public');
            }
            if ($request->hasFile('file_sk')) {
                $data['file_sk'] = $request->file('file_sk')->store('uploads/sk_cabor', 'public');
            }

            $pengurus = PengurusPb::create($data);

            $prefix = '630';
            $roleCode = '01';
            $idPadded = str_pad($pengurus->id, 3, '0', STR_PAD_LEFT);
            $kodePemprov = $prefix . $roleCode . $idPadded;

            $user = User::create([
                'name'          => $pengurus->nama_singkat,
                'email'         => $pengurus->email_resmi,
                'password'      => Hash::make($request->password),
                'kode_pemprov'  => $kodePemprov,
                'user_id'       => $kodePemprov,
                'avatar_path'   => $pengurus->logo ?? null,
            ]);

            try {
                $user->assignRole('pemprov');
            } catch (\Exception $e) {}

            DB::commit();

            return redirect()->route('admin.pengurus-pb.index')
                ->with('success', 'Data Pengurus disimpan & Akun Login otomatis dibuat. ID Login: <b>' . $kodePemprov . '</b>');

        } catch (\Exception $e) {
            DB::rollBack();
            if (isset($data['logo'])) Storage::disk('public')->delete($data['logo']);
            if (isset($data['file_sk'])) Storage::disk('public')->delete($data['file_sk']);

            return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage())->withInput();
        }
    }

    public function show(PengurusPb $pengurusPb, Request $request)
    {
        $userAuth = Auth::user();
        if ($userAuth->hasRole('pemprov')) {
            $idPengurusUser = intval(substr($userAuth->kode_pemprov, -3));
            if ($pengurusPb->id != $idPengurusUser) {
                return redirect()->route('admin.pengurus-pb.index')->with('error', 'Akses ditolak.');
            }
        }

        $pengurusPb->load(['province', 'regency', 'district', 'village', 'verification.verifier']);

        $tab = $request->query('tab', 'profil'); 
        $activeTab = $tab;

        $cabors = null;
        $atlets = null;
        $caborsList = null;

        if ($activeTab == 'cabor') {
            $cabors = Cabor::with(['nomors.spesialis'])
                        ->where('pengurus_pbs_id', $pengurusPb->id)
                        ->when($request->search, function($q) use ($request) {
                            $q->where('nama_cabor', 'like', '%'.$request->search.'%');
                        })
                        ->paginate(10);
        }

        if ($activeTab == 'atlet') {
            $caborIds = Cabor::where('pengurus_pbs_id', $pengurusPb->id)->pluck('id');
            
            $caborsList = Cabor::where('pengurus_pbs_id', $pengurusPb->id)
                            ->select('id', 'nama_cabor')
                            ->orderBy('nama_cabor')->get();

            $atlets = Atlet::with(['cabors', 'nomors', 'kategori', 'user'])
                        ->whereHas('cabors', function($q) use ($caborIds) {
                            $q->whereIn('cabors.id', $caborIds);
                        })
                        ->when($request->cabor_id, function($q) use ($request) {
                            $q->whereHas('cabors', function($subQ) use ($request) {
                                $subQ->where('cabors.id', $request->cabor_id);
                            });
                        })
                        ->when($request->search, function($q) use ($request) {
                            $q->where('nama_lengkap', 'like', '%'.$request->search.'%');
                        })
                        ->paginate(10);
        }

        $provinces = Wilayah::whereRaw('CHAR_LENGTH(kode) = 2')->orderBy('nama', 'asc')->get();

        return view('admin.pengurus-pb.show', compact(
            'pengurusPb', 'activeTab', 'cabors', 'atlets', 'caborsList', 'provinces'
        ));
    }

    public function edit(PengurusPb $pengurusPb)
    {
        $user = Auth::user();
        if ($user->hasRole('pemprov')) {
            $idPengurusUser = intval(substr($user->kode_pemprov, -3));
            if ($pengurusPb->id != $idPengurusUser) {
                return redirect()->route('admin.pengurus-pb.index')->with('error', 'Anda tidak berhak mengedit data ini.');
            }
        }

        $provinces = Wilayah::whereRaw('CHAR_LENGTH(kode) = 2')->orderBy('nama', 'asc')->get();

        return view('admin.pengurus-pb.edit', compact('pengurusPb', 'provinces'));
    }

    public function update(Request $request, PengurusPb $pengurusPb)
    {
        $userAuth = Auth::user();
        if ($userAuth->hasRole('pemprov')) {
            $idPengurusUser = intval(substr($userAuth->kode_pemprov, -3));
            if ($pengurusPb->id != $idPengurusUser) {
                return abort(403);
            }
        }

        $request->validate([
            'nama_singkat' => 'required|string|max:50',
            'nama_lengkap' => 'required|string|max:255',
            'email_resmi'  => 'required|email',
            'password'     => 'nullable|min:6|confirmed',
            'logo'         => 'nullable|image|max:2048',
            'file_sk'      => 'nullable|mimes:pdf|max:5120',
        ]);

        DB::beginTransaction();

        try {
            $data = $request->except(['password', 'password_confirmation']);

            if ($request->hasFile('logo')) {
                if ($pengurusPb->logo && Storage::disk('public')->exists($pengurusPb->logo)) {
                    Storage::disk('public')->delete($pengurusPb->logo);
                }
                $data['logo'] = $request->file('logo')->store('uploads/logo_cabor', 'public');
            }
            if ($request->hasFile('file_sk')) {
                if ($pengurusPb->file_sk && Storage::disk('public')->exists($pengurusPb->file_sk)) {
                    Storage::disk('public')->delete($pengurusPb->file_sk);
                }
                $data['file_sk'] = $request->file('file_sk')->store('uploads/sk_cabor', 'public');
            }

            $pengurusPb->update($data);

            $user = User::where('email', $pengurusPb->email_resmi)
                        ->orWhere('kode_pemprov', 'LIKE', '%'.str_pad($pengurusPb->id, 3, '0', STR_PAD_LEFT))
                        ->first();

            if ($user) {
                $userUpdate = [
                    'name'  => $request->nama_singkat,
                    'email' => $request->email_resmi,
                ];
                
                if (isset($data['logo'])) {
                    $userUpdate['avatar_path'] = $data['logo'];
                }

                if ($request->filled('password')) {
                    $userUpdate['password'] = Hash::make($request->password);
                }

                $user->update($userUpdate);
            }

            DB::commit();
            return redirect()->route('admin.pengurus-pb.index')->with('success', 'Data diperbarui & Akun disinkronisasi.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy(PengurusPb $pengurusPb)
    {
        if (Auth::user()->hasRole('pemprov')) {
             return redirect()->back()->with('error', 'Anda tidak memiliki hak akses untuk menghapus data.');
        }

        if ($pengurusPb->logo && Storage::disk('public')->exists($pengurusPb->logo)) {
            Storage::disk('public')->delete($pengurusPb->logo);
        }
        if ($pengurusPb->file_sk && Storage::disk('public')->exists($pengurusPb->file_sk)) {
            Storage::disk('public')->delete($pengurusPb->file_sk);
        }

        $user = User::where('email', $pengurusPb->email_resmi)
                    ->orWhere('kode_pemprov', 'LIKE', '%'.str_pad($pengurusPb->id, 3, '0', STR_PAD_LEFT))
                    ->first();
        if ($user) {
            $user->delete();
        }

        $pengurusPb->delete();

        return redirect()->route('admin.pengurus-pb.index')
            ->with('success', 'Data Pengurus & Akun Login berhasil dihapus permanen.');
    }
}