<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\Pelatih;
use App\Models\TenagaPendukung;
use App\Models\MasterPeranPendukung; 
use App\Models\Wasit;
use App\Models\PengurusPb;
use App\Models\Event;
use App\Models\AtletKategori;
use App\Models\Wilayah;
use App\Models\MasterLisensi;
use App\Models\MasterLisensiWasit;
use App\Exports\PengurusExport;
use App\Imports\PengurusImport;
use App\Exports\CaborExport;
use App\Imports\CaborImport;
use App\Exports\AtletExport;
use App\Exports\PrestasiExport;
use App\Exports\FisikExport;
use App\Exports\FisikCaborExport; 
use App\Exports\KeterampilanExport; 
use App\Exports\KesehatanExport;
use App\Exports\PsikologiExport;
use App\Exports\TpExport; 
use App\Imports\TpImport;
use App\Exports\PelatihExport;
use App\Imports\PelatihImport;
use App\Exports\WasitExport;
use App\Imports\WasitImport;
use App\Exports\EventExport;
use App\Imports\EventImport;

use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function pengurus(Request $request)
    {
        $user = Auth::user();
        
        $queryPengurus = \App\Models\PengurusPb::query();
        $queryAkun     = \App\Models\User::where('user_id', 'like', '63001%');

        if ($user->hasRole('pemprov')) {
            $idPengurus = intval(substr($user->user_id, -3));
            $queryPengurus->where('id', $idPengurus);
            $queryAkun->where('user_id', $user->user_id);
        }

        $queryPengurus->when($request->search, function ($q) use ($request) {
            $q->where('nama_ketua', 'LIKE', "%{$request->search}%")
              ->orWhere('singkatan', 'LIKE', "%{$request->search}%")
              ->orWhere('nama_lengkap', 'LIKE', "%{$request->search}%");
        });

        if ($request->export == 'excel') {
            $pengurusExport = $queryPengurus->get(); 
            $filename = 'Laporan_Pengurus_PB_' . date('d_M_Y_Hi') . '.xlsx';
            return Excel::download(new PengurusExport($pengurusExport), $filename);
        }

        if ($request->export == 'pdf') {
            ini_set('memory_limit', '1024M');
            ini_set('max_execution_time', '300');

            $pengurusPdf = $queryPengurus->get(); 
            $filename = 'Laporan_Pengurus_PB_' . date('d_M_Y_Hi') . '.pdf';
            
            $pdf = app('dompdf.wrapper');
            $pdf->loadView('admin.laporan.pengurus.pdf', compact('pengurusPdf'))
                ->setPaper('legal', 'landscape');
                      
            return $pdf->download($filename);
        }

        $totalPengurus = (clone $queryPengurus)->count();
        $totalAkun  = (clone $queryAkun)->count();
        $totalExpired = (clone $queryPengurus)->where('masa_bakti_selesai', '<', date('Y'))->count();
        $totalAman = $totalPengurus - $totalExpired;

        $pengurus = $queryPengurus->latest()->paginate(20)->withQueryString();

        return view('admin.laporan.pengurus.pengurus', compact(
            'pengurus', 'totalPengurus', 'totalAkun', 'totalExpired', 'totalAman'
        ));
    }

    public function templatePengurus()
    {
        $emptyData = collect([]);
        return Excel::download(new PengurusExport($emptyData), 'Template_Import_Pengurus_PB.xlsx');
    }

    public function importPengurus(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(new PengurusImport, $request->file('file_excel'));
            return back()->with('success', 'Data Pengurus PB berhasil diimport/diperbarui secara massal.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorRow = $failures[0]->row() ?? 'tidak diketahui';
            return back()->with('error', 'Format data tidak sesuai. Periksa baris ke-' . $errorRow . ' pada file Excel Anda.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses import. (Error: ' . $e->getMessage() . ')');
        }
    }

    public function cabor(Request $request)
    {
        $query = Cabor::with(['nomors.spesialis', 'pengurusPb', 'verification.verifier']);

        $query->when($request->search, function ($q) use ($request) {
            $q->where('nama_cabor', 'LIKE', "%{$request->search}%");
        });

        $totalCabor = (clone $query)->count();
        
        $totalNomor = \App\Models\CaborNomor::whereIn('cabor_id', (clone $query)->pluck('id'))->count();
        
        $totalSpesialis = \App\Models\CaborSpesialis::whereHas('nomor', function($q) use ($query) {
            $q->whereIn('cabor_id', (clone $query)->pluck('id'));
        })->count();

        if ($request->export == 'excel') {
            $caborExport = $query->get(); 
            $filename = 'Laporan_Cabor_' . date('d_M_Y_Hi') . '.xlsx';
            return Excel::download(new CaborExport($caborExport), $filename);
        }

        if ($request->export == 'pdf') {
            ini_set('memory_limit', '1024M');
            ini_set('max_execution_time', '300');

            $caborPdf = $query->get(); 
            $filename = 'Laporan_Cabor_' . date('d_M_Y_Hi') . '.pdf';
            
            $pdf = app('dompdf.wrapper');
            $pdf->loadView('admin.laporan.cabor.pdf', compact('caborPdf'))
                ->setPaper('legal', 'portrait');
                      
            return $pdf->download($filename);
        }

        $cabors = $query->orderBy('nama_cabor', 'asc')->paginate(20)->withQueryString();

        return view('admin.laporan.cabor.cabor', compact('cabors', 'totalCabor', 'totalNomor', 'totalSpesialis'));
    }

    public function templateCabor()
    {
        $emptyData = collect([]);
        return Excel::download(new CaborExport($emptyData), 'Template_Import_Cabor.xlsx');
    }

    public function importCabor(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(new CaborImport, $request->file('file_excel'));
            return back()->with('success', 'Data Cabor berhasil diimport/diperbarui secara massal.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorRow = $failures[0]->row() ?? 'tidak diketahui';
            return back()->with('error', 'Format data tidak sesuai. Periksa baris ke-' . $errorRow . ' pada file Excel Anda.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses import. (Error: ' . $e->getMessage() . ')');
        }
    }

    public function atlet(Request $request)
    {
        $user = Auth::user();
        $isPemprov = $user->hasRole('pemprov');
        $pemprovId = null;

        $query = Atlet::with([
            'cabors', 'nomors', 'spesialisasis', 'kategori', 'kabupaten', 'kecamatan', 'desa', 
            'ktpKabupaten', 'user', 'verification.verifier'
        ]);

        if ($isPemprov && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $query->whereHas('cabors', function($q) use ($pemprovId) {
                $q->where('pengurus_pbs_id', $pemprovId);
            });
        }
        
        $query->when($request->cabor_id, function ($q) use ($request) {
            $q->whereHas('cabors', function($q2) use ($request) {
                $q2->where('cabor_id', $request->cabor_id);
            });
        });

        $query->when($request->gender, function ($q) use ($request) {
            $q->where('gender', $request->gender);
        });

        $query->when($request->status, function ($q) use ($request) {
            $q->where('status_verifikasi', $request->status);
        });

        $query->when($request->provinsi_kode, function ($q) use ($request) {
            $q->where('provinsi_kode', $request->provinsi_kode);
        })
        ->when($request->kabupaten_kode, function ($q) use ($request) {
            $q->where('kabupaten_kode', $request->kabupaten_kode);
        })
        ->when($request->kecamatan_kode, function ($q) use ($request) {
            $q->where('kecamatan_kode', $request->kecamatan_kode);
        })
        ->when($request->desa_kode, function ($q) use ($request) {
            $q->where('desa_kode', $request->desa_kode);
        });

        $query->when($request->search, function ($q) use ($request) {
            $q->where(function($q2) use ($request) {
                $q2->where('nama_lengkap', 'LIKE', "%{$request->search}%")
                   ->orWhere('nik', 'LIKE', "%{$request->search}%")
                   ->orWhere('kode_atlet', 'LIKE', "%{$request->search}%");
            });
        });
        
        if ($request->export == 'excel') {
            $atletsExport = $query->get(); 
            $filename = 'Laporan_Profil_Atlet_' . date('d_M_Y_Hi') . '.xlsx';
            return Excel::download(new AtletExport($atletsExport), $filename);
        }

        if ($request->export == 'pdf') {
            ini_set('memory_limit', '1024M');
            ini_set('max_execution_time', '300');

            $atletsPdf = $query->get(); 
            $filename = 'Laporan_Profil_Atlet_' . date('d_M_Y_Hi') . '.pdf';
            
            $pdf = app('dompdf.wrapper');
            $pdf->loadView('admin.laporan.atlet.pdf', compact('atletsPdf'))
                ->setPaper('legal', 'landscape');
                      
            return $pdf->download($filename);
        }

        if ($request->export_prestasi == 'excel') {
            $atletsExport = $query->get(); 
            $filename = 'Laporan_Prestasi_Atlet_' . date('d_M_Y_Hi') . '.xlsx';
            return Excel::download(new PrestasiExport($atletsExport), $filename);
        }

        if ($request->export_prestasi == 'pdf') {
            ini_set('memory_limit', '1024M');
            ini_set('max_execution_time', '300');

            $atletIds = $query->pluck('atlets.id');
            
            $prestasis = DB::table('atlet_prestasis')
                ->join('atlets', 'atlet_prestasis.atlet_id', '=', 'atlets.id')
                ->leftJoin('rekam_jejak_kejuaraan', 'atlet_prestasis.rekam_jejak_kejuaraan_id', '=', 'rekam_jejak_kejuaraan.id')
                ->leftJoin('rekam_jejak_jenis', 'atlet_prestasis.rekam_jejak_kejuaraan_jenis_id', '=', 'rekam_jejak_jenis.id')
                ->leftJoin('cabors', 'atlet_prestasis.cabor_id', '=', 'cabors.id')
                ->leftJoin('cabor_nomors', 'atlet_prestasis.cabor_nomor_id', '=', 'cabor_nomors.id')
                ->leftJoin('cabor_spesialis', 'atlet_prestasis.cabor_spesialis_id', '=', 'cabor_spesialis.id')
                ->whereIn('atlet_prestasis.atlet_id', $atletIds)
                ->select(
                    'atlets.nama_lengkap', 'atlets.kode_atlet', 
                    'atlet_prestasis.*', 
                    'rekam_jejak_kejuaraan.nama_kejuaraan', 
                    'rekam_jejak_jenis.nama_jenis', 
                    'cabors.nama_cabor', 
                    'cabor_nomors.no_cabor', 
                    'cabor_spesialis.spesialis as nama_spesialis'
                )
                ->orderBy('atlets.nama_lengkap', 'asc')
                ->orderBy('atlet_prestasis.tahun', 'desc')
                ->get();

            $filename = 'Laporan_Prestasi_Atlet_' . date('d_M_Y_Hi') . '.pdf';
            
            $pdf = app('dompdf.wrapper');
            $pdf->loadView('admin.laporan.atlet.pdf_prestasi', compact('prestasis'))
                ->setPaper('legal', 'landscape');
                
            return $pdf->download($filename);
        }

        if ($request->export_fisik == 'excel') {
            $atletsExport = $query->get(); 
            $tahun = $request->query('tahun_fisik'); 
            $filename = 'Laporan_Tes_Fisik_Umum_' . date('d_M_Y_Hi') . '.xlsx';

            return Excel::download(new FisikExport($atletsExport, $tahun), $filename);
        }

        if ($request->export_fisik == 'pdf') {
            ini_set('memory_limit', '1024M');
            ini_set('max_execution_time', '300');

            $atletsExport = $query->get(); 
            $tahun = $request->query('tahun_fisik'); 
            $filename = 'Laporan_Tes_Fisik_Umum_' . date('d_M_Y_Hi') . '.pdf';

            $pdf = app('dompdf.wrapper');
            $pdf->loadView('admin.laporan.atlet.pdf_fisik', compact('atletsExport', 'tahun'))
                ->setPaper('legal', 'landscape');

            return $pdf->download($filename);
        }

        if ($request->export_fisik_cabor == 'excel') {
            $atletsExport = $query->get(); 
            $tahun = $request->query('tahun_fisik_cabor'); 
            $filename = 'Laporan_Tes_Fisik_Cabor_' . date('d_M_Y_Hi') . '.xlsx';

            return Excel::download(new FisikCaborExport($atletsExport, $tahun), $filename);
        }

        if ($request->export_fisik_cabor == 'pdf') {
            ini_set('memory_limit', '1024M');
            ini_set('max_execution_time', '300');

            $atletsExport = $query->get(); 
            $tahun = $request->query('tahun_fisik_cabor'); 
            $filename = 'Laporan_Tes_Fisik_Cabor_' . date('d_M_Y_Hi') . '.pdf';

            $pdf = app('dompdf.wrapper');
            request()->merge(['tahun_fisik_cabor' => $tahun]); 

            $pdf->loadView('admin.laporan.atlet.pdf_fisik_cabor', compact('atletsExport', 'tahun'))
                ->setPaper('legal', 'landscape');

            return $pdf->download($filename);
        }

        if ($request->export_keterampilan == 'excel') {
            $atletsExport = $query->get(); 
            $tahun = $request->query('tahun_keterampilan'); 
            $filename = 'Laporan_Tes_Keterampilan_' . date('d_M_Y_Hi') . '.xlsx';

            return Excel::download(new KeterampilanExport($atletsExport, $tahun), $filename);
        }

        if ($request->export_keterampilan == 'pdf') {
            ini_set('memory_limit', '1024M');
            ini_set('max_execution_time', '300');

            $atletsExport = $query->get(); 
            $tahun = $request->query('tahun_keterampilan'); 
            $filename = 'Laporan_Tes_Keterampilan_' . date('d_M_Y_Hi') . '.pdf';

            $pdf = app('dompdf.wrapper');
            request()->merge(['tahun_keterampilan' => $tahun]); 

            $pdf->loadView('admin.laporan.atlet.pdf_keterampilan', compact('atletsExport', 'tahun'))
                ->setPaper('legal', 'landscape');

            return $pdf->download($filename);
        }

        if ($request->export_kesehatan == 'excel') {
            $atletsExport = $query->with('cabors', 'spesialisasis')->get(); 
            $tahun = $request->query('tahun_kesehatan'); 
            $filename = 'Laporan_Kesehatan_Atlet_' . date('d_M_Y_Hi') . '.xlsx';

            return Excel::download(new KesehatanExport($atletsExport, $tahun), $filename);
        }

        if ($request->export_kesehatan == 'pdf') {
            ini_set('memory_limit', '1024M');
            ini_set('max_execution_time', '300');

            $atletsExport = $query->with('cabors', 'spesialisasis')->get(); 
            
            $tahun = $request->query('tahun_kesehatan'); 
            $filename = 'Laporan_Kesehatan_Atlet_' . date('d_M_Y_Hi') . '.pdf';

            $pdf = app('dompdf.wrapper');
            request()->merge(['tahun_kesehatan' => $tahun]); 

            $pdf->loadView('admin.laporan.atlet.pdf_kesehatan', compact('atletsExport', 'tahun'))
                ->setPaper('legal', 'landscape');

            return $pdf->download($filename);
        }

        if ($request->export_psikologi == 'excel') {
            $atletsExport = $query->with('cabors', 'spesialisasis')->get(); 
            $tahun = $request->query('tahun_psikologi'); 
            $filename = 'Laporan_Psikologi_Atlet_' . date('d_M_Y_Hi') . '.xlsx';

            return Excel::download(new PsikologiExport($atletsExport, $tahun), $filename);
        }

        if ($request->export_psikologi == 'pdf') {
            ini_set('memory_limit', '1024M');
            ini_set('max_execution_time', '300');

            $atletsExport = $query->with('cabors', 'spesialisasis')->get(); 
            $tahun = $request->query('tahun_psikologi'); 
            $filename = 'Laporan_Psikologi_Atlet_' . date('d_M_Y_Hi') . '.pdf';

            $pdf = app('dompdf.wrapper');
            request()->merge(['tahun_psikologi' => $tahun]); 

            $pdf->loadView('admin.laporan.atlet.pdf_psikologi', compact('atletsExport', 'tahun'))
                ->setPaper('legal', 'landscape');

            return $pdf->download($filename);
        }
        
        $atlets = $query->latest()->paginate(20)->withQueryString();

        $caborQuery = Cabor::query();
        if ($isPemprov && $pemprovId) {
            $caborQuery->where('pengurus_pbs_id', $pemprovId);
        }
        $cabors = $caborQuery->orderBy('nama_cabor', 'asc')->get();
        
        $kategoriList = AtletKategori::orderBy('nama_kategori')->get();
        $provinces = Wilayah::whereRaw('LENGTH(kode) = 2')->orderBy('nama')->get();

        $baseStat = Atlet::query();
        if ($isPemprov && $pemprovId) {
            $baseStat->whereHas('cabors', function($q) use ($pemprovId) {
                $q->where('pengurus_pbs_id', $pemprovId);
            });
        }

        $totalAtlet = (clone $baseStat)->count();
        $totalPutra = (clone $baseStat)->where('gender', 'putra')->count();
        $totalPutri = (clone $baseStat)->where('gender', 'putri')->count();

        $tab = $request->query('tab', 'profil');

        return view('admin.laporan.atlet.atlet', compact(
            'atlets', 'cabors', 'kategoriList', 'totalAtlet', 'totalPutra', 'totalPutri', 'provinces', 'tab'
        ));
    }

    public function pelatih(Request $request)
    {
        $query = Pelatih::with([
            'cabors.pengurusPb', 
            'nomors', 
            'spesialisasis.nomor.cabor.pengurusPb', 
            'kabupaten', 
            'provinsi', 
            'user', 
            'verification.verifier'
        ]);

        $query->when($request->search, function ($q) use ($request) {
            $q->where(function($subQ) use ($request) {
                $subQ->where('nama_lengkap', 'LIKE', "%{$request->search}%")
                     ->orWhere('kode_pelatih', 'LIKE', "%{$request->search}%")
                     ->orWhere('nik', 'LIKE', "%{$request->search}%");
            });
        });

        $query->when($request->cabor_id, function ($q) use ($request) {
            $q->whereHas('cabors', function($subQuery) use ($request) {
                $subQuery->where('cabors.id', $request->cabor_id);
            });
        });

        $query->when($request->gender, function ($q) use ($request) {
            $q->where('gender', $request->gender);
        })
        ->when($request->provinsi_kode, function ($q) use ($request) {
            $q->where('provinsi_kode', $request->provinsi_kode);
        })
        ->when($request->kabupaten_kode, function ($q) use ($request) {
            $q->where('kabupaten_kode', $request->kabupaten_kode);
        })
        ->when($request->kecamatan_kode, function ($q) use ($request) {
            $q->where('kecamatan_kode', $request->kecamatan_kode);
        })
        ->when($request->desa_kode, function ($q) use ($request) {
            $q->where('desa_kode', $request->desa_kode);
        });

        if ($request->export == 'excel') {
            $pelatihExport = $query->get(); 
            $filename = 'Laporan_Pelatih_' . date('d_M_Y_Hi') . '.xlsx';
            return Excel::download(new PelatihExport($pelatihExport), $filename);
        }

        if ($request->export == 'pdf') {
            ini_set('memory_limit', '1024M');
            ini_set('max_execution_time', '300');

            $pelatihsPdf = $query->get(); 
            $filename = 'Laporan_Pelatih_' . date('d_M_Y_Hi') . '.pdf';
            
            $pdf = app('dompdf.wrapper');
            $pdf->loadView('admin.laporan.pelatih.pdf', compact('pelatihsPdf'))
                ->setPaper('legal', 'landscape');
                      
            return $pdf->download($filename);
        }

        $pelatihs = $query->latest()->paginate(20)->withQueryString();

        $cabors = Cabor::orderBy('nama_cabor')->get();

        $provinces = Wilayah::whereRaw('LENGTH(kode) = 2')->orderBy('nama')->get();

        $totalPelatih = (clone $query)->count();
        $totalPutra = (clone $query)->where('gender', 'putra')->count();
        $totalPutri = (clone $query)->where('gender', 'putri')->count();
        $masterLisensis = MasterLisensi::all();

        return view('admin.laporan.pelatih.pelatih', compact(
            'pelatihs', 'cabors', 'provinces', 'totalPelatih', 'totalPutra', 'totalPutri', 'masterLisensis'
        ));
    }

    public function templatePelatih()
    {
        $emptyData = collect([]);
        return Excel::download(new PelatihExport($emptyData), 'Template_Import_Pelatih.xlsx');
    }

    public function importPelatih(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(new PelatihImport, $request->file('file_excel'));
            return back()->with('success', 'Data Pelatih berhasil diimport/diperbarui secara massal.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorRow = $failures[0]->row() ?? 'tidak diketahui';
            return back()->with('error', 'Format data tidak sesuai. Periksa baris ke-' . $errorRow . ' pada file Excel Anda.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses import. (Error: ' . $e->getMessage() . ')');
        }
    }

    public function tp(Request $request)
    {
        $query = TenagaPendukung::with(['cabors.pengurusPb', 'nomors', 'spesialisasis', 'kabupaten', 'provinsi', 'ktpKabupaten', 'user']);

        $query->when($request->peran, function ($q) use ($request) {
            $q->where('peran', $request->peran);
        });

        $query->when($request->search, function ($q) use ($request) {
            $q->where(function($subQ) use ($request) {
                $subQ->where('nama_lengkap', 'LIKE', "%{$request->search}%")
                     ->orWhere('nik', 'LIKE', "%{$request->search}%")
                     ->orWhere('kode_pendukung', 'LIKE', "%{$request->search}%");
            });
        });

        $query->when($request->gender, function ($q) use ($request) {
            $q->where('gender', $request->gender);
        })
        ->when($request->provinsi_kode, function ($q) use ($request) {
            $q->where('provinsi_kode', $request->provinsi_kode);
        })
        ->when($request->kabupaten_kode, function ($q) use ($request) {
            $q->where('kabupaten_kode', $request->kabupaten_kode);
        })
        ->when($request->kecamatan_kode, function ($q) use ($request) {
            $q->where('kecamatan_kode', $request->kecamatan_kode);
        })
        ->when($request->desa_kode, function ($q) use ($request) {
            $q->where('desa_kode', $request->desa_kode);
        });

        $query->when($request->pengurus_pbs_id, function ($q) use ($request) {
            $q->whereHas('cabors', function($q2) use ($request) {
                $q2->where('pengurus_pbs_id', $request->pengurus_pbs_id);
            });
        });

        $query->when($request->cabor_id, function ($q) use ($request) {
            $q->whereHas('cabors', function($q2) use ($request) {
                $q2->where('cabors.id', $request->cabor_id);
            });
        });

        $query->when($request->nomor_id, function ($q) use ($request) {
            $q->whereHas('nomors', function($q2) use ($request) {
                $q2->where('cabor_nomors.id', $request->nomor_id);
            });
        });

        $query->when($request->spesialis_id, function ($q) use ($request) {
            $q->whereHas('spesialisasis', function($q2) use ($request) {
                $q2->where('cabor_spesialis.id', $request->spesialis_id);
            });
        });

        if ($request->export == 'excel') {
            $tpExport = $query->get(); 
            $filename = 'Laporan_Tenaga_Pendukung_' . date('d_M_Y_Hi') . '.xlsx';
            return Excel::download(new TpExport($tpExport), $filename);
        }

        if ($request->export == 'pdf') {
            ini_set('memory_limit', '1024M');
            ini_set('max_execution_time', '300');

            $tpPdf = $query->get(); 
            $filename = 'Laporan_Tenaga_Pendukung_' . date('d_M_Y_Hi') . '.pdf';
            
            $pdf = app('dompdf.wrapper');
            $pdf->loadView('admin.laporan.tp.pdf', compact('tpPdf'))
                ->setPaper('legal', 'landscape');
                      
            return $pdf->download($filename);
        }

        $totalTP = (clone $query)->count();
        $totalPutra = (clone $query)->where('gender', 'putra')->count();
        $totalPutri = (clone $query)->where('gender', 'putri')->count();
        $totalPeranUnik = (clone $query)->distinct('peran')->count('peran');
        $tenagaPendukungs = $query->latest()->paginate(20)->withQueryString();
        $masterPerans = MasterPeranPendukung::orderBy('nama_peran', 'asc')->get();
        $provinces = Wilayah::whereRaw('LENGTH(kode) = 2')->orderBy('nama')->get();
        
        $pengurusPbs = PengurusPb::orderBy('nama_singkat', 'asc')->get();
        $caborsFilter = [];
        $nomorsFilter = [];
        $spesialisFilter = [];

        if ($request->pengurus_pbs_id) {
            $caborsFilter = Cabor::where('pengurus_pbs_id', $request->pengurus_pbs_id)->orderBy('nama_cabor', 'asc')->get();
        }
        if ($request->cabor_id) {
            $nomorsFilter = \App\Models\CaborNomor::where('cabor_id', $request->cabor_id)->orderBy('no_cabor', 'asc')->get();
        }
        if ($request->nomor_id) {
            $spesialisFilter = \App\Models\CaborSpesialis::where('cabor_nomor_id', $request->nomor_id)->orderBy('spesialis', 'asc')->get();
        }

        return view('admin.laporan.tp.tp', compact(
            'tenagaPendukungs', 'totalTP', 'totalPutra', 'totalPutri', 'totalPeranUnik', 
            'masterPerans', 'provinces', 'pengurusPbs', 'caborsFilter', 'nomorsFilter', 'spesialisFilter'
        ));
    }

    public function templateTp()
    {
        $emptyData = collect([]);
        return Excel::download(new \App\Exports\TpExport($emptyData), 'Template_Import_Tenaga_Pendukung.xlsx');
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
            return back()->with('error', 'Gagal memproses import. Pastikan format tabel sama persis dengan template! (Pesan Error: ' . $e->getMessage() . ')');
        }
    }

    public function wasit(Request $request)
    {
        $user = Auth::user();
        
        $query = Wasit::with([
            'cabors.pengurusPb', 
            'nomors', 
            'spesialisasis.nomor.cabor.pengurusPb', 
            'kabupaten', 
            'provinsi', 
            'user', 
            'verification.verifier'
        ]);

        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $query->whereHas('cabors', function($q) use ($pemprovId) {
                $q->where('pengurus_pbs_id', $pemprovId);
            });
        }

        $query->when($request->search, function ($q) use ($request) {
            $q->where(function($subQ) use ($request) {
                $subQ->where('nama_lengkap', 'LIKE', "%{$request->search}%")
                     ->orWhere('kode_wasit', 'LIKE', "%{$request->search}%")
                     ->orWhere('nik', 'LIKE', "%{$request->search}%");
            });
        });

        $query->when($request->cabor_id, function ($q) use ($request) {
            $q->whereHas('cabors', function($subQuery) use ($request) {
                $subQuery->where('cabors.id', $request->cabor_id);
            });
        });

        $query->when($request->gender, function ($q) use ($request) {
            $q->where('gender', $request->gender);
        })
        ->when($request->provinsi_kode, function ($q) use ($request) {
            $q->where('provinsi_kode', $request->provinsi_kode);
        })
        ->when($request->kabupaten_kode, function ($q) use ($request) {
            $q->where('kabupaten_kode', $request->kabupaten_kode);
        })
        ->when($request->kecamatan_kode, function ($q) use ($request) {
            $q->where('kecamatan_kode', $request->kecamatan_kode);
        })
        ->when($request->desa_kode, function ($q) use ($request) {
            $q->where('desa_kode', $request->desa_kode);
        });

        if ($request->export == 'excel') {
            $wasitExport = $query->get(); 
            $filename = 'Laporan_Wasit_' . date('d_M_Y_Hi') . '.xlsx';
            return Excel::download(new WasitExport($wasitExport), $filename);
        }

        if ($request->export == 'pdf') {
            ini_set('memory_limit', '1024M');
            ini_set('max_execution_time', '300');

            $wasitsPdf = $query->get(); 
            $filename = 'Laporan_Wasit_' . date('d_M_Y_Hi') . '.pdf';
            
            $pdf = app('dompdf.wrapper');
            $pdf->loadView('admin.laporan.wasit.pdf', compact('wasitsPdf'))
                ->setPaper('legal', 'landscape');
                      
            return $pdf->download($filename);
        }

        $wasits = $query->latest()->paginate(20)->withQueryString();

        $caborQuery = Cabor::orderBy('nama_cabor');
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $caborQuery->where('pengurus_pbs_id', $pemprovId);
        }
        $cabors = $caborQuery->get();

        $provinces = Wilayah::whereRaw('LENGTH(kode) = 2')->orderBy('nama')->get();

        $totalWasit = (clone $query)->count();
        $totalPutra = (clone $query)->where('gender', 'putra')->count();
        $totalPutri = (clone $query)->where('gender', 'putri')->count();
        
        $masterLisensis = MasterLisensiWasit::orderByRaw("FIELD(tingkat_skala, 'Internasional', 'Nasional', 'Daerah')")
                                       ->orderBy('jenjang_level', 'asc')
                                       ->get();

        return view('admin.laporan.wasit.wasit', compact(
            'wasits', 'cabors', 'provinces', 'totalWasit', 'totalPutra', 'totalPutri', 'masterLisensis'
        ));
    }
    
    public function templateWasit()
    {
        $emptyData = collect([]);
        return Excel::download(new WasitExport($emptyData), 'Template_Import_Wasit.xlsx');
    }

    public function importWasit(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(new WasitImport, $request->file('file_excel'));
            return back()->with('success', 'Data Wasit & Juri berhasil diimport/diperbarui secara massal.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorRow = $failures[0]->row() ?? 'tidak diketahui';
            return back()->with('error', 'Format data tidak sesuai. Periksa baris ke-' . $errorRow . ' pada file Excel Anda.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses import. (Error: ' . $e->getMessage() . ')');
        }
    }

    public function event(Request $request)
    {
        $now = \Carbon\Carbon::now()->format('Y-m-d');
        
        $query = Event::with([
            'jenis', 
            'verification.verifier',
            'eventCabors.cabor',
            'eventCabors.nomors.nomor',
            'eventCabors.nomors.spesialis.spesialis'
        ]);

        $query->when($request->status, function ($q) use ($request) {
            $q->where('status', $request->status);
        });

        $query->when($request->search, function ($q) use ($request) {
            $q->where('nama_event', 'LIKE', "%{$request->search}%");
        });

        if ($request->export) {
            $eventsForExport = $query->get();
            
            $medalsData = collect();
            if (\Illuminate\Support\Facades\Schema::hasTable('event_cabor_nomor_spesialis_atlet')) {
                $medalsData = DB::table('event_cabor_nomor_spesialis_atlet')
                    ->join('atlets', 'event_cabor_nomor_spesialis_atlet.atlet_id', '=', 'atlets.id')
                    ->leftJoin('wilayah', 'atlets.kabupaten_kode', '=', 'wilayah.kode')
                    ->whereIn('event_cabor_nomor_spesialis_atlet.event_id', $eventsForExport->pluck('id'))
                    ->select(
                        'event_cabor_nomor_spesialis_atlet.*', 
                        'atlets.nama_lengkap', 
                        'atlets.gender', 
                        'atlets.foto', 
                        'wilayah.nama as nama_kabupaten'
                    )->get();
            }

            if ($request->export == 'excel') {
                $filename = 'Laporan_Event_' . date('d_M_Y_Hi') . '.xlsx';
                return Excel::download(new EventExport($eventsForExport, $medalsData), $filename);
            }

            if ($request->export == 'pdf') {
                ini_set('memory_limit', '1024M');
                ini_set('max_execution_time', '300');
                $filename = 'Laporan_Event_' . date('d_M_Y_Hi') . '.pdf';
                
                $pdf = app('dompdf.wrapper');
                $pdf->loadView('admin.laporan.event.pdf', [
                    'eventsPdf' => $eventsForExport,
                    'medalsData' => $medalsData
                ])->setPaper('legal', 'landscape');
                          
                return $pdf->download($filename);
            }
        }

        $events = $query->latest()->paginate(20)->withQueryString();
        
        $medalsData = collect();
        if (\Illuminate\Support\Facades\Schema::hasTable('event_cabor_nomor_spesialis_atlet')) {
            $medalsData = DB::table('event_cabor_nomor_spesialis_atlet')
                ->join('atlets', 'event_cabor_nomor_spesialis_atlet.atlet_id', '=', 'atlets.id')
                ->leftJoin('wilayah', 'atlets.kabupaten_kode', '=', 'wilayah.kode')
                ->whereIn('event_cabor_nomor_spesialis_atlet.event_id', $events->pluck('id'))
                ->select(
                    'event_cabor_nomor_spesialis_atlet.*', 
                    'atlets.nama_lengkap', 
                    'atlets.gender', 
                    'atlets.foto', 
                    'wilayah.nama as nama_kabupaten'
                )->get();
        }

        $totalEvent = (clone $query)->count();
        $totalSelesai = (clone $query)->whereDate('tanggal_selesai', '<', $now)->count();
        $totalAkanDatang = (clone $query)->whereDate('tanggal_mulai', '>', $now)->count();
        $totalBerlangsung = $totalEvent - $totalSelesai - $totalAkanDatang;

        return view('admin.laporan.event.event', compact(
            'events', 'totalEvent', 'totalSelesai', 'totalBerlangsung', 'totalAkanDatang', 'medalsData'
        ));
    }

    public function templateEvent()
    {
        $emptyData = collect([]);
        $emptyMedalsData = collect([]); 
        
        return Excel::download(new EventExport($emptyData, $emptyMedalsData), 'Template_Import_Event.xlsx');
    }

    public function importEvent(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(new EventImport, $request->file('file_excel'));
            return back()->with('success', 'Data Event berhasil diimport/diperbarui secara massal.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorRow = $failures[0]->row() ?? 'tidak diketahui';
            return back()->with('error', 'Format data tidak sesuai. Periksa baris ke-' . $errorRow . ' pada file Excel Anda.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses import. (Error: ' . $e->getMessage() . ')');
        }
    }
}