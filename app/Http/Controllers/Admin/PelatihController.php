<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelatih;
use App\Models\User;
use App\Models\Cabor;
use App\Models\Wilayah;
use App\Models\MasterLisensi; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class PelatihController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isPemprov = $user->hasRole('pemprov');
        $isCabor = $user->hasRole('cabor');
        $isPelatih = $user->hasRole('pelatih');
        $pemprovId = null;
        $caborId = null;

        $query = Pelatih::with([
            'cabors.pengurusPb', 
            'nomors', 
            'spesialisasis.nomor.cabor.pengurusPb', 
            'kabupaten', 
            'provinsi', 
            'user', 
            'verification.verifier'
        ]);

        if ($isPemprov && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $query->whereHas('cabors', function($q) use ($pemprovId) {
                $q->where('pengurus_pbs_id', $pemprovId);
            });
        }

        elseif ($isCabor && $user->kode_cabor) {
            $caborId = intval(substr($user->kode_cabor, -3));
            $query->whereHas('cabors', function($q) use ($caborId) {
                $q->where('cabors.id', $caborId);
            });
        }

        elseif ($isPelatih) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function($q) use ($keyword){
                $q->where('nama_lengkap', 'LIKE', "%{$keyword}%")
                  ->orWhere('kode_pelatih', 'LIKE', "%{$keyword}%");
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

        $pelatihs = $query->latest()->paginate(10)->withQueryString();

        $caborQuery = Cabor::orderBy('nama_cabor');
        if ($isPemprov && $pemprovId) {
            $caborQuery->where('pengurus_pbs_id', $pemprovId);
        } elseif ($isCabor && $caborId) {
            $caborQuery->where('id', $caborId);
        }
        $cabors = $caborQuery->get();

        $statQuery = Pelatih::query();
        if ($isPemprov && $pemprovId) {
            $statQuery->whereHas('cabors', function($q) use ($pemprovId) { $q->where('pengurus_pbs_id', $pemprovId); });
        } elseif ($isCabor && $caborId) {
            $statQuery->whereHas('cabors', function($q) use ($caborId) { $q->where('cabors.id', $caborId); });
        } elseif ($isPelatih) {
            $statQuery->where('user_id', $user->id);
        }

        $totalPelatih = (clone $statQuery)->count();
        $totalPutra   = (clone $statQuery)->where('gender', 'putra')->count();
        $totalPutri   = (clone $statQuery)->where('gender', 'putri')->count();

        $masterLisensis = MasterLisensi::orderByRaw("FIELD(tingkat_skala, 'Internasional', 'Nasional', 'Daerah')")
                                       ->orderBy('jenjang_level', 'asc')
                                       ->get();

        return view('admin.pelatih.index', compact(
            'pelatihs', 'cabors', 'totalPelatih', 'totalPutra', 'totalPutri', 'masterLisensis'
        ));
    }

    public function create(Request $request)
    {
        if(Auth::user()->hasRole('pelatih')) abort(403, 'Akses Ditolak.');

        $user = Auth::user();
        $caborQuery = Cabor::with('pengurusPb')->orderBy('nama_cabor', 'asc');
        
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $caborQuery->where('pengurus_pbs_id', $pemprovId);
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborId = intval(substr($user->kode_cabor, -3));
            $caborQuery->where('id', $caborId);
        }
        $cabors = $caborQuery->get();

        $selectedCabor = $request->query('cabor_id');
        if ($user->hasRole('cabor') && $user->kode_cabor) {
            $selectedCabor = intval(substr($user->kode_cabor, -3));
        }

        $provinces = Wilayah::whereRaw('CHAR_LENGTH(kode) = 2')->orderBy('nama', 'asc')->get();
        
        $masterLisensis = MasterLisensi::orderByRaw("FIELD(tingkat_skala, 'Internasional', 'Nasional', 'Daerah')")
                                       ->orderBy('jenjang_level', 'asc')
                                       ->get();

        return view('admin.pelatih.create', compact('cabors', 'selectedCabor', 'provinces', 'masterLisensis'));
    }

    public function store(Request $request)
    {
        if(Auth::user()->hasRole('pelatih')) abort(403);

        if ($request->has('cabor_id')) {
            if (Auth::user()->hasRole('pemprov')) {
                $pemprovId = intval(substr(Auth::user()->kode_pemprov, -3));
                foreach ($request->cabor_id as $cid) {
                    $cek = Cabor::where('id', $cid)->where('pengurus_pbs_id', $pemprovId)->exists();
                    if (!$cek) return back()->with('error', 'Cabor yang dipilih tidak sah atau bukan binaan Anda.');
                }
            } elseif (Auth::user()->hasRole('cabor')) {
                $caborId = intval(substr(Auth::user()->kode_cabor, -3));
                foreach ($request->cabor_id as $cid) {
                    if ($cid != $caborId) return back()->with('error', 'Anda hanya bisa memilih cabang olahraga Anda sendiri.');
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
            'agama.required'                     => 'Agama wajib dipilih.',
            'nomor_hp.required'                  => 'Nomor HP wajib diisi.',
            'provinsi_kode.required'             => 'Provinsi Domisili wajib dipilih.',
            'kabupaten_kode.required'            => 'Kabupaten/Kota Domisili wajib dipilih.',
            'kecamatan_kode.required'            => 'Kecamatan Domisili wajib dipilih.',
            'desa_kode.required'                 => 'Desa/Kelurahan Domisili wajib dipilih.',
            'alamat_detail.required'             => 'Alamat Domisili Lengkap wajib diisi.',
            'ktp_provinsi_kode.required_unless'  => 'Provinsi KTP wajib diisi.',
            'ktp_kabupaten_kode.required_unless' => 'Kabupaten/Kota KTP wajib diisi.',
            'ktp_kecamatan_kode.required_unless' => 'Kecamatan KTP wajib diisi.',
            'ktp_desa_kode.required_unless'      => 'Desa/Kelurahan KTP wajib diisi.',
            'ktp_alamat_detail.required_unless'  => 'Alamat KTP Lengkap wajib diisi.',
            'pendidikan_terakhir.required'       => 'Pendidikan Terakhir wajib dipilih.',
            'cabor_id.required'                  => 'Pilih minimal 1 Cabang Olahraga.',
            'email.required'                     => 'Email (Aktif) wajib diisi.',
            'password.required'                  => 'Password Baru wajib diisi untuk akun.',
            'password.confirmed'                 => 'Konfirmasi Password tidak cocok.',
            'foto.image'                         => 'File Foto harus berupa gambar.',
            'foto.max'                           => 'Ukuran Foto maksimal 2 MB.',
        ];

        $request->validate([
            'nik' => 'required|string|max:20|unique:pelatih,nik',
            'nomor_hp' => 'required|string|max:20',
            'pendidikan_terakhir' => 'required|string|max:100',
            'foto' => 'nullable|image|max:2048',
            'file_ktp' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'file_ijazah' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'nama_lengkap' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email', 
            'password' => 'required|min:6|confirmed',
            'gender' => 'required|in:putra,putri',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required|string|max:50',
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
            'cabor_id.*'             => 'exists:cabors,id',
            'cabor_nomor_id'         => 'nullable|array',
            'cabor_spesialis_id'     => 'nullable|array',
            'master_lisensi_id'      => 'nullable|exists:master_lisensi,id', 
            'nama_lisensi_spesifik'  => 'nullable|string|max:150',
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

            if ($request->hasFile('foto')) $data['foto'] = $request->file('foto')->store('pelatih-foto', 'public');
            if ($request->hasFile('file_ktp')) $data['file_ktp'] = $request->file('file_ktp')->store('pelatih-ktp', 'public');
            if ($request->hasFile('file_ijazah')) $data['file_ijazah'] = $request->file('file_ijazah')->store('pelatih-ijazah', 'public');

            $pelatih = Pelatih::create($data);

            if ($request->has('cabor_id')) {
                $syncData = [];
                $lisensiId = $request->master_lisensi_id;
                $lisensiSpesifik = $request->nama_lisensi_spesifik;

                foreach ($request->cabor_id as $index => $caborId) {
                    if (!empty($caborId)) {
                        $syncData[$caborId] = [
                            'master_lisensi_id'     => $lisensiId ?: null,
                            'nama_lisensi_spesifik' => $lisensiSpesifik ?: null,
                        ];
                    }
                }
                $pelatih->cabors()->sync($syncData);
            }

            if ($request->has('cabor_nomor_id')) $pelatih->nomors()->sync(array_filter($request->cabor_nomor_id));
            if ($request->has('cabor_spesialis_id')) $pelatih->spesialisasis()->sync(array_filter($request->cabor_spesialis_id));

            $prefix = '630';
            $roleCode = '05';
            $sequence = str_pad($pelatih->id, 3, '0', STR_PAD_LEFT);
            $kodePelatih = $prefix . $roleCode . $sequence;

            $pelatih->update(['kode_pelatih' => $kodePelatih]);

            $user = User::create([
                'name'          => $request->nama_lengkap,
                'email'         => $request->email,
                'password'      => Hash::make($request->password),
                'kode_pelatih'  => $kodePelatih, 
                'avatar_path'   => $data['foto'] ?? null,
            ]);

            $user->assignRole('pelatih');
            $pelatih->update(['user_id' => $user->id]);

            DB::commit();

            return redirect()->route('admin.pelatih.index')
                ->with('success', "Pelatih {$request->nama_lengkap} berhasil ditambahkan! <br> Kode Login: <strong>$kodePelatih</strong>");

        } catch (\Exception $e) {
            DB::rollBack();
            if (isset($data['foto']) && Storage::disk('public')->exists($data['foto'])) Storage::disk('public')->delete($data['foto']);
            if (isset($data['file_ktp']) && Storage::disk('public')->exists($data['file_ktp'])) Storage::disk('public')->delete($data['file_ktp']);
            if (isset($data['file_ijazah']) && Storage::disk('public')->exists($data['file_ijazah'])) Storage::disk('public')->delete($data['file_ijazah']);
            
            return back()->withInput()->with('error', 'Gagal menyimpan pelatih: ' . $e->getMessage());
        }
    }

    public function show(Pelatih $pelatih, Request $request)
    {
        $user = Auth::user();
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $isOwned = $pelatih->cabors()->where('pengurus_pbs_id', $pemprovId)->exists();
            if (!$isOwned) return redirect()->route('admin.pelatih.index')->with('error', 'Akses Ditolak.');
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborId = intval(substr($user->kode_cabor, -3));
            $isOwned = $pelatih->cabors()->where('cabors.id', $caborId)->exists();
            if (!$isOwned) return redirect()->route('admin.pelatih.index')->with('error', 'Akses Ditolak.');
        } elseif ($user->hasRole('pelatih') && $pelatih->user_id != $user->id) {
            return abort(403);
        }

        $pelatih->load(['cabors', 'nomors', 'spesialisasis', 'user', 'dokumen', 'provinsi', 'kabupaten', 'kecamatan', 'desa', 'verification.verifier']);

        $caborQuery = Cabor::orderBy('nama_cabor', 'asc');
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $caborQuery->where('pengurus_pbs_id', intval(substr($user->kode_pemprov, -3)));
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborQuery->where('id', intval(substr($user->kode_cabor, -3)));
        }
        $cabors = $caborQuery->get();
        $provinces = Wilayah::whereRaw('CHAR_LENGTH(kode) = 2')->orderBy('nama', 'asc')->get();

        $tab = $request->query('tab', 'profil');
        $activeTab = $tab; 

        $views = [
            'profil'    => 'admin.pelatih._show_profil',
            'documents' => 'admin.pelatih._show_documents',
        ];

        $tabView = $views[$tab] ?? $views['profil'];

        return view('admin.pelatih.show', compact(
            'pelatih', 'cabors', 'provinces', 'tab', 'activeTab', 'tabView'
        ));
    }

    public function edit(Pelatih $pelatih)
    {
        $user = Auth::user();
        if ($user->hasRole('pelatih') && $pelatih->user_id != $user->id) abort(403);
        
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $isOwned = $pelatih->cabors()->where('pengurus_pbs_id', $pemprovId)->exists();
            if (!$isOwned) return redirect()->route('admin.pelatih.index')->with('error', 'Akses Edit Ditolak.');
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborId = intval(substr($user->kode_cabor, -3));
            $isOwned = $pelatih->cabors()->where('cabors.id', $caborId)->exists();
            if (!$isOwned) return redirect()->route('admin.pelatih.index')->with('error', 'Akses Edit Ditolak.');
        }

        $pelatih->load(['cabors', 'nomors', 'spesialisasis']);

        $caborQuery = Cabor::with('pengurusPb')->orderBy('nama_cabor', 'asc');
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $caborQuery->where('pengurus_pbs_id', intval(substr($user->kode_pemprov, -3)));
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborQuery->where('id', intval(substr($user->kode_cabor, -3)));
        }
        $cabors = $caborQuery->get();
        
        $provinces = Wilayah::whereRaw('CHAR_LENGTH(kode) = 2')->orderBy('nama', 'asc')->get();

        $masterLisensis = MasterLisensi::orderByRaw("FIELD(tingkat_skala, 'Internasional', 'Nasional', 'Daerah')")
                                       ->orderBy('jenjang_level', 'asc')
                                       ->get();

        return view('admin.pelatih.edit', compact('pelatih', 'cabors', 'provinces', 'masterLisensis'));
    }

    public function update(Request $request, Pelatih $pelatih)
    {
        $userAuth = Auth::user();
        if ($userAuth->hasRole('pelatih') && $pelatih->user_id != $userAuth->id) abort(403);

        if ($request->has('cabor_id')) {
            if ($userAuth->hasRole('pemprov')) {
                $pemprovId = intval(substr($userAuth->kode_pemprov, -3));
                foreach ($request->cabor_id as $cid) {
                    $cek = Cabor::where('id', $cid)->where('pengurus_pbs_id', $pemprovId)->exists();
                    if (!$cek) return back()->with('error', 'Cabor tidak sah.');
                }
            } elseif ($userAuth->hasRole('cabor')) {
                $caborId = intval(substr($userAuth->kode_cabor, -3));
                foreach ($request->cabor_id as $cid) {
                    if ($cid != $caborId) return back()->with('error', 'Anda hanya bisa memilih cabang olahraga Anda sendiri.');
                }
            }
        }

        $customMessages = [
            'nama_lengkap.required'              => 'Nama Lengkap wajib diisi.',
            'nik.required'                       => 'NIK wajib diisi.',
            'nik.unique'                         => 'NIK ini sudah terdaftar pada pelatih lain.',
            'gender.required'                    => 'Jenis Kelamin wajib dipilih.',
            'tempat_lahir.required'              => 'Tempat Lahir wajib diisi.',
            'tanggal_lahir.required'             => 'Tanggal Lahir wajib diisi.',
            'agama.required'                     => 'Agama wajib dipilih.',
            'nomor_hp.required'                  => 'Nomor HP / WhatsApp wajib diisi.',
            'provinsi_kode.required'             => 'Provinsi Domisili wajib dipilih.',
            'kabupaten_kode.required'            => 'Kabupaten/Kota Domisili wajib dipilih.',
            'kecamatan_kode.required'            => 'Kecamatan Domisili wajib dipilih.',
            'desa_kode.required'                 => 'Desa/Kelurahan Domisili wajib dipilih.',
            'alamat_detail.required'             => 'Alamat Domisili Lengkap (Jalan/RT/RW) wajib diisi.',
            'email.required'                     => 'Email (Aktif) wajib diisi.',
            'password.confirmed'                 => 'Konfirmasi Password tidak cocok.',
            'foto.image'                         => 'File unggahan Foto harus berupa gambar.',
            'foto.max'                           => 'Ukuran file Foto maksimal 2 MB.',
        ];

        $request->validate([
            'nik' => ['required', 'string', 'max:20', Rule::unique('pelatih', 'nik')->ignore($pelatih->id)],
            'nomor_hp' => 'required|string|max:20',
            'pendidikan_terakhir' => 'required|string|max:100',
            'foto' => 'nullable|image|max:2048',
            'file_ktp' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'file_ijazah' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'nama_lengkap' => 'required|string|max:150',
            'email' => 'required|email', 
            'password' => 'nullable|min:6|confirmed',
            'gender' => 'required|in:putra,putri',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required|string|max:50',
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
            'cabor_id.*'             => 'exists:cabors,id',
            'cabor_nomor_id'         => 'nullable|array',
            'cabor_spesialis_id'     => 'nullable|array',
            'master_lisensi_id'      => 'nullable|exists:master_lisensi,id', 
            'nama_lisensi_spesifik'  => 'nullable|string|max:150',
        ], $customMessages);

        DB::beginTransaction();

        try {
            $user = $pelatih->user;

            if (empty($pelatih->kode_pelatih)) {
                $prefix = '630';
                $roleCode = '05';
                $sequence = str_pad($pelatih->id, 3, '0', STR_PAD_LEFT);
                $kodePelatih = $prefix . $roleCode . $sequence;
                $pelatih->update(['kode_pelatih' => $kodePelatih]);
            } else {
                $kodePelatih = $pelatih->kode_pelatih;
            }

            if ($user) {
                $userData = [
                    'name' => $request->nama_lengkap,
                    'email' => $request->email,
                    'kode_pelatih' => $kodePelatih 
                ];
                if ($request->filled('password')) $userData['password'] = Hash::make($request->password);
                $user->update($userData);
            } else {
                $user = User::create([
                    'name' => $request->nama_lengkap,
                    'email' => $request->email,
                    'password' => Hash::make($request->filled('password') ? $request->password : 'password123'),
                    'kode_pelatih' => $kodePelatih, 
                ]);
                $user->assignRole('pelatih');
                $pelatih->user_id = $user->id; 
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

            if(!$pelatih->user_id || $pelatih->isDirty('user_id')) {
                $data['user_id'] = $user->id;
            }

            if ($request->hasFile('foto')) {
                if ($pelatih->foto && Storage::disk('public')->exists($pelatih->foto)) Storage::disk('public')->delete($pelatih->foto);
                $data['foto'] = $request->file('foto')->store('pelatih-foto', 'public');
                $user->update(['avatar_path' => $data['foto']]);
            }
            
            if ($request->hasFile('file_ktp')) {
                if ($pelatih->file_ktp && Storage::disk('public')->exists($pelatih->file_ktp)) Storage::disk('public')->delete($pelatih->file_ktp);
                $data['file_ktp'] = $request->file('file_ktp')->store('pelatih-ktp', 'public');
            }
            
            if ($request->hasFile('file_ijazah')) {
                if ($pelatih->file_ijazah && Storage::disk('public')->exists($pelatih->file_ijazah)) Storage::disk('public')->delete($pelatih->file_ijazah);
                $data['file_ijazah'] = $request->file('file_ijazah')->store('pelatih-ijazah', 'public');
            }

            $pelatih->update($data);

            if ($request->has('cabor_id')) {
                $syncData = [];
                $lisensiId = $request->master_lisensi_id;
                $lisensiSpesifik = $request->nama_lisensi_spesifik;

                foreach ($request->cabor_id as $index => $caborId) {
                    if (!empty($caborId)) {
                        $syncData[$caborId] = [
                            'master_lisensi_id'     => $lisensiId ?: null,
                            'nama_lisensi_spesifik' => $lisensiSpesifik ?: null,
                        ];
                    }
                }
                $pelatih->cabors()->sync($syncData);
            } else {
                $pelatih->cabors()->detach();
            }

            if ($request->has('cabor_nomor_id')) $pelatih->nomors()->sync(array_filter($request->cabor_nomor_id));
            else $pelatih->nomors()->detach();

            if ($request->has('cabor_spesialis_id')) $pelatih->spesialisasis()->sync(array_filter($request->cabor_spesialis_id));
            else $pelatih->spesialisasis()->detach();

            DB::commit();

            return redirect()->route('admin.pelatih.index')
                ->with('success', "Data Pelatih <strong>{$pelatih->nama_lengkap}</strong> berhasil diperbarui!");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal update pelatih: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui data pelatih. ' . $e->getMessage());
        }
    }

    public function destroy(Pelatih $pelatih)
    {
        if (Auth::user()->hasRole('pelatih')) abort(403);

        if (Auth::user()->hasRole('pemprov')) {
            $pemprovId = intval(substr(Auth::user()->kode_pemprov, -3));
            $isOwned = $pelatih->cabors()->where('pengurus_pbs_id', $pemprovId)->exists();
            if (!$isOwned) return abort(403);
        } elseif (Auth::user()->hasRole('cabor')) {
            $caborId = intval(substr(Auth::user()->kode_cabor, -3));
            $isOwned = $pelatih->cabors()->where('cabors.id', $caborId)->exists();
            if (!$isOwned) return abort(403);
        }

        DB::beginTransaction();
        try {
            $pelatih->cabors()->detach();
            $pelatih->nomors()->detach();
            $pelatih->spesialisasis()->detach();

            if ($pelatih->foto && Storage::disk('public')->exists($pelatih->foto)) Storage::disk('public')->delete($pelatih->foto);
            if ($pelatih->file_ktp && Storage::disk('public')->exists($pelatih->file_ktp)) Storage::disk('public')->delete($pelatih->file_ktp);
            if ($pelatih->file_ijazah && Storage::disk('public')->exists($pelatih->file_ijazah)) Storage::disk('public')->delete($pelatih->file_ijazah);
            
            $pelatih->delete(); 

            DB::commit();
            return redirect()->route('admin.pelatih.index')->with('success', "Data Pelatih <strong>{$pelatih->nama_lengkap}</strong> berhasil dihapus!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data pelatih.');
        }
    }
}