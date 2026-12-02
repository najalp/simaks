<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\HomepageSection;
use Illuminate\Http\Request;

class AtletController extends Controller
{
    public function index(Request $request)
    {
        $query = Atlet::with(['cabors']);
        
        if ($request->filled('search')) {
            $query->where('nama_lengkap', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }
        if ($request->filled('cabor_id')) {
            $query->whereHas('cabors', function($q) use ($request) {
                $q->where('cabors.id', $request->cabor_id);
            });
        }
        
        $atlets = $query->latest()->paginate(12);
        $cabors = Cabor::orderBy('nama_cabor')->get();
        $totalAtlet = Atlet::count();
        $totalPutra = Atlet::where('gender', 'putra')->count();
        $totalPutri = Atlet::where('gender', 'putri')->count();
        $totalCabor = Cabor::count();
        $hero = HomepageSection::where('section_name', 'hero')
                               ->where('is_active', true)
                               ->first();

        return view('web.atlet.index', compact(
            'atlets',
            'cabors',
            'totalAtlet',
            'totalPutra',
            'totalPutri',
            'totalCabor',
            'hero'
        ));
    }

   public function show($id)
   {
        $atlet = Atlet::with([
            'cabors',
            'nomors.cabor', 
            'spesialisasis.nomor',
            'dokumen',
            'prestasis',
            'provinsi',
            'kabupaten',
            'kecamatan',
            'desa'
        ])->findOrFail($id);
        
        $pelatih = ($atlet->cabors && $atlet->cabors->count() > 0) 
                    ? $atlet->cabors->first()->tenagaPendukung()->get() 
                    : collect();
                    
        $hero = HomepageSection::where('section_name', 'hero')
                               ->where('is_active', true)
                               ->first();

        return view('web.atlet.show', compact('atlet', 'pelatih', 'hero'));
   }
}