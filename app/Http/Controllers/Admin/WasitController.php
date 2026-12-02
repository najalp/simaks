<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wasit;
use App\Models\User;
use App\Models\Cabor;
use App\Models\Wilayah;
use App\Models\MasterLisensiWasit; 
use App\Models\WasitDokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class WasitController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $q = trim($request->q ?? '');

        $query = Wasit::with([
            'cabors.pengurusPb', 
            'nomors', 
            'spesialisasis.nomor.cabor.pengurusPb', 
            'kabupaten', 
            'provinsi', 
            'user', 
            'verification.verifier'
        ]);

        if ($user->hasRole('pemprov')) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $query->whereHas('cabors', function($q) use ($pemprovId) {
                $q->where('pengurus_pbs_id', $pemprovId);
            });
        }

        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function($q) use ($keyword){
                $q->where('nama_lengkap', 'LIKE', "%{$keyword}%")
                  ->orWhere('kode_wasit', 'LIKE', "%{$keyword}%");
            });
        }
        
        if ($request->filled('cabor_id')) {
            $query->whereHas('cabors', function($q) use ($request) {
                $q->where('cabors.id', $request->cabor_id);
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

        $wasits = $query->latest()->paginate(10)->withQueryString();

        $caborQuery = Cabor::orderBy('nama_cabor');
        if ($user->hasRole('pemprov')) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $caborQuery->where('pengurus_pbs_id', $pemprovId);
        }
        $cabors = $caborQuery->get();

        if ($user->hasRole('pemprov')) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $totalWasit = Wasit::whereHas('cabors', function($q) use ($pemprovId) {
                $q->where('pengurus_pbs_id', $pemprovId);
            })->count();

            $totalVerified = Wasit::whereHas('cabors', function($q) use ($pemprovId) {
                $q->where('pengurus_pbs_id', $pemprovId);
            })->whereHas('verification', function($q) {
                $q->where('status', 'verified');
            })->count();

            $totalPending = Wasit::whereHas('cabors', function($q) use ($pemprovId) {
                $q->where('pengurus_pbs_id', $pemprovId);
            })->where(function($q) {
                $q->whereDoesntHave('verification')->orWhereHas('verification', function($subQ) {
                    $subQ->where('status', 'pending');
                });
            })->count();
        } else {
            $totalWasit    = Wasit::count();
            $totalVerified = Wasit::whereHas('verification', function($q) { $q->where('status', 'verified'); })->count();
            $totalPending  = Wasit::whereDoesntHave('verification')->orWhereHas('verification', function($q) { $q->where('status', 'pending'); })->count();
        }

        $masterLisensis = MasterLisensiWasit::orderByRaw("FIELD(tingkat_skala, 'Internasional', 'Nasional', 'Daerah')")
                                       ->orderBy('jenjang_level', 'asc')
                                       ->get();

        return view('admin.wasit.index', compact(
            'wasits', 'cabors', 'totalWasit', 'totalVerified', 'totalPending', 'masterLisensis'
        ));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        $caborQuery = Cabor::with('pengurusPb')->orderBy('nama_cabor', 'asc');
        
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $caborQuery->where('pengurus_pbs_id', $pemprovId);
        }
        $cabors = $caborQuery->get();

        $selectedCabor = $request->query('cabor_id');
        $provinces = Wilayah::whereRaw('CHAR_LENGTH(kode) = 2')->orderBy('nama', 'asc')->get();
        
        $masterLisensis = MasterLisensiWasit::orderByRaw("FIELD(tingkat_skala, 'Internasional', 'Nasional', 'Daerah')")
                                       ->orderBy('jenjang_level', 'asc')
                                       ->get();

        return view('admin.wasit.create', compact('cabors', 'selectedCabor', 'provinces', 'masterLisensis'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->hasRole('pemprov')) {
            $pemprovId = intval(substr(Auth::user()->kode_pemprov, -3));
            if ($request->has('cabor_id')) {
                foreach ($request->cabor_id as $cid) {
                    if(!empty($cid)) {
                        $cek = Cabor::where('id', $cid)->where('pengurus_pbs_id', $pemprovId)->exists();
                        if (!$cek) return back()->with('error', 'Cabor yang dipilih tidak sah.');
                    }
                }
            }
        }

        $customMessages = [
            'nama_lengkap.required'              => 'Nama Lengkap wajib diisi.',
            'nik.required'                       => 'NIK wajib diisi.',
            'nik.unique'                         => 'NIK ini sudah terdaftar.',
            'gender.required'                    => 'Jenis Kelamin wajib dipilih.',
            'tempat_lahir.required'              => 'Tempat Lahir wajib diisi.',
            'tanggal_lahir.required'             => 'Tanggal Lahir wajib diisi.',
            'no_hp.required'                     => 'Nomor HP wajib diisi.',
            'provinsi_kode.required'             => 'Provinsi Domisili wajib dipilih.',
            'kabupaten_kode.required'            => 'Kabupaten/Kota Domisili wajib dipilih.',
            'kecamatan_kode.required'            => 'Kecamatan Domisili wajib dipilih.',
            'desa_kode.required'                 => 'Desa/Kelurahan Domisili wajib dipilih.',
            'alamat_detail.required'             => 'Alamat Domisili Lengkap wajib diisi.',
            'ktp_provinsi_kode.required_unless'  => 'Provinsi KTP wajib dipilih.',
            'ktp_kabupaten_kode.required_unless' => 'Kabupaten/Kota KTP wajib dipilih.',
            'ktp_kecamatan_kode.required_unless' => 'Kecamatan KTP wajib dipilih.',
            'ktp_desa_kode.required_unless'      => 'Desa/Kelurahan KTP wajib dipilih.',
            'ktp_alamat_detail.required_unless'  => 'Alamat KTP Lengkap wajib diisi.',
            'cabor_id.required'                  => 'Anda wajib memilih minimal 1 Cabang Olahraga.',
            'email.required'                     => 'Email (Aktif) wajib diisi.',
            'password.required'                  => 'Password Baru wajib diisi untuk pembuatan akun.',
            'password.confirmed'                 => 'Konfirmasi Password tidak cocok.',
            'file_ktp.max'                       => 'Ukuran file KTP maksimal 2 MB.',
            'file_ijazah.max'                    => 'Ukuran file Ijazah maksimal 2 MB.',
        ];

        $request->validate([
            'nik' => 'required|string|max:20|unique:wasits,nik',
            'no_hp' => 'required|string|max:20',
            'pendidikan_terakhir' => 'nullable|string|max:100',
            'foto' => 'nullable|image|max:2048',
            'file_ktp' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'file_ijazah' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'nama_lengkap' => 'required|string|max:150',
            'email' => 'required|email', 
            'password' => 'required|min:6|confirmed',
            'gender' => 'required|in:putra,putri',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'agama' => 'nullable|string|max:50',
            
            'provinsi_kode' => 'required|string|max:20',
            'kabupaten_kode' => 'required|string|max:20',
            'kecamatan_kode' => 'required|string|max:20',
            'desa_kode' => 'required|string|max:20',
            'alamat_detail' => 'required|string|max:255',
            
            'ktp_provinsi_kode'  => 'required_unless:is_ktp_sama,1',
            'ktp_kabupaten_kode' => 'required_unless:is_ktp_sama,1',
            'ktp_kecamatan_kode' => 'required_unless:is_ktp_sama,1',
            'ktp_desa_kode'      => 'required_unless:is_ktp_sama,1',
            'ktp_alamat_detail'  => 'required_unless:is_ktp_sama,1|string|nullable',
            
            'cabor_id'               => 'required|array|min:1',
            'cabor_id.*'             => 'nullable|exists:cabors,id',
            'cabor_nomor_id'         => 'nullable|array',
            'cabor_spesialis_id'     => 'nullable|array',
            
            'master_lisensi_id'      => 'nullable|exists:master_lisensi_wasit,id', 
            'nama_lisensi_spesifik'  => 'nullable|string|max:150',
            'pengalaman_tahun'       => 'nullable|integer',
            'status_aktif'           => 'required|in:aktif,nonaktif',
        ], $customMessages);

        DB::beginTransaction();

        try {
            $data = $request->except([
                'password', 'password_confirmation', 'is_ktp_sama', 
                'cabor_id', 'cabor_nomor_id', 'cabor_spesialis_id',
                'master_lisensi_id', 'nama_lisensi_spesifik'
            ]);

            if ($request->has('is_ktp_sama') && $request->is_ktp_sama == '1') {
                $data['ktp_alamat_detail'] = $request->alamat_detail;
                $data['ktp_provinsi_kode'] = $request->provinsi_kode;
                $data['ktp_kabupaten_kode'] = $request->kabupaten_kode;
                $data['ktp_kecamatan_kode'] = $request->kecamatan_kode;
                $data['ktp_desa_kode']     = $request->desa_kode;
            }

            if ($request->hasFile('foto')) $data['foto'] = $request->file('foto')->store('wasit-foto', 'public');
            if ($request->hasFile('file_ktp')) $data['file_ktp'] = $request->file('file_ktp')->store('wasit-ktp', 'public');
            if ($request->hasFile('file_ijazah')) $data['file_ijazah'] = $request->file('file_ijazah')->store('wasit-ijazah', 'public');

            $wasit = Wasit::create($data);

            if ($request->has('cabor_id')) {
                $syncData = [];
                $lisensiId = $request->master_lisensi_id;
                $lisensiSpesifik = $request->nama_lisensi_spesifik;

                foreach ($request->cabor_id as $caborId) {
                    if (!empty($caborId)) {
                        $syncData[$caborId] = [
                            'master_lisensi_id'     => $lisensiId ?: null,
                            'nama_lisensi_spesifik' => $lisensiSpesifik ?: null,
                        ];
                    }
                }
                $wasit->cabors()->sync($syncData);
            }

            if ($request->has('cabor_nomor_id')) {
                $nomors = array_filter($request->cabor_nomor_id, function($val) { return !empty($val); });
                if(!empty($nomors)) {
                    $wasit->nomors()->sync($nomors);
                }
            }
            
            if ($request->has('cabor_spesialis_id')) {
                $spesialisasis = array_filter($request->cabor_spesialis_id, function($val) { return !empty($val); });
                if(!empty($spesialisasis)) {
                    $wasit->spesialisasis()->sync($spesialisasis);
                }
            }

            $prefix = '630';
            $roleCode = '06'; 
            $sequence = str_pad($wasit->id, 3, '0', STR_PAD_LEFT);
            $kodeWasit = $prefix . $roleCode . $sequence;

            $wasit->update(['kode_wasit' => $kodeWasit]);

            $user = User::create([
                'name'          => $request->nama_lengkap,
                'email'         => $request->email,
                'password'      => Hash::make($request->password),
                'kode_wasit'    => $kodeWasit, 
                'avatar_path'   => $data['foto'] ?? null,
            ]);

            $user->assignRole('wasit');
            $wasit->update(['user_id' => $user->id]);

            DB::commit();

            return redirect()->route('admin.wasit.index')
                ->with('success', "Wasit {$request->nama_lengkap} berhasil ditambahkan! <br> Kode Login: <strong>$kodeWasit</strong>");

        } catch (\Exception $e) {
            DB::rollBack();
            if (isset($data['foto']) && Storage::disk('public')->exists($data['foto'])) Storage::disk('public')->delete($data['foto']);
            if (isset($data['file_ktp']) && Storage::disk('public')->exists($data['file_ktp'])) Storage::disk('public')->delete($data['file_ktp']);
            if (isset($data['file_ijazah']) && Storage::disk('public')->exists($data['file_ijazah'])) Storage::disk('public')->delete($data['file_ijazah']);
            
            Log::error('Error Wasit Store: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Gagal menyimpan wasit: ' . $e->getMessage());
        }
    }

    public function show(Wasit $wasit, Request $request)
    {
        $user = Auth::user();
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $isOwned = $wasit->cabors()->where('pengurus_pbs_id', $pemprovId)->exists();
            if (!$isOwned) {
                return redirect()->route('admin.wasit.index')->with('error', 'Akses Ditolak.');
            }
        }

        $wasit->load(['cabors', 'nomors', 'spesialisasis', 'user', 'dokumen', 'provinsi', 'kabupaten', 'kecamatan', 'desa', 'verification.verifier']);

        $caborQuery = Cabor::orderBy('nama_cabor', 'asc');
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $caborQuery->where('pengurus_pbs_id', $pemprovId);
        }
        $cabors = $caborQuery->get();
        $provinces = Wilayah::whereRaw('CHAR_LENGTH(kode) = 2')->orderBy('nama', 'asc')->get();

        $tab = $request->query('tab', 'profil');
        $activeTab = $tab; 

        $views = [
            'profil'    => 'admin.wasit._show_profil',
            'documents' => 'admin.wasit._show_documents',
        ];

        $tabView = $views[$tab] ?? $views['profil'];

        return view('admin.wasit.show', compact(
            'wasit', 'cabors', 'provinces', 'tab', 'activeTab', 'tabView'
        ));
    }

    public function edit(Wasit $wasit)
    {
        $user = Auth::user();
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $isOwned = $wasit->cabors()->where('pengurus_pbs_id', $pemprovId)->exists();
            if (!$isOwned) {
                return redirect()->route('admin.wasit.index')->with('error', 'Akses Edit Ditolak.');
            }
        }

        $wasit->load(['cabors', 'nomors', 'spesialisasis']);

        $caborQuery = Cabor::with('pengurusPb')->orderBy('nama_cabor', 'asc');
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $caborQuery->where('pengurus_pbs_id', $pemprovId);
        }
        $cabors = $caborQuery->get();
        
        $provinces = Wilayah::whereRaw('CHAR_LENGTH(kode) = 2')->orderBy('nama', 'asc')->get();

        $masterLisensis = MasterLisensiWasit::orderByRaw("FIELD(tingkat_skala, 'Internasional', 'Nasional', 'Daerah')")
                                       ->orderBy('jenjang_level', 'asc')
                                       ->get();

        return view('admin.wasit.edit', compact('wasit', 'cabors', 'provinces', 'masterLisensis'));
    }

    public function update(Request $request, Wasit $wasit)
    {
        if (Auth::user()->hasRole('pemprov')) {
            $pemprovId = intval(substr(Auth::user()->kode_pemprov, -3));
            if ($request->has('cabor_id')) {
                foreach ($request->cabor_id as $cid) {
                    if(!empty($cid)){
                        $cek = Cabor::where('id', $cid)->where('pengurus_pbs_id', $pemprovId)->exists();
                        if (!$cek) return back()->with('error', 'Cabor tidak sah.');
                    }
                }
            }
        }

        $customMessages = [
            'nama_lengkap.required'              => 'Nama Lengkap wajib diisi.',
            'nik.required'                       => 'NIK wajib diisi.',
            'nik.unique'                         => 'NIK ini sudah terdaftar.',
            'gender.required'                    => 'Jenis Kelamin wajib dipilih.',
            'tempat_lahir.required'              => 'Tempat Lahir wajib diisi.',
            'tanggal_lahir.required'             => 'Tanggal Lahir wajib diisi.',
            'no_hp.required'                     => 'Nomor HP wajib diisi.',
            'provinsi_kode.required'             => 'Provinsi Domisili wajib dipilih.',
            'kabupaten_kode.required'            => 'Kabupaten/Kota Domisili wajib dipilih.',
            'kecamatan_kode.required'            => 'Kecamatan Domisili wajib dipilih.',
            'desa_kode.required'                 => 'Desa/Kelurahan Domisili wajib dipilih.',
            'alamat_detail.required'             => 'Alamat Domisili Lengkap wajib diisi.',
            'ktp_provinsi_kode.required_unless'  => 'Provinsi KTP wajib dipilih.',
            'ktp_kabupaten_kode.required_unless' => 'Kabupaten/Kota KTP wajib dipilih.',
            'ktp_kecamatan_kode.required_unless' => 'Kecamatan KTP wajib dipilih.',
            'ktp_desa_kode.required_unless'      => 'Desa/Kelurahan KTP wajib dipilih.',
            'ktp_alamat_detail.required_unless'  => 'Alamat KTP Lengkap wajib diisi.',
            'cabor_id.required'                  => 'Anda wajib memilih minimal 1 Cabang Olahraga.',
            'email.required'                     => 'Email (Aktif) wajib diisi.',
            'password.confirmed'                 => 'Konfirmasi Password tidak cocok.',
        ];

        $request->validate([
            'nik' => ['required', 'string', 'max:20', Rule::unique('wasits', 'nik')->ignore($wasit->id)],
            'no_hp' => 'required|string|max:20',
            'pendidikan_terakhir' => 'nullable|string|max:100',
            'foto' => 'nullable|image|max:2048',
            'file_ktp' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'file_ijazah' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'nama_lengkap' => 'required|string|max:150',
            'email' => 'required|email', 
            'password' => 'nullable|min:6|confirmed',
            'gender' => 'required|in:putra,putri',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'agama' => 'nullable|string|max:50',
            'provinsi_kode' => 'required|string|max:20',
            'kabupaten_kode' => 'required|string|max:20',
            'kecamatan_kode' => 'required|string|max:20',
            'desa_kode' => 'required|string|max:20',
            'alamat_detail' => 'required|string|max:255',
            'ktp_provinsi_kode'  => 'required_unless:is_ktp_sama,1',
            'ktp_kabupaten_kode' => 'required_unless:is_ktp_sama,1',
            'ktp_kecamatan_kode' => 'required_unless:is_ktp_sama,1',
            'ktp_desa_kode'      => 'required_unless:is_ktp_sama,1',
            'ktp_alamat_detail'  => 'required_unless:is_ktp_sama,1|string|nullable',
            
            'cabor_id'               => 'required|array|min:1',
            'cabor_id.*'             => 'nullable|exists:cabors,id',
            'cabor_nomor_id'         => 'nullable|array',
            'cabor_spesialis_id'     => 'nullable|array',
            
            'master_lisensi_id'      => 'nullable|exists:master_lisensi_wasit,id', 
            'nama_lisensi_spesifik'  => 'nullable|string|max:150',
            'pengalaman_tahun'       => 'nullable|integer',
            'status_aktif'           => 'required|in:aktif,nonaktif',
        ], $customMessages);

        DB::beginTransaction();

        try {
            $user = $wasit->user;

            if (empty($wasit->kode_wasit)) {
                $prefix = '630';
                $roleCode = '06';
                $sequence = str_pad($wasit->id, 3, '0', STR_PAD_LEFT);
                $kodeWasit = $prefix . $roleCode . $sequence;
                $wasit->update(['kode_wasit' => $kodeWasit]);
            } else {
                $kodeWasit = $wasit->kode_wasit;
            }

            if ($user) {
                $userData = [
                    'name' => $request->nama_lengkap,
                    'email' => $request->email,
                    'kode_wasit' => $kodeWasit 
                ];
                
                if ($request->filled('password')) {
                    $userData['password'] = Hash::make($request->password);
                }
                
                $user->update($userData);
            } else {
                $user = User::create([
                    'name' => $request->nama_lengkap,
                    'email' => $request->email,
                    'password' => Hash::make($request->filled('password') ? $request->password : 'password123'),
                    'kode_wasit' => $kodeWasit, 
                ]);
                $user->assignRole('wasit');
                $wasit->user_id = $user->id; 
            }

            $data = $request->except([
                'password', 'password_confirmation', 'is_ktp_sama', 
                'cabor_id', 'cabor_nomor_id', 'cabor_spesialis_id',
                'master_lisensi_id', 'nama_lisensi_spesifik'
            ]);

            if ($request->has('is_ktp_sama') && $request->is_ktp_sama == '1') {
                $data['ktp_alamat_detail'] = $request->alamat_detail;
                $data['ktp_provinsi_kode'] = $request->provinsi_kode;
                $data['ktp_kabupaten_kode'] = $request->kabupaten_kode;
                $data['ktp_kecamatan_kode'] = $request->kecamatan_kode;
                $data['ktp_desa_kode']     = $request->desa_kode;
            }

            if(!$wasit->user_id || $wasit->isDirty('user_id')) {
                $data['user_id'] = $user->id;
            }

            if ($request->hasFile('foto')) {
                if ($wasit->foto && Storage::disk('public')->exists($wasit->foto)) {
                    Storage::disk('public')->delete($wasit->foto);
                }
                $data['foto'] = $request->file('foto')->store('wasit-foto', 'public');
                $user->update(['avatar_path' => $data['foto']]);
            }
            
            if ($request->hasFile('file_ktp')) {
                if ($wasit->file_ktp && Storage::disk('public')->exists($wasit->file_ktp)) {
                    Storage::disk('public')->delete($wasit->file_ktp);
                }
                $data['file_ktp'] = $request->file('file_ktp')->store('wasit-ktp', 'public');
            }
            
            if ($request->hasFile('file_ijazah')) {
                if ($wasit->file_ijazah && Storage::disk('public')->exists($wasit->file_ijazah)) {
                    Storage::disk('public')->delete($wasit->file_ijazah);
                }
                $data['file_ijazah'] = $request->file('file_ijazah')->store('wasit-ijazah', 'public');
            }

            $wasit->update($data);

            if ($request->has('cabor_id')) {
                $syncData = [];
                $lisensiId = $request->master_lisensi_id;
                $lisensiSpesifik = $request->nama_lisensi_spesifik;

                foreach ($request->cabor_id as $caborId) {
                    if (!empty($caborId)) {
                        $syncData[$caborId] = [
                            'master_lisensi_id'     => $lisensiId ?: null,
                            'nama_lisensi_spesifik' => $lisensiSpesifik ?: null,
                        ];
                    }
                }
                $wasit->cabors()->sync($syncData);
            } else {
                $wasit->cabors()->detach();
            }

            if ($request->has('cabor_nomor_id')) {
                $nomors = array_filter($request->cabor_nomor_id, function($val) { return !empty($val); });
                $wasit->nomors()->sync($nomors);
            } else {
                $wasit->nomors()->detach();
            }

            if ($request->has('cabor_spesialis_id')) {
                $spesialisasis = array_filter($request->cabor_spesialis_id, function($val) { return !empty($val); });
                $wasit->spesialisasis()->sync($spesialisasis);
            } else {
                $wasit->spesialisasis()->detach();
            }

            DB::commit();

            return redirect()->route('admin.wasit.index')
                ->with('success', "Data Wasit <strong>{$wasit->nama_lengkap}</strong> berhasil diperbarui!");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal update wasit: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui data wasit. ' . $e->getMessage());
        }
    }

    public function destroy(Wasit $wasit)
    {
        if (Auth::user()->hasRole('pemprov')) {
            $pemprovId = intval(substr(Auth::user()->kode_pemprov, -3));
            $isOwned = $wasit->cabors()->where('pengurus_pbs_id', $pemprovId)->exists();
            if (!$isOwned) {
                return abort(403);
            }
        }

        DB::beginTransaction();
        try {
            $wasit->cabors()->detach();
            $wasit->nomors()->detach();
            $wasit->spesialisasis()->detach();

            if ($wasit->foto && Storage::disk('public')->exists($wasit->foto)) Storage::disk('public')->delete($wasit->foto);
            if ($wasit->file_ktp && Storage::disk('public')->exists($wasit->file_ktp)) Storage::disk('public')->delete($wasit->file_ktp);
            if ($wasit->file_ijazah && Storage::disk('public')->exists($wasit->file_ijazah)) Storage::disk('public')->delete($wasit->file_ijazah);
            
            $wasit->delete(); 

            DB::commit();
            return redirect()->route('admin.wasit.index')
                ->with('success', "Data Wasit <strong>{$wasit->nama_lengkap}</strong> berhasil dihapus!");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data wasit.');
        }
    }
}