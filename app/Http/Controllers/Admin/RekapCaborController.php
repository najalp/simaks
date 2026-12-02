<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cabor;
use App\Models\KategoriCabor;
use App\Models\NomorCabor;

class RekapCaborController extends Controller
{
    public function index()
    {
        // === Statistik Total ===
        $totalCabor = Cabor::count();
        $totalKategori = KategoriCabor::count();
        $totalNomor = NomorCabor::count();

        // === Data Tabel (untuk partials) ===
        $cabors = Cabor::latest()->paginate(10);
        $kategoriCabors = KategoriCabor::with('cabor')->latest()->paginate(10);
        $nomorCabors = NomorCabor::with(['kategori.cabor'])
            ->orderByDesc('created_at')
            ->paginate(10);

        // === Kirim semua ke View ===
        return view('admin.rekap_cabor.index', compact(
            'totalCabor',
            'totalKategori',
            'totalNomor',
            'cabors',
            'kategoriCabors',
            'nomorCabors'
        ));
    }
}
