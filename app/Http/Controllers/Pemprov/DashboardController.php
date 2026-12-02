<?php

namespace App\Http\Controllers\Pemprov;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PengurusPb;
use App\Models\Cabor;
use App\Models\CaborNomor;     // Tambahkan Model Ini
use App\Models\CaborSpesialis; // Tambahkan Model Ini
use App\Models\Atlet;
use App\Models\Pelatih; 
// use App\Models\Wasit;
// use App\Models\Event; 

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $pengurus = PengurusPb::where('email_resmi', $user->email)->first();

        // 1. Variabel Statistik Dashboard Utama (Default 0)
        $totalAtlet = 0;
        $totalPelatih = 0;
        $totalWasit = 0;
        $totalKejuaraan = 0;
        
        // 2. Variabel Data Tab (Default null)
        $cabors = null;     // Untuk Tab Cabor (List Table)
        $atlets = null;     // Untuk Tab Atlet
        $caborsList = null; // Untuk Filter Dropdown di Tab Atlet
        
        // 3. Variabel Statistik Khusus Tab Cabor (Kartu Atas)
        $totalCabor = 0;
        $totalNomor = 0;
        $totalSpesialis = 0;

        // Ambil Active Tab
        $activeTab = $request->query('tab', 'informasi');

        if ($pengurus) {
            $caborIds = Cabor::where('pengurus_pbs_id', $pengurus->id)->pluck('id');

            // --- Statistik Utama Dashboard ---
            $totalAtlet = Atlet::whereIn('cabor_id', $caborIds)->count();
            $totalPelatih = Pelatih::whereIn('cabor_id', $caborIds)->count();
            $totalWasit = 0; // Sementara
            $totalKejuaraan = 0; // Sementara

            // --- Logika TAB: CABOR ---
            if ($activeTab == 'cabor') {
                // A. Data Tabel Cabor (Pagination)
                $cabors = Cabor::with(['nomors.spesialis', 'pengurusPb']) // Eager Load
                            ->where('pengurus_pbs_id', $pengurus->id)
                            ->when($request->search, function($q) use ($request) {
                                $q->where('nama_cabor', 'like', '%'.$request->search.'%');
                            })
                            ->paginate(10);
                
                // B. Statistik Kartu Cabor (Khusus Pemprov ini)
                $totalCabor = Cabor::where('pengurus_pbs_id', $pengurus->id)->count();
                
                $totalNomor = CaborNomor::whereHas('cabor', function($q) use ($pengurus) {
                                    $q->where('pengurus_pbs_id', $pengurus->id);
                                })->count();
                                
                $totalSpesialis = CaborSpesialis::whereHas('nomor.cabor', function($q) use ($pengurus) {
                                    $q->where('pengurus_pbs_id', $pengurus->id);
                                })->count();
            }

            // --- Logika TAB: ATLET ---
            if ($activeTab == 'atlet') {
                $caborsList = Cabor::where('pengurus_pbs_id', $pengurus->id)
                                ->select('id', 'nama_cabor')->orderBy('nama_cabor')->get();

                $atlets = Atlet::with(['cabor', 'nomor', 'kategori', 'user', 'kabupaten', 'provinsi'])
                            ->whereIn('cabor_id', $caborIds)
                            ->when($request->cabor_id, function($q) use ($request) {
                                $q->where('cabor_id', $request->cabor_id);
                            })
                            ->when($request->search, function($q) use ($request) {
                                $q->where('nama_lengkap', 'like', '%'.$request->search.'%');
                            })
                            ->paginate(10);
            }
        }

        $pengurusPb = $pengurus; 

        return view('pemprov.dashboard', compact(
            'pengurus', 'pengurusPb', 
            'totalAtlet', 'totalPelatih', 'totalWasit', 'totalKejuaraan',
            'activeTab',
            'cabors', // Data Tabel Cabor
            'atlets', 'caborsList',
            'totalCabor', 'totalNomor', 'totalSpesialis' // Data Statistik Cabor
        ));
    }
}