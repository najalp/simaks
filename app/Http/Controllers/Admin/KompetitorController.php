<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kompetitor;
use App\Models\Cabor;
use App\Models\Pelatih;
use App\Models\RekamJejakKejuaraan;
use App\Models\RekamJejakJenis;
use App\Models\AtletKategori; 
use App\Models\Wilayah;
use App\Models\TesKesehatan;
use App\Models\TesPsikologi;
use App\Models\KompetitorTesKesehatan; 
use App\Models\KompetitorTesPsikologi; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\Imports\KompetitorImport;
use App\Exports\KompetitorExport;
use App\Imports\KompetitorPrestasiImport;
use App\Exports\KompetitorPrestasiExport;
use Maatwebsite\Excel\Facades\Excel;

class KompetitorController extends Controller
{
    private function checkAccess(Kompetitor $kompetitor) {
        $user = Auth::user();
        if ($user->hasRole(['admin', 'super-admin'])) return true;
        
        $kompetitorCaborIds = $kompetitor->cabors()->pluck('cabors.id')->toArray();

        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            if (empty($kompetitorCaborIds)) return true; 
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $pemprovCaborIds = Cabor::where('pengurus_pbs_id', $pemprovId)->pluck('id')->toArray();
            if (count(array_intersect($pemprovCaborIds, $kompetitorCaborIds)) > 0) return true;
        }
        if ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborId = intval(substr($user->kode_cabor, -3));
            if (in_array($caborId, $kompetitorCaborIds)) return true;
        }
        if ($user->hasRole('pelatih')) {
            $pelatih = Pelatih::with('cabors')->where('user_id', $user->id)->first();
            $pelatihCaborIds = $pelatih ? $pelatih->cabors->pluck('id')->toArray() : [];
            if (count(array_intersect($pelatihCaborIds, $kompetitorCaborIds)) > 0) return true;
        }
        abort(403, 'Akses Ditolak. Data Kompetitor ini tidak berada di bawah Cabang Olahraga Anda.');
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Kompetitor::with(['cabors', 'nomors', 'spesialisasis', 'kategori', 'verification.verifier']);
        $baseStat = Kompetitor::query();

        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            
            $query->where(function($q) use ($pemprovId) {
                $q->whereHas('cabors', function($qCabor) use ($pemprovId) {
                    $qCabor->where('cabors.pengurus_pbs_id', $pemprovId); 
                })->orWhereDoesntHave('cabors');
            });
            
            $baseStat->where(function($q) use ($pemprovId) {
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
            $baseStat->whereHas('cabors', function($q) use ($caborId) {
                $q->where('cabors.id', $caborId);
            });
        } 
        elseif ($user->hasRole('pelatih')) {
            $pelatih = Pelatih::with('cabors')->where('user_id', $user->id)->first();
            $pelatihCaborIds = $pelatih ? $pelatih->cabors->pluck('id')->toArray() : [];
            
            $query->whereHas('cabors', function($q) use ($pelatihCaborIds) {
                $q->whereIn('cabors.id', $pelatihCaborIds);
            });
            $baseStat->whereHas('cabors', function($q) use ($pelatihCaborIds) {
                $q->whereIn('cabors.id', $pelatihCaborIds);
            });
        }
        
        $query->when($request->cabor_id, function ($q) use ($request) {
            $q->whereHas('cabors', function($q2) use ($request) {
                $q2->where('cabors.id', $request->cabor_id);
            });
        })->when($request->nomor_id, function ($q) use ($request) {
            $q->whereHas('nomors', function($q2) use ($request) {
                $q2->where('cabor_nomors.id', $request->nomor_id);
            });
        })->when($request->spesialis_id, function ($q) use ($request) {
            $q->whereHas('spesialisasis', function($q2) use ($request) {
                $q2->where('cabor_spesialis.id', $request->spesialis_id);
            });
        })->when($request->kategori_id, function ($q) use ($request) {
            $q->where('kategori_kompetitor_id', $request->kategori_id);
        })->when($request->search, function ($q) use ($request) {
            $q->where(function($sq) use ($request) {
                $sq->where('nama_lengkap', 'LIKE', "%{$request->search}%")
                   ->orWhere('nik', 'LIKE', "%{$request->search}%");
            });
        });

        $kompetitors = $query->latest()->paginate(20)->withQueryString();

        $caborQuery = Cabor::with('nomors.spesialis');
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $caborQuery->where('pengurus_pbs_id', intval(substr($user->kode_pemprov, -3)));
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborQuery->where('id', intval(substr($user->kode_cabor, -3)));
        } elseif ($user->hasRole('pelatih')) {
            $pelatihCaborIds = Pelatih::with('cabors')->where('user_id', $user->id)->first()->cabors->pluck('id')->toArray() ?? [];
            $caborQuery->whereIn('id', $pelatihCaborIds);
        }
        $cabors = $caborQuery->get();
        
        $kategoriList = AtletKategori::orderBy('nama_kategori')->get();

        $totalKompetitor = (clone $baseStat)->count();
        $totalPutra = (clone $baseStat)->where('gender', 'putra')->count();
        $totalPutri = (clone $baseStat)->where('gender', 'putri')->count();

        return view('admin.kompetitor.index', compact(
            'kompetitors', 'cabors', 'kategoriList', 'totalKompetitor', 'totalPutra', 'totalPutri'
        ));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        $caborQuery = Cabor::with('nomors.spesialis');
        
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $caborQuery->where('pengurus_pbs_id', intval(substr($user->kode_pemprov, -3)));
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborQuery->where('id', intval(substr($user->kode_cabor, -3)));
        } elseif ($user->hasRole('pelatih')) {
            $pelatihCaborIds = Pelatih::with('cabors')->where('user_id', $user->id)->first()->cabors->pluck('id')->toArray() ?? [];
            $caborQuery->whereIn('id', $pelatihCaborIds);
        }

        $cabors = $caborQuery->get();
        $selectedCabor = $request->query('cabor_id');
        if ($user->hasRole('cabor') && $user->kode_cabor) $selectedCabor = intval(substr($user->kode_cabor, -3));

        $kategoriList = AtletKategori::orderBy('nama_kategori')->get();
        $provinces = Wilayah::whereRaw('LENGTH(kode) = 2')->orderBy('nama')->get();

        return view('admin.kompetitor.create', compact('cabors', 'selectedCabor', 'kategoriList', 'provinces'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap'   => 'required|string|max:150',
            'gender'         => 'nullable|in:putra,putri',
            'tanggal_lahir'  => 'nullable|date',
            'cabor_id'       => 'nullable|array', 
            'no_hp'          => 'nullable|string|max:20', 
            'foto'           => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048',
            'provinsi_kode'  => 'nullable',
            'kabupaten_kode' => 'nullable',
            'kecamatan_kode' => 'nullable',
            'desa_kode'      => 'nullable',
            'alamat_detail'  => 'nullable|string',
            'ktp_provinsi_kode'  => 'nullable',
            'ktp_kabupaten_kode' => 'nullable',
            'ktp_kecamatan_kode' => 'nullable',
            'ktp_desa_kode'      => 'nullable',
            'ktp_alamat_detail'  => 'nullable|string',
        ], [
            'nama_lengkap.required' => 'Nama Lengkap wajib diisi.',
            'foto.image' => 'File unggahan harus berupa gambar.',
            'foto.max'   => 'Ukuran file foto terlalu besar! Maksimal 2 MB.'
        ]);

        DB::beginTransaction();

        try {
            $kompetitorData = $request->except(['password','password_confirmation', 'email', 'is_ktp_sama', 'cabor_id', 'cabor_nomor_id', 'cabor_spesialis_id', 'pelatih_id']);

            if ($request->has('is_ktp_sama') && $request->is_ktp_sama == '1') {
                $kompetitorData['ktp_alamat_detail'] = $request->alamat_detail;
                $kompetitorData['ktp_provinsi_kode'] = $request->provinsi_kode;
                $kompetitorData['ktp_kabupaten_kode'] = $request->kabupaten_kode;
                $kompetitorData['ktp_kecamatan_kode'] = $request->kecamatan_kode;
                $kompetitorData['ktp_desa_kode'] = $request->desa_kode;
            }

            if ($request->hasFile('foto')) {
                $kompetitorData['foto'] = $request->file('foto')->store('kompetitor-foto', 'public');
            }

            $kompetitor = Kompetitor::create($kompetitorData);

            $caborIds = $request->has('cabor_id') ? array_filter($request->cabor_id) : [];
            $pelatihIds = $request->has('pelatih_id') ? array_filter($request->pelatih_id) : [];
            
            $user = Auth::user();
            if ($user->hasRole('cabor') && $user->kode_cabor) {
                $caborIds[] = intval(substr($user->kode_cabor, -3));
            } 
            if ($user->hasRole('pelatih')) {
                $pelatih = Pelatih::with('cabors')->where('user_id', $user->id)->first();
                if ($pelatih) {
                    foreach($pelatih->cabors as $c) {
                        $caborIds[] = $c->id;
                    }
                }
            }

            $kompetitor->cabors()->sync(array_unique($caborIds));
            if(!empty($pelatihIds)) { $kompetitor->pelatihs()->sync(array_unique($pelatihIds)); }
            
            if($request->has('cabor_nomor_id')) { $kompetitor->nomors()->sync(array_filter($request->cabor_nomor_id)); }
            if($request->has('cabor_spesialis_id')) { $kompetitor->spesialisasis()->sync(array_filter($request->cabor_spesialis_id)); }

            DB::commit();
            return redirect()->route('admin.kompetitor.index')->with('success', "Data Kompetitor berhasil ditambahkan.");

        } catch (\Throwable $e) {
            DB::rollBack();
            if (isset($kompetitorData['foto']) && Storage::disk('public')->exists($kompetitorData['foto'])) {
                Storage::disk('public')->delete($kompetitorData['foto']);
            }
            return back()->withInput()->with('error', 'Gagal menyimpan kompetitor: ' . $e->getMessage());
        }
    }

    public function show($id, Request $request)
    {
        $kompetitor = Kompetitor::with([
            'cabors', 'nomors', 'spesialisasis', 'pelatihs', 'provinsi', 
            'kabupaten', 'kecamatan', 'desa', 
            'tesKesehatan', 'tesPsikologi' 
        ])->findOrFail($id);

        $this->checkAccess($kompetitor);

        $user = Auth::user();
        $caborQuery = Cabor::with('nomors.spesialis');
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $caborQuery->where('pengurus_pbs_id', intval(substr($user->kode_pemprov, -3)));
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborQuery->where('id', intval(substr($user->kode_cabor, -3)));
        } elseif ($user->hasRole('pelatih')) {
            $pelatihCaborIds = Pelatih::with('cabors')->where('user_id', $user->id)->first()->cabors->pluck('id')->toArray() ?? [];
            $caborQuery->whereIn('id', $pelatihCaborIds);
        }
        
        $cabors = $caborQuery->get();
        $selectedCabor = null; 
        $kategoriList = AtletKategori::orderBy('nama_kategori')->get();
        $provinces = Wilayah::whereRaw('LENGTH(kode) = 2')->orderBy('nama')->get();
        $rekamKejuaraans = RekamJejakKejuaraan::orderBy('nama_kejuaraan')->get();
        
        $fisikPeriodes = DB::table('kompetitor_tes_periode_fisik_umum')->where('kompetitor_id', $kompetitor->id)->orderByDesc('tanggal_tes')->get();
        $kecabanganPeriodes = DB::table('kompetitor_tes_periode')->where('kompetitor_id', $kompetitor->id)->orderByDesc('tanggal_tes')->get();
        $keterampilanPeriodes = DB::table('kompetitor_keterampilan_periode')->where('kompetitor_id', $kompetitor->id)->orderByDesc('tanggal_tes')->get();

        $historyFisik = []; 
        $grafikFisik['labels'] = [];
        $grafikFisik['line_series'] = [];
        $grafikFisik['radar_labels'] = []; $grafikFisik['radar_latest'] = []; $grafikFisik['radar_prev'] = [];
        $grafikCabor = ['labels' => [], 'line_series' => [], 'radar_labels' => [], 'radar_latest' => [], 'radar_prev' => []];

        $masterKesehatan = TesKesehatan::with('items')->orderBy('id', 'asc')->get();
        $riwayatKesehatan = KompetitorTesKesehatan::where('kompetitor_id', $kompetitor->id)->orderByDesc('tanggal_tes')->get();
        
        $masterPsikologi = TesPsikologi::with('items')->orderBy('id', 'asc')->get();
        $riwayatPsikologi = KompetitorTesPsikologi::where('kompetitor_id', $kompetitor->id)->orderByDesc('tanggal_tes')->get(); 

        $tab = $request->query('tab', 'profil'); $activeTab = $tab; 
        
        $views = [
            'profil'       => 'admin.kompetitor._show_profil',
            'biodata'      => 'admin.kompetitor._edit_identity',
            'alamat'       => 'admin.kompetitor._show_profil', 
            'dokumen'      => 'admin.kompetitor._edit_documents',
            'prestasi'     => 'admin.kompetitor._edit_prestasi',
            'fisikumum'    => 'admin.kompetitor._edit_fisik',
            'kecabangan'   => 'admin.kompetitor._edit_fisik',    
            'keterampilan' => 'admin.kompetitor._edit_fisik',
            'headtohead'   => 'admin.kompetitor._edit_fisik',
            'grafik'       => 'admin.kompetitor._edit_grafik', 
            'kesehatan'    => 'admin.kompetitor._edit_hasiltes', 
            'psikologi'    => 'admin.kompetitor._edit_hasiltes', 
        ];
        $tabView = $views[$tab] ?? $views['profil'];

        return view('admin.kompetitor.show', compact(
            'kompetitor', 'activeTab', 'tabView', 'tab',        
            'cabors', 'selectedCabor', 'kategoriList', 'provinces',
            'rekamKejuaraans', 'fisikPeriodes', 'kecabanganPeriodes', 'keterampilanPeriodes',
            'grafikFisik', 'grafikCabor',
            'masterKesehatan', 'riwayatKesehatan', 
            'masterPsikologi', 'riwayatPsikologi'  
        ));
    }

    public function edit(Kompetitor $kompetitor, Request $request)
    {
        $this->checkAccess($kompetitor);
        $user = Auth::user();

        $caborQuery = Cabor::with('nomors.spesialis');
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $caborQuery->where('pengurus_pbs_id', intval(substr($user->kode_pemprov, -3)));
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborQuery->where('id', intval(substr($user->kode_cabor, -3)));
        } elseif ($user->hasRole('pelatih')) {
            $pelatihCaborIds = Pelatih::with('cabors')->where('user_id', $user->id)->first()->cabors->pluck('id')->toArray() ?? [];
            $caborQuery->whereIn('id', $pelatihCaborIds);
        }
        $cabors = $caborQuery->get();

        $selectedCabor = null; 
        $kategoriList = \App\Models\AtletKategori::orderBy('nama_kategori')->get();
        $provinces = \App\Models\Wilayah::whereRaw('LENGTH(kode) = 2')->orderBy('nama')->get();
        $rekamKejuaraans = \App\Models\RekamJejakKejuaraan::orderBy('nama_kejuaraan')->get();
        
        $fisikPeriodes = DB::table('kompetitor_tes_periode_fisik_umum')->where('kompetitor_id', $kompetitor->id)->orderByDesc('tanggal_tes')->get();
        $kecabanganPeriodes = DB::table('kompetitor_tes_periode')->where('kompetitor_id', $kompetitor->id)->orderByDesc('tanggal_tes')->get();
        $keterampilanPeriodes = DB::table('kompetitor_keterampilan_periode')->where('kompetitor_id', $kompetitor->id)->orderByDesc('tanggal_tes')->get();

        $masterKesehatan = TesKesehatan::with('items')->orderBy('id', 'asc')->get();
        $riwayatKesehatan = KompetitorTesKesehatan::where('kompetitor_id', $kompetitor->id)->orderByDesc('tanggal_tes')->get();

        $masterPsikologi = TesPsikologi::with('items')->orderBy('id', 'asc')->get();
        $riwayatPsikologi = []; 

        $grafikFisik = ['labels' => [], 'line_series' => [], 'radar_labels' => [], 'radar_latest' => [], 'radar_prev' => []];
        $grafikCabor = ['labels' => [], 'line_series' => [], 'radar_labels' => [], 'radar_latest' => [], 'radar_prev' => []];

        return view('admin.kompetitor.edit', compact(
            'kompetitor', 'cabors', 'selectedCabor', 'kategoriList', 'provinces',  
            'rekamKejuaraans', 'fisikPeriodes', 'kecabanganPeriodes', 'keterampilanPeriodes',
            'grafikFisik', 'grafikCabor',
            'masterKesehatan', 'riwayatKesehatan', 
            'masterPsikologi', 'riwayatPsikologi' 
        ));
    }

    public function update(Request $request, Kompetitor $kompetitor)
    {
        $this->checkAccess($kompetitor);

        $request->validate([
            'nama_lengkap'   => 'required|string|max:150',
            'gender'         => 'nullable|in:putra,putri',
            'tanggal_lahir'  => 'nullable|date',
            'cabor_id'       => 'nullable|array',
            'no_hp'          => 'nullable|string|max:20', 
            'foto'           => 'nullable|image|max:2048',
            'provinsi_kode'  => 'nullable',
            'kabupaten_kode' => 'nullable',
            'kecamatan_kode' => 'nullable',
            'desa_kode'      => 'nullable',
            'alamat_detail'  => 'nullable|string',
            'ktp_provinsi_kode'  => 'nullable',
            'ktp_kabupaten_kode' => 'nullable',
            'ktp_kecamatan_kode' => 'nullable',
            'ktp_desa_kode'      => 'nullable',
            'ktp_alamat_detail'  => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $data = $request->except(['password','password_confirmation', 'email', 'is_ktp_sama', 'cabor_id', 'cabor_nomor_id', 'cabor_spesialis_id', 'pelatih_id']);

            if ($request->has('is_ktp_sama') && $request->is_ktp_sama == '1') {
                $data['ktp_alamat_detail'] = $request->alamat_detail;
                $data['ktp_provinsi_kode'] = $request->provinsi_kode;
                $data['ktp_kabupaten_kode'] = $request->kabupaten_kode;
                $data['ktp_kecamatan_kode'] = $request->kecamatan_kode;
                $data['ktp_desa_kode'] = $request->desa_kode;
            }

            if ($request->hasFile('foto')) {
                if ($kompetitor->foto && Storage::disk('public')->exists($kompetitor->foto)) { Storage::disk('public')->delete($kompetitor->foto); }
                $data['foto'] = $request->file('foto')->store('kompetitor-foto','public');
            }

            $kompetitor->update($data);

            $caborIds = $request->has('cabor_id') ? array_filter($request->cabor_id) : [];
            $pelatihIds = $request->has('pelatih_id') ? array_filter($request->pelatih_id) : [];
            
            $user = Auth::user();
            if ($user->hasRole('cabor') && $user->kode_cabor) {
                $caborIds[] = intval(substr($user->kode_cabor, -3));
            } 
            if ($user->hasRole('pelatih')) {
                $pelatih = Pelatih::with('cabors')->where('user_id', $user->id)->first();
                if ($pelatih) {
                    foreach($pelatih->cabors as $c) {
                        $caborIds[] = $c->id;
                    }
                }
            }

            $kompetitor->cabors()->sync(array_filter(array_unique($caborIds)));
            
            if(!empty($pelatihIds)) {
                $kompetitor->pelatihs()->sync(array_filter(array_unique($pelatihIds)));
            } else {
            }

            if($request->has('cabor_nomor_id')) { $kompetitor->nomors()->sync(array_filter($request->cabor_nomor_id)); }
            if($request->has('cabor_spesialis_id')) { $kompetitor->spesialisasis()->sync(array_filter($request->cabor_spesialis_id)); }

            DB::commit();
            return redirect()->route('admin.kompetitor.index')->with('success', 'Data Kompetitor berhasil diperbarui.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui kompetitor: ' . $e->getMessage());
        }
    }

    public function destroy(Kompetitor $kompetitor)
    {
        $this->checkAccess($kompetitor);

        DB::beginTransaction();
        try {
            if ($kompetitor->foto && Storage::disk('public')->exists($kompetitor->foto)) {
                Storage::disk('public')->delete($kompetitor->foto);
            }
            $kompetitor->delete();
            DB::commit();
            return redirect()->route('admin.kompetitor.index')->with('success', "Data berhasil dihapus!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    public function template()
    {
        if(class_exists('\App\Exports\KompetitorExport')) {
            $emptyData = collect([]);
            return Excel::download(new KompetitorExport($emptyData), 'Template_Import_Kompetitor.xlsx');
        }
        return back()->with('error', 'Class Export Kompetitor belum dibuat.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        if(class_exists('\App\Imports\KompetitorImport')) {
            try {
                Excel::import(new KompetitorImport, $request->file('file_excel'));
                return back()->with('success', 'Data Kompetitor berhasil diimport secara massal.');
            } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
                $failures = $e->failures();
                $errorRow = $failures[0]->row() ?? 'tidak diketahui';
                return back()->with('error', 'Format data tidak sesuai. Periksa data pada baris ke-' . $errorRow);
            } catch (\Exception $e) {
                return back()->with('error', 'Gagal memproses import. (Error: ' . $e->getMessage() . ')');
            }
        }
        return back()->with('error', 'Class Import Kompetitor belum dibuat.');
    }
}