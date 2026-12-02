<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cabor;
use App\Models\Atlet;
use App\Models\Pelatih;
use App\Models\TenagaPendukung;
use App\Models\PengurusPb;
use App\Models\User;
use App\Models\Event;
use App\Models\Wasit;
use Illuminate\Support\Facades\DB; 

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $data = [
            'totalSDM' => 0, 'totalCabor' => 0, 'totalEvent' => 0, 'totalMedali' => 0,
            
            'totalAtlet' => 0, 'atletAktif' => 0, 'atletPasif' => 0,
            'totalPelatih' => 0, 'totalWasit' => 0, 'totalTp' => 0,
            'sdmPutra' => 0, 'sdmPutri' => 0,
            'licInter' => 0, 'licNas' => 0, 'licDaerah' => 0, 'licNone' => 0,
            
            'totalPengurus' => 0, 'skAktif' => 0, 'skExpired' => 0,
            'totalCaborAktif' => 0, 'labelTopCabor' => [], 'dataTopCabor' => [],
            
            'eventSelesai' => 0, 'eventLive' => 0, 'eventUpcoming' => 0,
            'chartLabels' => [], 'chartEmas' => [], 'chartPerak' => [], 'chartPerunggu' => [],
            
            'rasioPelatihAtlet' => 0,
            'topWilayah' => [],
            'topCaborMedali' => []
        ];

        $caborQuery    = Cabor::query();
        $atletQuery    = Atlet::query();
        $pelatihQuery  = Pelatih::query();
        $wasitQuery    = Wasit::query();
        $tpQuery       = TenagaPendukung::query();
        $pengurusQuery = PengurusPb::query();
        
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $idAsli = intval(substr($user->kode_pemprov, -3));
            $pengurusQuery->where('id', $idAsli);
            $caborQuery->where('pengurus_pbs_id', $idAsli);
            
            $atletQuery->whereHas('cabors', function($q) use ($idAsli) { $q->where('pengurus_pbs_id', $idAsli); });
            $pelatihQuery->whereHas('cabors', function($q) use ($idAsli) { $q->where('pengurus_pbs_id', $idAsli); });
            $wasitQuery->whereHas('cabors', function($q) use ($idAsli) { $q->where('pengurus_pbs_id', $idAsli); });
            $tpQuery->whereHas('cabors', function($q) use ($idAsli) { $q->where('pengurus_pbs_id', $idAsli); });
        }
        elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $idCabor = $user->kode_cabor;
            $caborQuery->where('id', $idCabor);
            $atletQuery->whereHas('cabors', function($q) use ($idCabor) { $q->where('cabors.id', $idCabor); });
            $pelatihQuery->whereHas('cabors', function($q) use ($idCabor) { $q->where('cabors.id', $idCabor); });
            $wasitQuery->whereHas('cabors', function($q) use ($idCabor) { $q->where('cabors.id', $idCabor); });
            $tpQuery->whereHas('cabors', function($q) use ($idCabor) { $q->where('cabors.id', $idCabor); });
        }

        $data['totalAtlet']   = $atletQuery->count();
        $data['atletAktif']   = $data['totalAtlet']; 
        $data['atletPasif']   = 0;
        
        $data['totalPelatih'] = $pelatihQuery->count();
        $data['totalWasit']   = $wasitQuery->count();
        $data['totalTp']      = $tpQuery->count();
        
        $data['totalSDM'] = $data['totalAtlet'] + $data['totalPelatih'] + $data['totalWasit'] + $data['totalTp'];

        $data['sdmPutra'] = (clone $atletQuery)->where('gender', 'putra')->count() + (clone $pelatihQuery)->where('gender', 'putra')->count();
        $data['sdmPutri'] = (clone $atletQuery)->where('gender', 'putri')->count() + (clone $pelatihQuery)->where('gender', 'putri')->count();

        if (\Illuminate\Support\Facades\Schema::hasColumn('pelatihs', 'lisensi_id')) {
            $data['licInter']  = $pelatihQuery->where('lisensi_id', 1)->count() + $wasitQuery->where('lisensi_id', 1)->count();
            $data['licNas']    = $pelatihQuery->where('lisensi_id', 2)->count() + $wasitQuery->where('lisensi_id', 2)->count();
            $data['licDaerah'] = $pelatihQuery->where('lisensi_id', 3)->count() + $wasitQuery->where('lisensi_id', 3)->count();
            $data['licNone']   = ($data['totalPelatih'] + $data['totalWasit']) - ($data['licInter'] + $data['licNas'] + $data['licDaerah']);
        } else {
            $data['licNone'] = $data['totalPelatih'] + $data['totalWasit'];
        }

        $data['totalPengurus'] = $pengurusQuery->count();
        $data['totalCabor']    = $caborQuery->count();

        $data['skAktif']   = (clone $pengurusQuery)->where('masa_bakti_selesai', '>=', date('Y'))->count();
        $data['skExpired'] = (clone $pengurusQuery)->where('masa_bakti_selesai', '<', date('Y'))->count();

        $topCabors = (clone $caborQuery)->withCount('atlets')
                                        ->having('atlets_count', '>', 0)
                                        ->orderByDesc('atlets_count')
                                        ->take(10)
                                        ->get();
        
        $data['totalCaborAktif'] = (clone $caborQuery)->has('atlets')->count();
        foreach ($topCabors as $cabor) {
            $data['labelTopCabor'][] = substr($cabor->nama_cabor, 0, 15);
            $data['dataTopCabor'][]  = $cabor->atlets_count;
        }

        $data['totalEvent']    = Event::count();
        $data['eventSelesai']  = Event::whereDate('tanggal_selesai', '<', date('Y-m-d'))->count();
        $data['eventLive']     = Event::whereDate('tanggal_mulai', '<=', date('Y-m-d'))->whereDate('tanggal_selesai', '>=', date('Y-m-d'))->count();
        $data['eventUpcoming'] = Event::whereDate('tanggal_mulai', '>', date('Y-m-d'))->count();

        $medalsData = collect();
        if (\Illuminate\Support\Facades\Schema::hasTable('event_cabor_nomor_spesialis_atlet')) {
            $medalsData = DB::table('event_cabor_nomor_spesialis_atlet')->get();
        }
        
        $data['totalMedali']   = $medalsData->whereIn('medali', ['emas', 'perak', 'perunggu'])->count();
        $data['totalEmas']     = $medalsData->where('medali', 'emas')->count();
        $data['totalPerak']    = $medalsData->where('medali', 'perak')->count();
        $data['totalPerunggu'] = $medalsData->where('medali', 'perunggu')->count();

        $lastEvents = Event::orderBy('tanggal_mulai', 'desc')->take(10)->get()->reverse();
        
        foreach ($lastEvents as $evt) {
            $data['chartLabels'][]   = substr($evt->nama_event, 0, 15) . '...';
            
            $data['chartEmas'][]     = $medalsData->where('event_id', '==', $evt->id)->where('medali', 'emas')->count();
            $data['chartPerak'][]    = $medalsData->where('event_id', '==', $evt->id)->where('medali', 'perak')->count();
            $data['chartPerunggu'][] = $medalsData->where('event_id', '==', $evt->id)->where('medali', 'perunggu')->count();
        }

        if ($data['totalPelatih'] > 0) {
            $data['rasioPelatihAtlet'] = round($data['totalAtlet'] / $data['totalPelatih']);
        }

        $data['topWilayah'] = DB::table('atlets')
            ->join('wilayah', 'atlets.kabupaten_kode', '=', 'wilayah.kode')
            ->select('wilayah.nama as nama_kabupaten', DB::raw('count(atlets.id) as jumlah'))
            ->groupBy('wilayah.kode', 'wilayah.nama')
            ->orderByDesc('jumlah')
            ->limit(5)
            ->get()
            ->map(function($item) {
                $item->nama_kabupaten = str_replace(['KABUPATEN ', 'KOTA '], '', $item->nama_kabupaten);
                return $item;
            });

        if (\Illuminate\Support\Facades\Schema::hasTable('event_cabor_nomor_spesialis_atlet')) {
            $data['topCaborMedali'] = DB::table('event_cabor_nomor_spesialis_atlet')
                ->join('event_cabor', 'event_cabor_nomor_spesialis_atlet.event_cabor_id', '=', 'event_cabor.id')
                ->join('cabors', 'event_cabor.cabor_id', '=', 'cabors.id')
                ->whereIn('event_cabor_nomor_spesialis_atlet.medali', ['emas', 'perak', 'perunggu'])
                ->select(
                    'cabors.nama_cabor', 
                    DB::raw("SUM(CASE WHEN event_cabor_nomor_spesialis_atlet.medali = 'emas' THEN 1 ELSE 0 END) as emas"),
                    DB::raw("SUM(CASE WHEN event_cabor_nomor_spesialis_atlet.medali = 'perak' THEN 1 ELSE 0 END) as perak"),
                    DB::raw("SUM(CASE WHEN event_cabor_nomor_spesialis_atlet.medali = 'perunggu' THEN 1 ELSE 0 END) as perunggu"),
                    DB::raw("COUNT(event_cabor_nomor_spesialis_atlet.id) as total_medali")
                )
                ->groupBy('cabors.id', 'cabors.nama_cabor')
                ->orderByDesc('emas') 
                ->orderByDesc('perak')
                ->orderByDesc('perunggu')
                ->limit(5)
                ->get();
        }

        if ($request->export == 'excel') {
            $filename = 'Laporan_Eksekutif_Olahraga_' . date('d_M_Y_Hi') . '.xlsx';
            return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\DashboardExport($data), $filename);
        }

        if ($request->export == 'pdf') {
            ini_set('memory_limit', '1024M');
            ini_set('max_execution_time', '300');
            
            $filename = 'Fact_Sheet_Olahraga_' . date('d_M_Y_Hi') . '.pdf';
            $pdf = app('dompdf.wrapper');
            $pdf->loadView('admin.dashboard_pdf', $data)->setPaper('A4', 'portrait');
            return $pdf->download($filename);
        }

        return view('admin.dashboard', $data);
    }
}