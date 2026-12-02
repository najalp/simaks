<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\User;
use App\Models\Pelatih;
use App\Models\RekamJejakKejuaraan;
use App\Models\AtletKategori;
use App\Models\AtletTesPeriode;
use App\Models\AtletTesPeriodeFisikUmum;
use App\Models\TesFisikUmumItem; 
use App\Models\Wilayah;
use App\Models\TesKesehatan;
use App\Models\TesPsikologi;
use App\Models\AtletTesKesehatan; 
use App\Models\AtletTesPsikologi; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\Imports\AtletImport;
use App\Exports\AtletExport;
use App\Imports\PrestasiImport;
use App\Exports\PrestasiExport;
use Maatwebsite\Excel\Facades\Excel;

class AtletController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Atlet::with(['cabors', 'nomors', 'spesialisasis', 'kategori', 'user', 'verification.verifier']);

        $pemprovId = null;
        $caborId = null;
        $pelatihId = null;

        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $query->whereHas('cabors', function($q) use ($pemprovId) { $q->where('pengurus_pbs_id', $pemprovId); });
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborId = intval(substr($user->kode_cabor, -3));
            $query->whereHas('cabors', function($q) use ($caborId) { $q->where('cabors.id', $caborId); });
        } elseif ($user->hasRole('pelatih')) {
            $pelatih = Pelatih::where('user_id', $user->id)->first();
            $pelatihId = $pelatih ? $pelatih->id : 0;
            $query->whereHas('pelatihs', function($q) use ($pelatihId) { $q->where('pelatih.id', $pelatihId); });
        } elseif ($user->hasRole('atlet')) {
            $query->where('user_id', $user->id);
        }
        
        $query->when($request->cabor_id, function ($q) use ($request) {
            $q->whereHas('cabors', function($q2) use ($request) { $q2->where('cabor_id', $request->cabor_id); });
        })->when($request->nomor_id, function ($q) use ($request) {
            $q->whereHas('nomors', function($q2) use ($request) { $q2->where('cabor_nomor_id', $request->nomor_id); });
        })->when($request->spesialis_id, function ($q) use ($request) {
            $q->whereHas('spesialisasis', function($q2) use ($request) { $q2->where('cabor_spesialis_id', $request->spesialis_id); });
        })->when($request->kategori_id, function ($q) use ($request) {
            $q->where('kategori_atlet_id', $request->kategori_id);
        })->when($request->search, function ($q) use ($request) {
            $q->where('nama_lengkap', 'LIKE', "%{$request->search}%");
        });

        $atlets = $query->latest()->paginate(20)->withQueryString();

        if ($user->hasRole('pelatih') && isset($pelatih)) {
            $cabors = $pelatih->cabors; 
        } else {
            $caborQuery = Cabor::with('nomors.spesialis');
            if ($pemprovId) {
                $caborQuery->where('pengurus_pbs_id', $pemprovId);
            } elseif ($caborId) {
                $caborQuery->where('id', $caborId);
            }
            $cabors = $caborQuery->get();
        }
        
        $kategoriList = AtletKategori::orderBy('nama_kategori')->get();

        $baseStat = Atlet::query();
        if ($pemprovId) $baseStat->whereHas('cabors', function($q) use ($pemprovId) { $q->where('pengurus_pbs_id', $pemprovId); });
        elseif ($caborId) $baseStat->whereHas('cabors', function($q) use ($caborId) { $q->where('cabors.id', $caborId); });
        elseif ($pelatihId) $baseStat->whereHas('pelatihs', function($q) use ($pelatihId) { $q->where('pelatih.id', $pelatihId); });
        elseif ($user->hasRole('atlet')) $baseStat->where('user_id', $user->id);

        $totalAtlet = (clone $baseStat)->count();
        $totalPutra = (clone $baseStat)->where('gender', 'putra')->count();
        $totalPutri = (clone $baseStat)->where('gender', 'putri')->count();

        return view('admin.atlet.index', compact('atlets', 'cabors', 'kategoriList', 'totalAtlet', 'totalPutra', 'totalPutri'));
    }

    public function create(Request $request)
    {
        if(Auth::user()->hasRole(['atlet', 'pelatih'])) abort(403, 'Akses Ditolak. Anda tidak memiliki izin menambah atlet baru.');

        $user = Auth::user();
        $caborQuery = Cabor::with('nomors.spesialis');
        
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $caborQuery->where('pengurus_pbs_id', intval(substr($user->kode_pemprov, -3)));
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborQuery->where('id', intval(substr($user->kode_cabor, -3)));
        }

        $cabors = $caborQuery->get();
        $selectedCabor = $request->query('cabor_id');
        if ($user->hasRole('cabor') && $user->kode_cabor) $selectedCabor = intval(substr($user->kode_cabor, -3));

        $kategoriList = AtletKategori::orderBy('nama_kategori')->get();
        $provinces = Wilayah::whereRaw('LENGTH(kode) = 2')->orderBy('nama')->get();

        return view('admin.atlet.create', compact('cabors', 'selectedCabor', 'kategoriList', 'provinces'));
    }

    public function store(Request $request)
    {
        if(Auth::user()->hasRole(['atlet', 'pelatih'])) abort(403);

        $customMessages = [
            'nama_lengkap.required'  => 'Nama Lengkap wajib diisi.',
            'gender.required'        => 'Jenis Kelamin wajib dipilih.',
            'tanggal_lahir.required' => 'Tanggal Lahir wajib diisi.',
            'cabor_id.required'      => 'Anda wajib memilih minimal 1 Cabang Olahraga.',
            'email.required'         => 'Email Resmi wajib diisi.',
            'no_hp.required'         => 'No. HP / WhatsApp wajib diisi.', 
            'password.confirmed'     => 'Konfirmasi Password tidak cocok.',
            'foto.image'             => 'File unggahan harus berupa gambar (JPG/PNG).',
            'provinsi_kode.required'  => 'Provinsi Domisili wajib dipilih.',
            'alamat_detail.required'  => 'Jalan/RT/RW Domisili wajib diisi.',
        ];

        $request->validate([
            'nama_lengkap'   => 'required|string|max:150',
            'gender'         => 'required|in:putra,putri',
            'tanggal_lahir'  => 'required|date',
            'cabor_id'       => 'required|array|min:1', 
            'email'          => 'required|email', 
            'no_hp'          => 'required|string|max:20', 
            'password'       => 'nullable|string|confirmed',
            'foto'           => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048',
            'provinsi_kode'  => 'required',
            'kabupaten_kode' => 'required',
            'kecamatan_kode' => 'required',
            'desa_kode'      => 'required',
            'alamat_detail'  => 'required|string',
            'ktp_provinsi_kode'  => 'required_unless:is_ktp_sama,1',
            'ktp_kabupaten_kode' => 'required_unless:is_ktp_sama,1',
            'ktp_kecamatan_kode' => 'required_unless:is_ktp_sama,1',
            'ktp_desa_kode'      => 'required_unless:is_ktp_sama,1',
            'ktp_alamat_detail'  => 'required_unless:is_ktp_sama,1|string|nullable',
        ], $customMessages);

        DB::beginTransaction();
        try {
            $atletData = $request->except(['password','password_confirmation', 'is_ktp_sama', 'cabor_id', 'cabor_nomor_id', 'cabor_spesialis_id', 'pelatih_id']);

            if ($request->has('is_ktp_sama') && $request->is_ktp_sama == '1') {
                $atletData['ktp_alamat_detail'] = $request->alamat_detail;
                $atletData['ktp_provinsi_kode'] = $request->provinsi_kode;
                $atletData['ktp_kabupaten_kode'] = $request->kabupaten_kode;
                $atletData['ktp_kecamatan_kode'] = $request->kecamatan_kode;
                $atletData['ktp_desa_kode'] = $request->desa_kode;
            }

            if ($request->hasFile('foto')) $atletData['foto'] = $request->file('foto')->store('atlet-foto', 'public');

            $atlet = Atlet::create($atletData);

            if($request->has('cabor_id')) $atlet->cabors()->sync(array_filter($request->cabor_id));
            if($request->has('cabor_nomor_id')) $atlet->nomors()->sync(array_filter($request->cabor_nomor_id));
            if($request->has('cabor_spesialis_id')) $atlet->spesialisasis()->sync(array_filter($request->cabor_spesialis_id));
            if($request->has('pelatih_id')) $atlet->pelatihs()->sync(array_filter($request->pelatih_id));

            $prefix = "630"; $roleCode = "4"; $yearSuffix = substr(date('Y'), -3); 
            $sequence = str_pad($atlet->id, 4, "0", STR_PAD_LEFT); 
            $kodeAtlet = $prefix . $roleCode . $yearSuffix . $sequence;

            $atlet->update(['kode_atlet' => $kodeAtlet]);

            $parts = explode('-', $request->tanggal_lahir);
            $passwordRaw = $request->password ?: ($parts[2] . $parts[1] . substr($parts[0], -2));

            $user = User::create([
                'name'        => $request->nama_lengkap,
                'email'       => $request->email,
                'kode_atlet'  => $kodeAtlet, 
                'password'    => Hash::make($passwordRaw),
            ]);

            try { $user->assignRole('atlet'); } catch (\Throwable $e) {}
            $atlet->update(['user_id' => $user->id]);

            DB::commit();
            return redirect()->route('admin.atlet.index')->with('success', "Atlet & Akun berhasil dibuat. Kode Login (Kode Atlet): <strong>$kodeAtlet</strong>");

        } catch (\Throwable $e) {
            DB::rollBack();
            if (isset($atletData['foto']) && Storage::disk('public')->exists($atletData['foto'])) Storage::disk('public')->delete($atletData['foto']);
            return back()->withInput()->with('error', 'Gagal menyimpan atlet: ' . $e->getMessage());
        }
    }

    public function show($id, Request $request)
    {
        $atlet = Atlet::with(['cabors', 'nomors', 'spesialisasis', 'pelatihs', 'provinsi', 'kabupaten', 'kecamatan', 'desa', 'user', 'tesKesehatan', 'tesPsikologi'])->findOrFail($id);
        $user = Auth::user();

        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            if (!$atlet->cabors()->where('pengurus_pbs_id', intval(substr($user->kode_pemprov, -3)))->exists()) return redirect()->route('admin.atlet.index')->with('error', 'Akses Ditolak.');
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            if (!$atlet->cabors()->where('cabors.id', intval(substr($user->kode_cabor, -3)))->exists()) return redirect()->route('admin.atlet.index')->with('error', 'Akses Ditolak.');
        } elseif ($user->hasRole('pelatih')) {
            $pelatih = Pelatih::where('user_id', $user->id)->first();
            if (!$pelatih || !$atlet->pelatihs->contains('id', $pelatih->id)) return redirect()->route('admin.atlet.index')->with('error', 'Akses Ditolak. Bukan atlet binaan Anda.');
        } elseif ($user->hasRole('atlet') && $atlet->user_id != $user->id) {
            return abort(403, 'Akses Ditolak.');
        }

        if ($user->hasRole('pelatih') && isset($pelatih)) {
            $cabors = $pelatih->cabors;
        } else {
            $caborQuery = Cabor::with('nomors.spesialis');
            if ($user->hasRole('pemprov') && $user->kode_pemprov) $caborQuery->where('pengurus_pbs_id', intval(substr($user->kode_pemprov, -3)));
            elseif ($user->hasRole('cabor') && $user->kode_cabor) $caborQuery->where('id', intval(substr($user->kode_cabor, -3)));
            $cabors = $caborQuery->get();
        }
        
        $selectedCabor = null; 
        $kategoriList = AtletKategori::orderBy('nama_kategori')->get();
        $provinces = Wilayah::whereRaw('LENGTH(kode) = 2')->orderBy('nama')->get();
        $rekamKejuaraans = RekamJejakKejuaraan::orderBy('nama_kejuaraan')->get();
        
        $fisikPeriodes = AtletTesPeriodeFisikUmum::where('atlet_id', $atlet->id)->orderByDesc('tanggal_tes')->get();
        $kecabanganPeriodes = AtletTesPeriode::where('atlet_id', $atlet->id)->orderByDesc('tanggal_tes')->get();
        $keterampilanPeriodes = DB::table('atlet_keterampilan_periode')->where('atlet_id', $atlet->id)->orderByDesc('tanggal_tes')->get();

        $historyFisik = AtletTesPeriodeFisikUmum::with(['nilai.item'])->where('atlet_id', $atlet->id)->orderBy('tanggal_tes', 'asc')->get();
        $grafikFisik['labels'] = $historyFisik->pluck('tanggal_tes')->map(fn($d) => date('d M Y', strtotime($d)))->toArray();
        $grafikFisik['line_series'] = [];

        $usedItemIds = [];
        foreach ($historyFisik as $h) {
            foreach ($h->nilai as $n) {
                if ($n->item_id) $usedItemIds[] = $n->item_id; 
            }
        }
        $activeItems = TesFisikUmumItem::whereIn('id', array_unique($usedItemIds))->get();

        foreach($activeItems as $item) {
            $dataSeries = [];
            foreach($historyFisik as $h) {
                $valObj = $h->nilai->first(function($val) use ($item) { return $val->item_id == $item->id; });
                $dataSeries[] = $valObj ? (float)$valObj->nilai : null;
            }
            $grafikFisik['line_series'][] = [
                'label' => $item->nama_item, 'data' => $dataSeries,
                'borderColor' => sprintf('#%06X', mt_rand(0, 0xFFFFFF)),
                'fill' => false, 'tension' => 0.1
            ];
        }
        
        $grafikFisik['radar_labels'] = []; $grafikFisik['radar_latest'] = []; $grafikFisik['radar_prev'] = [];
        $grafikCabor = ['labels' => [], 'line_series' => [], 'radar_labels' => [], 'radar_latest' => [], 'radar_prev' => []];

        $masterKesehatan = TesKesehatan::with('items')->orderBy('id', 'asc')->get();
        $riwayatKesehatan = AtletTesKesehatan::where('atlet_id', $atlet->id)->orderByDesc('tanggal_tes')->get();
        
        $masterPsikologi = TesPsikologi::with('items')->orderBy('id', 'asc')->get();
        $riwayatPsikologi = AtletTesPsikologi::where('atlet_id', $atlet->id)->orderByDesc('tanggal_tes')->get(); 

        $tab = $request->query('tab', 'profil'); $activeTab = $tab; 
        
        $views = [
            'profil'       => 'admin.atlet._show_profil',
            'biodata'      => 'admin.atlet._show_biodata',
            'alamat'       => 'admin.atlet._show_profil', 
            'dokumen'      => 'admin.atlet._show_dokumen',
            'prestasi'     => 'admin.atlet._show_prestasi',
            'fisikumum'    => 'admin.atlet._show_fisikumum',
            'kecabangan'   => 'admin.atlet._show_fisikcabor',    
            'keterampilan' => 'admin.atlet._show_keterampilan',
            'headtohead'   => 'admin.atlet._show_fisikcabor',
            'grafik'       => 'admin.atlet._edit_grafik', 
            'kesehatan'    => 'admin.atlet._show_kesehatan', 
            'psikologi'    => 'admin.atlet._show_psikologi', 
        ];
        $tabView = $views[$tab] ?? $views['profil'];

        return view('admin.atlet.show', compact(
            'atlet', 'activeTab', 'tabView', 'tab',        
            'cabors', 'selectedCabor', 'kategoriList', 'provinces',
            'rekamKejuaraans', 'fisikPeriodes', 'kecabanganPeriodes', 'keterampilanPeriodes',
            'grafikFisik', 'grafikCabor',
            'masterKesehatan', 'riwayatKesehatan', 
            'masterPsikologi', 'riwayatPsikologi'  
        ));
    }

    public function edit(Atlet $atlet, Request $request)
    {
        $user = Auth::user();
        if($user->hasRole('atlet') && $atlet->user_id != $user->id) return abort(403);
        
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            if (!$atlet->cabors()->where('pengurus_pbs_id', intval(substr($user->kode_pemprov, -3)))->exists()) return redirect()->route('admin.atlet.index')->with('error', 'Akses Edit Ditolak.');
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            if (!$atlet->cabors()->where('cabors.id', intval(substr($user->kode_cabor, -3)))->exists()) return redirect()->route('admin.atlet.index')->with('error', 'Akses Edit Ditolak.');
        } elseif ($user->hasRole('pelatih')) {
            $pelatih = Pelatih::where('user_id', $user->id)->first();
            if (!$pelatih || !$atlet->pelatihs->contains('id', $pelatih->id)) return redirect()->route('admin.atlet.index')->with('error', 'Akses Ditolak. Bukan atlet binaan Anda.');
        }

        if ($user->hasRole('pelatih') && isset($pelatih)) {
            $cabors = $pelatih->cabors;
        } else {
            $caborQuery = Cabor::with('nomors.spesialis');
            if ($user->hasRole('pemprov') && $user->kode_pemprov) $caborQuery->where('pengurus_pbs_id', intval(substr($user->kode_pemprov, -3)));
            elseif ($user->hasRole('cabor') && $user->kode_cabor) $caborQuery->where('id', intval(substr($user->kode_cabor, -3)));
            $cabors = $caborQuery->get();
        }

        $selectedCabor = null; 
        $kategoriList = \App\Models\AtletKategori::orderBy('nama_kategori')->get();
        $provinces = \App\Models\Wilayah::whereRaw('LENGTH(kode) = 2')->orderBy('nama')->get();
        $rekamKejuaraans = \App\Models\RekamJejakKejuaraan::orderBy('nama_kejuaraan')->get();
        
        $fisikPeriodes = \App\Models\AtletTesPeriodeFisikUmum::where('atlet_id', $atlet->id)->orderByDesc('tanggal_tes')->get();
        $kecabanganPeriodes = \App\Models\AtletTesPeriode::where('atlet_id', $atlet->id)->orderByDesc('tanggal_tes')->get();
        $keterampilanPeriodes = DB::table('atlet_keterampilan_periode')->where('atlet_id', $atlet->id)->orderByDesc('tanggal_tes')->get();

        $masterKesehatan = TesKesehatan::with('items')->orderBy('id', 'asc')->get();
        $riwayatKesehatan = AtletTesKesehatan::where('atlet_id', $atlet->id)->orderByDesc('tanggal_tes')->get();

        $masterPsikologi = TesPsikologi::with('items')->orderBy('id', 'asc')->get();
        $riwayatPsikologi = AtletTesPsikologi::where('atlet_id', $atlet->id)->orderByDesc('tanggal_tes')->get(); 

        $grafikFisik = ['labels' => [], 'line_series' => [], 'radar_labels' => [], 'radar_latest' => [], 'radar_prev' => []];
        $grafikCabor = ['labels' => [], 'line_series' => [], 'radar_labels' => [], 'radar_latest' => [], 'radar_prev' => []];

        $readonlyTes = $user->hasRole('atlet'); 

        return view('admin.atlet.edit', compact(
            'atlet', 'cabors', 'selectedCabor', 'kategoriList', 'provinces',  
            'rekamKejuaraans', 'fisikPeriodes', 'kecabanganPeriodes', 'keterampilanPeriodes',
            'grafikFisik', 'grafikCabor',
            'masterKesehatan', 'riwayatKesehatan', 
            'masterPsikologi', 'riwayatPsikologi',
            'readonlyTes' 
        ));
    }

    public function update(Request $request, Atlet $atlet)
    {
        $user = Auth::user();
        if($user->hasRole('atlet') && $atlet->user_id != $user->id) return abort(403);
        if($user->hasRole('pelatih')) {
            $pelatih = Pelatih::where('user_id', $user->id)->first();
            if (!$pelatih || !$atlet->pelatihs->contains('id', $pelatih->id)) return abort(403);
        }

        $customMessages = [
            'nama_lengkap.required'  => 'Nama Lengkap wajib diisi.',
            'gender.required'        => 'Jenis Kelamin wajib dipilih.',
            'tanggal_lahir.required' => 'Tanggal Lahir wajib diisi.',
            'cabor_id.required'      => 'Cabang Olahraga wajib dipilih.',
            'email.required'         => 'Email Resmi wajib diisi.',
            'password.confirmed'     => 'Konfirmasi Password tidak cocok.',
            'foto.image'             => 'File unggahan harus berupa gambar.',
            'foto.max'               => 'Ukuran file foto terlalu besar! Maksimal 2 MB.',
            'provinsi_kode.required'  => 'Provinsi Domisili wajib dipilih.',
            'alamat_detail.required'  => 'Jalan/RT/RW Domisili wajib diisi.',
        ];

        $request->validate([
            'nama_lengkap'   => 'required|string|max:150',
            'gender'         => 'required|in:putra,putri',
            'tanggal_lahir'  => 'required|date',
            'cabor_id'       => 'required|array|min:1',
            'email'          => 'required|email', 
            'no_hp'          => 'required|string|max:20', 
            'password'       => 'nullable|string|confirmed',
            'foto'           => 'nullable|image|max:2048',
            'provinsi_kode'  => 'required',
            'kabupaten_kode' => 'required',
            'kecamatan_kode' => 'required',
            'desa_kode'      => 'required',
            'alamat_detail'  => 'required|string',
            'ktp_provinsi_kode'  => 'required_unless:is_ktp_sama,1',
            'ktp_kabupaten_kode' => 'required_unless:is_ktp_sama,1',
            'ktp_kecamatan_kode' => 'required_unless:is_ktp_sama,1',
            'ktp_desa_kode'      => 'required_unless:is_ktp_sama,1',
            'ktp_alamat_detail'  => 'required_unless:is_ktp_sama,1|string|nullable',
        ], $customMessages);

        DB::beginTransaction();
        try {
            $data = $request->except(['password','password_confirmation', 'is_ktp_sama', 'cabor_id', 'cabor_nomor_id', 'cabor_spesialis_id', 'pelatih_id']);

            if ($request->has('is_ktp_sama') && $request->is_ktp_sama == '1') {
                $data['ktp_alamat_detail'] = $request->alamat_detail;
                $data['ktp_provinsi_kode'] = $request->provinsi_kode;
                $data['ktp_kabupaten_kode'] = $request->kabupaten_kode;
                $data['ktp_kecamatan_kode'] = $request->kecamatan_kode;
                $data['ktp_desa_kode'] = $request->desa_kode;
            }

            if ($request->hasFile('foto')) {
                if ($atlet->foto && Storage::disk('public')->exists($atlet->foto)) Storage::disk('public')->delete($atlet->foto);
                $data['foto'] = $request->file('foto')->store('atlet-foto','public');
            }

            $atlet->update($data);

            if($request->has('cabor_id')) $atlet->cabors()->sync(array_filter($request->cabor_id));
            if($request->has('cabor_nomor_id')) $atlet->nomors()->sync(array_filter($request->cabor_nomor_id));
            if($request->has('cabor_spesialis_id')) $atlet->spesialisasis()->sync(array_filter($request->cabor_spesialis_id));
            if($request->has('pelatih_id')) $atlet->pelatihs()->sync(array_filter($request->pelatih_id));

            $kodeAtlet = $atlet->kode_atlet;
            if (empty($kodeAtlet)) {
                $prefix = "630"; $roleCode = "4"; $yearSuffix = substr($atlet->created_at->format('Y'), -3); 
                $sequence = str_pad($atlet->id, 4, "0", STR_PAD_LEFT);
                $kodeAtlet = $prefix . $roleCode . $yearSuffix . $sequence;
                $atlet->update(['kode_atlet' => $kodeAtlet]);
            }

            $userAkun = $atlet->user;
            if ($userAkun) {
                $userAkun->name = $request->nama_lengkap;
                $userAkun->email = $request->email;
                $userAkun->kode_atlet = $kodeAtlet; 
                if ($request->filled('password')) $userAkun->password = Hash::make($request->password);
                $userAkun->save();
            } else {
                $parts = explode('-', $request->tanggal_lahir);
                $passwordRaw = $request->password ?: ($parts[2] . $parts[1] . substr($parts[0], -2));
                $userAkun = User::create([
                    'name' => $request->nama_lengkap, 'email' => $request->email,
                    'kode_atlet' => $kodeAtlet, 'password' => Hash::make($passwordRaw),
                ]);
                try { $userAkun->assignRole('atlet');} catch (\Throwable $e) {}
                $atlet->update(['user_id' => $userAkun->id]);
            }

            DB::commit();
            return redirect()->route('admin.atlet.index')->with('success', 'Data berhasil diperbarui.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui atlet: ' . $e->getMessage());
        }
    }

    public function destroy(Atlet $atlet)
    {
        $user = Auth::user();
        if($user->hasRole(['atlet', 'pelatih'])) abort(403);
        if($user->hasRole('cabor')) {
            $caborId = intval(substr($user->kode_cabor, -3));
            if (!$atlet->cabors()->where('cabors.id', $caborId)->exists()) return abort(403);
        }

        DB::beginTransaction();
        try {
            if ($atlet->foto && Storage::disk('public')->exists($atlet->foto)) {
                Storage::disk('public')->delete($atlet->foto);
            }
            $atlet->delete();
            DB::commit();
            return redirect()->route('admin.atlet.index')->with('success', "Data berhasil dihapus!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    public function template() { $emptyData = collect([]); return Excel::download(new AtletExport($emptyData), 'Template_Import_Atlet.xlsx'); }
    public function import(Request $request) {
        $request->validate(['file_excel' => 'required|mimes:xlsx,xls,csv|max:10240']);
        try {
            Excel::import(new AtletImport, $request->file('file_excel'));
            return back()->with('success', 'Data Atlet berhasil diimport secara massal.');
        } catch (\Exception $e) { return back()->with('error', 'Gagal import: ' . $e->getMessage()); }
    }
    public function templatePrestasi() { $emptyData = collect([]); return Excel::download(new PrestasiExport($emptyData), 'Template_Import_Prestasi_Atlet.xlsx'); }
    public function importPrestasi(Request $request) {
        $request->validate(['file_excel_prestasi' => 'required|mimes:xlsx,xls,csv|max:10240']);
        try {
            Excel::import(new PrestasiImport, $request->file('file_excel_prestasi'));
            return redirect()->route('admin.laporan.atlet', ['tab' => 'prestasi'])->with('success', 'Data Prestasi Atlet berhasil diimport.');
        } catch (\Exception $e) { return redirect()->route('admin.laporan.atlet', ['tab' => 'prestasi'])->with('error', 'Gagal import: ' . $e->getMessage()); }
    }
}