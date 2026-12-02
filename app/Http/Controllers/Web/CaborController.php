<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cabor;
use App\Models\HomepageSection;
use Illuminate\Http\Request;

class CaborController extends Controller
{
    public function index(Request $request)
    {
        $query = Cabor::withCount(['nomors']);
        
        if ($request->filled('search')) {
            $query->where('nama_cabor', 'like', '%' . $request->search . '%');
        }
        
        $cabors = $query->latest()->paginate(12);
        
        $totalCabor = Cabor::count();
        $totalNomor = \App\Models\CaborNomor::count();
        $totalAtlet = \App\Models\Atlet::count();
        $totalPelatih = \App\Models\Pelatih::count();
        
        $hero = HomepageSection::where('section_name', 'hero')
                               ->where('is_active', true)
                               ->first();

        return view('web.cabor.index', compact(
            'cabors',
            'totalCabor',
            'totalNomor',
            'totalAtlet',
            'totalPelatih',
            'hero'
        ));
    }

    public function show($id)
    {
        $cabor = Cabor::with(['nomors.spesialis'])
                     ->withCount(['nomors'])
                     ->findOrFail($id);
                     
        $atlets = \App\Models\Atlet::whereHas('cabors', function($q) use ($cabor) {
                                       $q->where('cabors.id', $cabor->id);
                                   })
                                   ->with(['cabors', 'nomors.cabor', 'spesialisasis.nomor'])
                                   ->latest()
                                   ->paginate(12, ['*'], 'atlet_page'); 

        $pelatihs = \App\Models\Pelatih::whereHas('cabors', function($q) use ($cabor) {
                                       $q->where('cabors.id', $cabor->id);
                                   })
                                   ->latest()
                                   ->paginate(12, ['*'], 'pelatih_page');
                                   
        $hero = HomepageSection::where('section_name', 'hero')
                               ->where('is_active', true)
                               ->first();

        return view('web.cabor.show', compact('cabor', 'atlets', 'pelatihs', 'hero'));
    }
}