<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cabor;
use App\Models\User;
use App\Models\PengurusPb;
use App\Models\CaborNomor;
use App\Models\CaborSpesialis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CaborController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->search;
        
        $query = Cabor::with(['pengurusPb', 'nomors.spesialis', 'verification.verifier']);

        $isPemprov = $user->hasRole('pemprov');
        $isCabor = $user->hasRole('cabor');
        $pemprovId = null;
        $caborId = null;

        if ($isPemprov && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $query->where('pengurus_pbs_id', $pemprovId);
        }
        
        if ($isCabor && $user->kode_cabor) {
            $caborId = intval(substr($user->kode_cabor, -3));
            $query->where('id', $caborId);
        }

        if ($search) {
            $query->where('nama_cabor', 'LIKE', "%{$search}%");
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

        $items = $query->latest()->paginate(10)->withQueryString();

        if ($isPemprov && $pemprovId) {
            $totalCabor      = Cabor::where('pengurus_pbs_id', $pemprovId)->count();
            
            $caborIds        = Cabor::where('pengurus_pbs_id', $pemprovId)->pluck('id');
            $caborUserIds    = Cabor::where('pengurus_pbs_id', $pemprovId)->pluck('user_id');
            
            $totalUser       = User::whereIn('id', $caborUserIds)->count();
            $totalNomor      = CaborNomor::whereIn('cabor_id', $caborIds)->count();
            
            $totalSpesialis = CaborSpesialis::whereHas('nomor', function($q) use ($caborIds) {
                                $q->whereIn('cabor_id', $caborIds);
                            })->count();
        } 
        elseif ($isCabor && $caborId) {
            $totalCabor      = 1;
            $totalUser       = 1;
            $totalNomor      = CaborNomor::where('cabor_id', $caborId)->count();
            $totalSpesialis  = CaborSpesialis::whereHas('nomor', function($q) use ($caborId) {
                                $q->where('cabor_id', $caborId);
                            })->count();
        }
        else {
            $totalCabor      = Cabor::count();
            $totalUser       = \App\Models\User::role('cabor')->count(); 
            $totalNomor      = CaborNomor::count();
            $totalSpesialis  = CaborSpesialis::count();
        }

        return view('admin.cabor.index', compact(
            'items', 'search', 'totalCabor', 'totalUser', 'totalNomor', 'totalSpesialis'
        ));
    }

    public function create()
    {
        $user = Auth::user();
        
        if ($user->hasRole('cabor')) {
            return redirect()->route('admin.cabor.index')->with('error', 'Akses Ditolak.');
        }

        $query = PengurusPb::select('id', 'nama_singkat', 'nama_lengkap');

        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $query->where('id', $pemprovId);
        }

        $pengurusPbs = $query->get();
        return view('admin.cabor.create', compact('pengurusPbs'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->hasRole('pemprov')) {
             $pemprovId = intval(substr(Auth::user()->kode_pemprov, -3));
             $request->merge(['pengurus_pbs_id' => $pemprovId]); 
        }

        $request->validate([
            'nama_cabor'        => 'required|string|max:255|unique:cabors,nama_cabor',
            'pengurus_pbs_id'   => 'required|exists:pengurus_pbs,id',
            'email'             => 'required|email|unique:users,email',
            'gambar'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'password'          => 'required|min:6|confirmed',
            'nomors'            => 'nullable|array',
            'nomors.*.no_cabor' => 'required_with:nomors|string|max:100',
        ]);

        DB::beginTransaction();
        try {
            $caborData = [
                'nama_cabor'      => strtoupper($request->nama_cabor),
                'pengurus_pbs_id' => $request->pengurus_pbs_id,
                'email'           => $request->email, 
            ];

            if ($request->hasFile('gambar')) {
                $caborData['gambar'] = $request->file('gambar')->store('cabors', 'public');
            }

            $cabor = Cabor::create($caborData);

            if ($request->has('nomors')) {
                foreach ($request->nomors as $nomorData) {
                    if (!empty($nomorData['no_cabor'])) {
                        $newNomor = $cabor->nomors()->create([
                            'no_cabor' => $nomorData['no_cabor']
                        ]);

                        if (isset($nomorData['spesialis']) && is_array($nomorData['spesialis'])) {
                            foreach ($nomorData['spesialis'] as $spesialisNama) {
                                if (!empty($spesialisNama)) {
                                    $newNomor->spesialis()->create(['spesialis' => $spesialisNama]);
                                }
                            }
                        }
                    }
                }
            }

            $kodeLogin = "63009" . str_pad($cabor->id, 3, "0", STR_PAD_LEFT);
            $user = User::create([
                'name'        => "Admin " . $cabor->nama_cabor,
                'email'       => $request->email,
                'password'    => Hash::make($request->password), 
                'kode_cabor'  => $kodeLogin, 
                'user_id'     => $kodeLogin,
                'avatar_path' => $caborData['gambar'] ?? null,
            ]);

            if (method_exists($user, 'assignRole')) {
                try { $user->assignRole('cabor'); } catch (\Exception $e) {}
            }

            $cabor->update(['user_id' => $user->id]);

            DB::commit();
            return redirect()->route('admin.cabor.index')->with('success', "Cabor berhasil dibuat.");

        } catch (\Exception $e) {
            DB::rollBack();
            if (isset($caborData['gambar'])) Storage::disk('public')->delete($caborData['gambar']);
            return back()->withInput()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $user = Auth::user();
        $cabor = Cabor::with(['pengurusPb', 'nomors.spesialis', 'verification.verifier']) 
                      ->withCount(['atlets', 'pelatih', 'nomors'])
                      ->findOrFail($id);

        if ($user->hasRole('pemprov')) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            if ($cabor->pengurus_pbs_id != $pemprovId) {
                return redirect()->route('admin.cabor.index')->with('error', 'Akses Ditolak.');
            }
        }
        
        if ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborId = intval(substr($user->kode_cabor, -3));
            if ($cabor->id != $caborId) {
                return redirect()->route('admin.cabor.index')->with('error', 'Akses Ditolak. Ini bukan data Cabor Anda.');
            }
        }
        
        $pengurusPbs = PengurusPb::select('id', 'nama_singkat', 'nama_lengkap')->get();

        return view('admin.cabor.show', compact('cabor', 'pengurusPbs'));
    }

    public function edit(Cabor $cabor)
    {
        $user = Auth::user();
        if ($user->hasRole('pemprov')) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            if ($cabor->pengurus_pbs_id != $pemprovId) {
                return redirect()->route('admin.cabor.index')->with('error', 'Akses Ditolak: Bukan Cabor Binaan Anda.');
            }
        }
        
        if ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborId = intval(substr($user->kode_cabor, -3));
            if ($cabor->id != $caborId) {
                return redirect()->route('admin.cabor.index')->with('error', 'Akses Ditolak.');
            }
        }

        $query = PengurusPb::select('id', 'nama_singkat', 'nama_lengkap');
        
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $query->where('id', $pemprovId);
        }

        $pengurusPbs = $query->get();
        $cabor->load('nomors.spesialis');
        
        return view('admin.cabor.edit', compact('cabor', 'pengurusPbs'));
    }

    public function update(Request $request, Cabor $cabor)
    {
        $user = Auth::user();
        if ($user->hasRole('pemprov')) {
             $pemprovId = intval(substr($user->kode_pemprov, -3));
             if ($cabor->pengurus_pbs_id != $pemprovId) {
                 return abort(403, 'Unauthorized action.');
             }
             $request->merge(['pengurus_pbs_id' => $pemprovId]); 
        }
        
        if ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborId = intval(substr($user->kode_cabor, -3));
            if ($cabor->id != $caborId) {
                return abort(403, 'Unauthorized action.');
            }
        }

        $request->validate([
            'nama_cabor'        => 'required|string|max:150|unique:cabors,nama_cabor,' . $cabor->id,
            'pengurus_pbs_id'   => 'required|exists:pengurus_pbs,id',
            'email'             => 'required|email', 
            'password'          => 'nullable|string|min:6|confirmed',
            'gambar'            => 'nullable|image|max:2048',
            'nomors'            => 'nullable|array',
        ]);

        DB::beginTransaction();
        try {
            $caborData = [
                'nama_cabor'      => strtoupper($request->nama_cabor),
                'pengurus_pbs_id' => $request->pengurus_pbs_id,
                'email'           => $request->email,
            ];
            
            if ($request->hasFile('gambar')) {
                if ($cabor->gambar && Storage::disk('public')->exists($cabor->gambar)) {
                    Storage::disk('public')->delete($cabor->gambar);
                }
                $caborData['gambar'] = $request->file('gambar')->store('cabors', 'public');
            }
            $cabor->update($caborData);
            
            $submittedNomorIds = [];

            if ($request->has('nomors')) {
                foreach ($request->nomors as $key => $nomorData) {
                    if (!empty($nomorData['no_cabor'])) {
                        
                        if (isset($nomorData['id']) && !empty($nomorData['id'])) {
                            $nomor = CaborNomor::find($nomorData['id']);
                            if($nomor) {
                                $nomor->update(['no_cabor' => $nomorData['no_cabor']]);
                                $submittedNomorIds[] = $nomor->id;

                                $this->syncSpesialis($nomor, $nomorData);
                            }
                        } else {
                            $newNomor = $cabor->nomors()->create([
                                'no_cabor' => $nomorData['no_cabor']
                            ]);
                            $submittedNomorIds[] = $newNomor->id;

                            if (isset($nomorData['spesialis']) && is_array($nomorData['spesialis'])) {
                                foreach ($nomorData['spesialis'] as $spesialisNama) {
                                    if (!empty($spesialisNama)) {
                                        $newNomor->spesialis()->create(['spesialis' => $spesialisNama]);
                                    }
                                }
                            }
                        }
                    }
                }
            }

            $cabor->nomors()->whereNotIn('id', $submittedNomorIds)->delete();

            $kodeLogin = "63009" . str_pad($cabor->id, 3, "0", STR_PAD_LEFT);
            $userAkun = User::find($cabor->user_id) ?? User::where('kode_cabor', $kodeLogin)->first();

            $userData = [
                'name'       => "Admin " . $request->nama_cabor,
                'email'      => $request->email,
                'kode_cabor' => $kodeLogin,
            ];

            if (isset($caborData['gambar'])) {
                $userData['avatar_path'] = $caborData['gambar'];
            }

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            if ($userAkun) {
                $userAkun->update($userData);
            } else {
                $userData['password'] = Hash::make($request->password ?? $kodeLogin);
                $userData['user_id']  = $kodeLogin;
                $newUser = User::create($userData);
                try { $newUser->assignRole('cabor'); } catch (\Exception $e) {}
                $cabor->update(['user_id' => $newUser->id]);
            }

            DB::commit();
            return redirect()->route('admin.cabor.index')->with('success', 'Data Cabor berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    private function syncSpesialis($nomor, $nomorData)
    {
        $submittedSpesialisIds = [];

        if (isset($nomorData['spesialis']) && is_array($nomorData['spesialis'])) {
            foreach ($nomorData['spesialis'] as $index => $namaSpesialis) {
                if (!empty($namaSpesialis)) {
                    $spesialisId = $nomorData['spesialis_ids'][$index] ?? null;

                    if ($spesialisId) {
                        $spes = CaborSpesialis::find($spesialisId);
                        if ($spes) {
                            $spes->update(['spesialis' => $namaSpesialis]);
                            $submittedSpesialisIds[] = $spes->id;
                        }
                    } else {
                        $newSpes = $nomor->spesialis()->create(['spesialis' => $namaSpesialis]);
                        $submittedSpesialisIds[] = $newSpes->id;
                    }
                }
            }
        }

        $nomor->spesialis()->whereNotIn('id', $submittedSpesialisIds)->delete();
    }

    public function destroy(Cabor $cabor)
    {
        $user = Auth::user();
        if ($user->hasRole('pemprov')) {
             $pemprovId = intval(substr($user->kode_pemprov, -3));
             if ($cabor->pengurus_pbs_id != $pemprovId) {
                 return abort(403);
             }
        }
        if ($user->hasRole('cabor')) {
            return abort(403, 'Anda tidak memiliki hak akses untuk menghapus data ini.');
        }

        DB::beginTransaction();
        try {
            if ($cabor->user_id) User::where('id', $cabor->user_id)->delete();
            if ($cabor->gambar && Storage::disk('public')->exists($cabor->gambar)) {
                Storage::disk('public')->delete($cabor->gambar);
            }
            $cabor->delete();
            DB::commit();
            return redirect()->route('admin.cabor.index')->with('success', "Data berhasil dihapus.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal hapus.');
        }
    }
}