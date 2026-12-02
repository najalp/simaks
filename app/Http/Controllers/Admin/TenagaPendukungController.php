<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Cabor;
use App\Models\Wilayah;
use App\Models\TenagaPendukung;
use App\Models\MasterPeranPendukung; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Imports\TpImport;
use App\Exports\TpExport;
use Maatwebsite\Excel\Facades\Excel;

class TenagaPendukungController extends Controller
{
    private function checkAccess($user, TenagaPendukung $tenaga)
    {
        if ($user->hasRole(['admin', 'super-admin'])) return true;

        $tenagaCaborIds = $tenaga->cabors()->pluck('cabors.id')->toArray();

        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            if (empty($tenagaCaborIds)) return true; 
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $pemprovCaborIds = Cabor::where('pengurus_pbs_id', $pemprovId)->pluck('id')->toArray();
            if (count(array_intersect($pemprovCaborIds, $tenagaCaborIds)) > 0) return true;
        } 
        elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborId = intval(substr($user->kode_cabor, -3));
            if (in_array($caborId, $tenagaCaborIds)) return true;
        }
        
        abort(403, 'Akses Ditolak. Data Tenaga Pendukung ini tidak berada di bawah wewenang Cabang Olahraga Anda.');
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $q = trim($request->q ?? '');
        $status = $request->status;

        $query = TenagaPendukung::with(['user', 'cabors', 'verification.verifier']);
        $baseStatQuery = TenagaPendukung::query();

        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            
            $query->where(function($q) use ($pemprovId) {
                $q->whereHas('cabors', function($qCabor) use ($pemprovId) {
                    $qCabor->where('cabors.pengurus_pbs_id', $pemprovId);
                })->orWhereDoesntHave('cabors');
            });
            
            $baseStatQuery->where(function($q) use ($pemprovId) {
                $q->whereHas('cabors', function($qCabor) use ($pemprovId) {
                    $qCabor->where('cabors.pengurus_pbs_id', $pemprovId);
                })->orWhereDoesntHave('cabors');
            });
        } 
        elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborId = intval(substr($user->kode_cabor, -3));
            
            $query->whereHas('cabors', function($q) use ($caborId) {
                $q->where('cabors.id', $caborId);
            });
            
            $baseStatQuery->whereHas('cabors', function($q) use ($caborId) {
                $q->where('cabors.id', $caborId);
            });
        }

        if ($q) {
            $query->where(function ($qry) use ($q) {
                $qry->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('peran', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('nomor_hp', 'like', "%{$q}%")
                    ->orWhere('nik', 'like', "%{$q}%");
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

        $items = $query->orderBy('nama_lengkap')->paginate(15)->withQueryString();

        $totalTenaga = (clone $baseStatQuery)->count();
        $totalPutra  = (clone $baseStatQuery)->where('gender', 'putra')->count();
        $totalPutri  = (clone $baseStatQuery)->where('gender', 'putri')->count();

        $caborQuery = Cabor::orderBy('nama_cabor');
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $caborQuery->where('pengurus_pbs_id', $pemprovId);
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborId = intval(substr($user->kode_cabor, -3));
            $caborQuery->where('id', $caborId);
        }
        $cabors = $caborQuery->get();

        $masterPerans = MasterPeranPendukung::orderBy('kategori_tim', 'asc')->orderBy('nama_peran', 'asc')->get();

        return view('admin.tenaga_pendukung.index', compact(
            'items', 'q', 'totalTenaga', 'totalPutra', 'totalPutri', 'cabors', 'masterPerans'
        ));
    }

    public function create()
    {
        $user = Auth::user();
        
        $caborQuery = Cabor::with('pengurusPb')->orderBy('nama_cabor');
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $caborQuery->where('pengurus_pbs_id', $pemprovId);
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborQuery->where('id', intval(substr($user->kode_cabor, -3)));
        }
        $cabors = $caborQuery->get();

        $provinces = Wilayah::whereRaw('CHAR_LENGTH(kode) = 2')->orderBy('nama')->get();
        $roles = Role::where('guard_name', 'web')->get();

        $masterPerans = MasterPeranPendukung::orderBy('kategori_tim', 'asc')->orderBy('nama_peran', 'asc')->get();

        return view('admin.tenaga_pendukung.create', compact('cabors', 'provinces', 'roles', 'masterPerans'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        $customMessages = [
            'nama_lengkap.required'              => 'Nama Lengkap wajib diisi.',
            'gender.required'                    => 'Jenis Kelamin wajib dipilih.',
            'tempat_lahir.required'              => 'Tempat Lahir wajib diisi.',
            'tanggal_lahir.required'             => 'Tanggal Lahir wajib diisi.',
            'nomor_hp.required'                  => 'Nomor HP / WhatsApp wajib diisi.',
            'peran.required'                     => 'Peran / Posisi Utama wajib dipilih.',
            'provinsi_kode.required'             => 'Provinsi Domisili wajib dipilih.',
            'kabupaten_kode.required'            => 'Kabupaten/Kota Domisili wajib dipilih.',
            'kecamatan_kode.required'            => 'Kecamatan Domisili wajib dipilih.',
            'desa_kode.required'                 => 'Desa/Kelurahan Domisili wajib dipilih.',
            'alamat_detail.required'             => 'Jalan/RT/RW Domisili wajib diisi.',
            'ktp_provinsi_kode.required_unless'  => 'Provinsi KTP wajib dipilih jika tidak sama dengan Domisili.',
            'ktp_kabupaten_kode.required_unless' => 'Kabupaten/Kota KTP wajib dipilih.',
            'ktp_kecamatan_kode.required_unless' => 'Kecamatan KTP wajib dipilih.',
            'ktp_desa_kode.required_unless'      => 'Desa/Kelurahan KTP wajib dipilih.',
            'ktp_alamat_detail.required_unless'  => 'Alamat KTP Lengkap wajib diisi.',
            'email.required'                     => 'Email (Aktif) wajib diisi.',
            'password.required'                  => 'Password Baru wajib diisi untuk pembuatan akun.',
            'password.confirmed'                 => 'Konfirmasi Password tidak cocok.',
            'foto.image'                         => 'File unggahan harus berupa gambar.',
            'foto.max'                           => 'Ukuran file foto maksimal 2 MB.',
            'file_ktp.max'                       => 'Ukuran file KTP maksimal 3 MB.',
            'file_ijazah.max'                    => 'Ukuran file Ijazah maksimal 3 MB.',
        ];

        $validated = $request->validate([
            'nama_lengkap'        => 'required|string|max:150',
            'nik'                 => 'nullable|string|max:50',
            'gender'              => 'required|in:putra,putri',
            'tempat_lahir'        => 'required|string|max:100',
            'tanggal_lahir'       => 'required|date',
            'agama'               => 'nullable|string|max:50',
            'nomor_hp'            => 'required|string|max:20',
            'foto'                => 'nullable|image|max:2048',
            'file_ktp'            => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:3072',
            'pendidikan_terakhir' => 'nullable|string|max:100',
            'file_ijazah'         => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:3072',
            'sertifikasi'         => 'nullable|string',
            'peran'               => 'required|string|max:150', 
            'status'              => 'required|in:aktif,nonaktif',
            'provinsi_kode'       => 'required|string|max:20',
            'kabupaten_kode'      => 'required|string|max:20',
            'kecamatan_kode'      => 'required|string|max:20',
            'desa_kode'           => 'required|string|max:20',
            'alamat_detail'       => 'required|string|min:3',
            'ktp_provinsi_kode'   => 'required_unless:is_ktp_sama,1',
            'ktp_kabupaten_kode'  => 'required_unless:is_ktp_sama,1',
            'ktp_kecamatan_kode'  => 'required_unless:is_ktp_sama,1',
            'ktp_desa_kode'       => 'required_unless:is_ktp_sama,1',
            'ktp_alamat_detail'   => 'required_unless:is_ktp_sama,1|string|nullable',
            'cabor_id'            => 'nullable|array',
            'cabor_id.*'          => 'exists:cabors,id',
            'cabor_nomor_id'      => 'nullable|array',
            'cabor_spesialis_id'  => 'nullable|array',
            'email'               => 'required|email',
            'password'            => 'required|min:5|confirmed',
        ], $customMessages);

        DB::beginTransaction();

        try {
            $dataPendukung = collect($validated)->except(['password', 'password_confirmation', 'cabor_id', 'cabor_nomor_id', 'cabor_spesialis_id', 'email', 'is_ktp_sama'])->toArray();
            $dataPendukung['email'] = $validated['email']; 

            if ($request->has('is_ktp_sama') && $request->is_ktp_sama == '1') {
                $dataPendukung['ktp_alamat_detail'] = $request->alamat_detail;
                $dataPendukung['ktp_provinsi_kode'] = $request->provinsi_kode;
                $dataPendukung['ktp_kabupaten_kode'] = $request->kabupaten_kode;
                $dataPendukung['ktp_kecamatan_kode'] = $request->kecamatan_kode;
                $dataPendukung['ktp_desa_kode']     = $request->desa_kode;
            }

            if ($request->file('foto')) {
                $dataPendukung['foto'] = $request->file('foto')->store('tenaga-pendukung/foto', 'public');
            }
            if ($request->file('file_ktp')) {
                $dataPendukung['file_ktp'] = $request->file('file_ktp')->store('tenaga-pendukung/ktp', 'public');
            }
            if ($request->file('file_ijazah')) {
                $dataPendukung['file_ijazah'] = $request->file('file_ijazah')->store('tenaga-pendukung/ijazah', 'public');
            }

            $tenaga = TenagaPendukung::create($dataPendukung);
            
            $caborIds = $request->has('cabor_id') ? array_filter($request->cabor_id) : [];

            if ($user->hasRole('cabor') && $user->kode_cabor) {
                $caborIds[] = intval(substr($user->kode_cabor, -3));
            }

            if ($request->has('is_all_cabor') && $request->is_all_cabor == '1') {
                $semuaCaborId = Cabor::pluck('id')->toArray();
                $tenaga->cabors()->sync($semuaCaborId);
                $tenaga->nomors()->detach(); 
                $tenaga->spesialisasis()->detach();
            } else {
                $tenaga->cabors()->sync(array_unique($caborIds));
                if ($request->has('cabor_nomor_id')) $tenaga->nomors()->sync(array_filter($request->cabor_nomor_id));
                if ($request->has('cabor_spesialis_id')) $tenaga->spesialisasis()->sync(array_filter($request->cabor_spesialis_id));
            }

            $prefix = '630';
            $roleCode = '07'; 
            $sequence = str_pad($tenaga->id, 3, '0', STR_PAD_LEFT);
            $kodePendukung = $prefix . $roleCode . $sequence;
            $tenaga->update(['kode_pendukung' => $kodePendukung]);

            $userAkun = User::create([
                'name'           => $validated['nama_lengkap'],
                'email'          => $validated['email'], 
                'password'       => Hash::make($validated['password']),
                'kode_pendukung' => $kodePendukung, 
            ]);

            $userAkun->assignRole('pendukung'); 
            $tenaga->update(['user_id' => $userAkun->id]);

            DB::commit();

            return redirect()->route('admin.tenaga-pendukung.index')
                ->with('success', 'Tenaga pendukung berhasil ditambahkan! <br> Kode Login: <strong>' . $kodePendukung . '</strong>');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Gagal menyimpan tenaga pendukung: " . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    public function show(TenagaPendukung $tenagaPendukung, Request $request)
    {
        $this->checkAccess(Auth::user(), $tenagaPendukung);

        $tenagaPendukung->load(['cabors', 'nomors', 'spesialisasis', 'dokumen', 'user', 'provinsi', 'kabupaten', 'kecamatan', 'desa']);
        
        $user = Auth::user();
        $caborQuery = Cabor::orderBy('nama_cabor');
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $caborQuery->where('pengurus_pbs_id', intval(substr($user->kode_pemprov, -3)));
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborQuery->where('id', intval(substr($user->kode_cabor, -3)));
        }
        $cabors = $caborQuery->get();
        
        $provinces = Wilayah::whereRaw('CHAR_LENGTH(kode) = 2')->orderBy('nama')->get();
        $roles = Role::where('guard_name', 'web')->get();

        $tab = $request->query('tab', 'profil');
        $activeTab = $tab; 

        $views = [
            'profil'    => 'admin.tenaga_pendukung._show_profil',
            'documents' => 'admin.tenaga_pendukung._show_documents',
        ];

        $tabView = $views[$tab] ?? $views['profil'];

        $masterPerans = MasterPeranPendukung::orderBy('kategori_tim', 'asc')->orderBy('nama_peran', 'asc')->get();

        return view('admin.tenaga_pendukung.show', compact(
            'tenagaPendukung', 'cabors', 'provinces', 'roles', 'tab', 'activeTab', 'tabView', 'masterPerans'
        ));
    }

    public function edit(TenagaPendukung $tenagaPendukung)
    {
        $this->checkAccess(Auth::user(), $tenagaPendukung);

        $tenagaPendukung->load(['cabors', 'nomors', 'spesialisasis']);
        
        $user = Auth::user();
        $caborQuery = Cabor::with('pengurusPb')->orderBy('nama_cabor');
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $caborQuery->where('pengurus_pbs_id', intval(substr($user->kode_pemprov, -3)));
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborQuery->where('id', intval(substr($user->kode_cabor, -3)));
        }
        $cabors = $caborQuery->get();

        $provinces = Wilayah::whereRaw('CHAR_LENGTH(kode) = 2')->orderBy('nama')->get();
        $roles = Role::where('guard_name', 'web')->get();

        $selectedCabors = $tenagaPendukung->cabors->pluck('id')->toArray();
        $masterPerans = MasterPeranPendukung::orderBy('kategori_tim', 'asc')->orderBy('nama_peran', 'asc')->get();

        return view('admin.tenaga_pendukung.edit', compact('tenagaPendukung', 'cabors', 'provinces', 'roles', 'selectedCabors', 'masterPerans'));
    }

    public function update(Request $request, TenagaPendukung $tenagaPendukung)
    {
        $this->checkAccess(Auth::user(), $tenagaPendukung);
        $userAuth = Auth::user();

        $customMessages = [
            'nama_lengkap.required'              => 'Nama Lengkap wajib diisi.',
            'gender.required'                    => 'Jenis Kelamin wajib dipilih.',
            'tempat_lahir.required'              => 'Tempat Lahir wajib diisi.',
            'tanggal_lahir.required'             => 'Tanggal Lahir wajib diisi.',
            'nomor_hp.required'                  => 'Nomor HP / WhatsApp wajib diisi.',
            'peran.required'                     => 'Peran / Posisi Utama wajib dipilih.',
            'provinsi_kode.required'             => 'Provinsi Domisili wajib dipilih.',
            'kabupaten_kode.required'            => 'Kabupaten/Kota Domisili wajib dipilih.',
            'kecamatan_kode.required'            => 'Kecamatan Domisili wajib dipilih.',
            'desa_kode.required'                 => 'Desa/Kelurahan Domisili wajib dipilih.',
            'alamat_detail.required'             => 'Jalan/RT/RW Domisili wajib diisi.',
            'ktp_provinsi_kode.required_unless'  => 'Provinsi KTP wajib dipilih jika tidak sama dengan Domisili.',
            'ktp_kabupaten_kode.required_unless' => 'Kabupaten/Kota KTP wajib dipilih.',
            'ktp_kecamatan_kode.required_unless' => 'Kecamatan KTP wajib dipilih.',
            'ktp_desa_kode.required_unless'      => 'Desa/Kelurahan KTP wajib dipilih.',
            'ktp_alamat_detail.required_unless'  => 'Alamat KTP Lengkap wajib diisi.',
            'email.required'                     => 'Email (Aktif) wajib diisi.',
            'password.confirmed'                 => 'Konfirmasi Password tidak cocok.',
        ];

        $rules = [
            'nama_lengkap'        => 'required|string|max:150',
            'nik'                 => 'nullable|string|max:50',
            'gender'              => 'required|in:putra,putri',
            'tempat_lahir'        => 'required|string|max:100',
            'tanggal_lahir'       => 'required|date',
            'agama'               => 'nullable|string|max:50',
            'nomor_hp'            => 'required|string|max:20',
            'foto'                => 'nullable|image|max:2048',
            'file_ktp'            => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:3072',
            'file_ijazah'         => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:3072',
            'pendidikan_terakhir' => 'nullable|string|max:100',
            'sertifikasi'         => 'nullable|string',
            'peran'               => 'required|string|max:150',
            'status'              => 'required|in:aktif,nonaktif',
            'provinsi_kode'       => 'required|string|max:20',
            'kabupaten_kode'      => 'required|string|max:20',
            'kecamatan_kode'      => 'required|string|max:20',
            'desa_kode'           => 'required|string|max:20',
            'alamat_detail'       => 'required|string|min:3',
            'ktp_provinsi_kode'   => 'required_unless:is_ktp_sama,1',
            'ktp_kabupaten_kode'  => 'required_unless:is_ktp_sama,1',
            'ktp_kecamatan_kode'  => 'required_unless:is_ktp_sama,1',
            'ktp_desa_kode'       => 'required_unless:is_ktp_sama,1',
            'ktp_alamat_detail'   => 'required_unless:is_ktp_sama,1|string|nullable',
            
            'cabor_id'            => 'nullable|array',
            'cabor_id.*'          => 'exists:cabors,id',
            'cabor_nomor_id'      => 'nullable|array',
            'cabor_spesialis_id'  => 'nullable|array',
            'email'               => 'required|email',
            'password'            => 'nullable|min:5|confirmed',
        ];

        $validated = $request->validate($rules, $customMessages);

        DB::beginTransaction();

        try {
            $kodePendukung = $tenagaPendukung->kode_pendukung;
            if (empty($kodePendukung)) {
                $prefix = '630';
                $roleCode = '07';
                $sequence = str_pad($tenagaPendukung->id, 3, '0', STR_PAD_LEFT);
                $kodePendukung = $prefix . $roleCode . $sequence;
                $tenagaPendukung->update(['kode_pendukung' => $kodePendukung]);
            }

            $user = $tenagaPendukung->user;
            if ($user) {
                $userData = [
                    'name'           => $validated['nama_lengkap'],
                    'email'          => $validated['email'],
                    'kode_pendukung' => $kodePendukung, 
                ];
                if ($request->filled('password')) {
                    $userData['password'] = Hash::make($validated['password']);
                }
                $user->update($userData);
            }

            $dataUpdate = collect($validated)->except(['password', 'password_confirmation', 'cabor_id', 'cabor_nomor_id', 'cabor_spesialis_id', 'is_ktp_sama'])->toArray();

            if ($request->has('is_ktp_sama') && $request->is_ktp_sama == '1') {
                $dataUpdate['ktp_alamat_detail'] = $request->alamat_detail;
                $dataUpdate['ktp_provinsi_kode'] = $request->provinsi_kode;
                $dataUpdate['ktp_kabupaten_kode'] = $request->kabupaten_kode;
                $dataUpdate['ktp_kecamatan_kode'] = $request->kecamatan_kode;
                $dataUpdate['ktp_desa_kode']     = $request->desa_kode;
            }

            if ($request->file('foto')) {
                if ($tenagaPendukung->foto) Storage::disk('public')->delete($tenagaPendukung->foto);
                $dataUpdate['foto'] = $request->file('foto')->store('tenaga-pendukung/foto', 'public');
            }
            if ($request->file('file_ktp')) {
                if ($tenagaPendukung->file_ktp) Storage::disk('public')->delete($tenagaPendukung->file_ktp);
                $dataUpdate['file_ktp'] = $request->file('file_ktp')->store('tenaga-pendukung/ktp', 'public');
            }
            if ($request->file('file_ijazah')) {
                if ($tenagaPendukung->file_ijazah) Storage::disk('public')->delete($tenagaPendukung->file_ijazah);
                $dataUpdate['file_ijazah'] = $request->file('file_ijazah')->store('tenaga-pendukung/ijazah', 'public');
            }

            $tenagaPendukung->update($dataUpdate);
            
            $caborIds = $request->has('cabor_id') ? array_filter($request->cabor_id) : [];
            if ($userAuth->hasRole('cabor') && $userAuth->kode_cabor) {
                $caborIds[] = intval(substr($userAuth->kode_cabor, -3));
            }

            if ($request->has('is_all_cabor') && $request->is_all_cabor == '1') {
                $semuaCaborId = Cabor::pluck('id')->toArray();
                $tenagaPendukung->cabors()->sync($semuaCaborId);
                $tenagaPendukung->nomors()->detach(); 
                $tenagaPendukung->spesialisasis()->detach();
            } else {
                $tenagaPendukung->cabors()->sync(array_unique($caborIds));
                if ($request->has('cabor_nomor_id')) $tenagaPendukung->nomors()->sync(array_filter($request->cabor_nomor_id));
                if ($request->has('cabor_spesialis_id')) $tenagaPendukung->spesialisasis()->sync(array_filter($request->cabor_spesialis_id));
            }

            DB::commit();

            return redirect()->route('admin.tenaga-pendukung.index')
                ->with('success', "Data tenaga pendukung <strong>{$tenagaPendukung->nama_lengkap}</strong> berhasil diperbarui!");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Gagal update tenaga pendukung: " . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(TenagaPendukung $tenagaPendukung)
    {
        $userAuth = Auth::user();
        if ($userAuth->hasRole('cabor')) return abort(403);

        $this->checkAccess($userAuth, $tenagaPendukung);

        DB::beginTransaction();
        try {
            $tenagaPendukung->cabors()->detach();
            $tenagaPendukung->nomors()->detach();
            $tenagaPendukung->spesialisasis()->detach();

            foreach ($tenagaPendukung->dokumen as $doc) {
                if ($doc->file_path) Storage::disk('public')->delete($doc->file_path);
                $doc->delete();
            }

            if ($tenagaPendukung->foto) Storage::disk('public')->delete($tenagaPendukung->foto);
            if ($tenagaPendukung->file_ktp) Storage::disk('public')->delete($tenagaPendukung->file_ktp);
            if ($tenagaPendukung->file_ijazah) Storage::disk('public')->delete($tenagaPendukung->file_ijazah);

            if ($tenagaPendukung->user) $tenagaPendukung->user->delete();

            $nama = $tenagaPendukung->nama_lengkap;
            $tenagaPendukung->delete();

            DB::commit();

            return redirect()->route('admin.tenaga-pendukung.index')
                ->with('success', "Data tenaga pendukung <strong>{$nama}</strong> berhasil dihapus.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Data tidak dapat dihapus.');
        }
    }

    public function templateTp()
    {
        $emptyData = collect([]);
        return Excel::download(new TpExport($emptyData), 'Template_Import_Tenaga_Pendukung.xlsx');
    }

    public function importTp(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(new TpImport, $request->file('file_excel'));
            return back()->with('success', 'Data Tenaga Pendukung berhasil diimport/diperbarui secara massal.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorRow = $failures[0]->row() ?? 'tidak diketahui';
            return back()->with('error', 'Format data tidak sesuai. Periksa baris ke-' . $errorRow . ' pada file Excel Anda.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses import. (Pesan Error: ' . $e->getMessage() . ')');
        }
    }
}