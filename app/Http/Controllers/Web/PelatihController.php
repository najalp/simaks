<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Pelatih;
use App\Models\Atlet;
use App\Models\HomepageSection;

class PelatihController extends Controller
{
    public function index()
    {
        $pelatihs = Pelatih::with('cabors')->latest()->paginate(9);
        
        $hero = HomepageSection::where('section_name', 'hero')
                               ->where('is_active', true)
                               ->first();
                               
        return view('web.pelatih.index', compact('pelatihs', 'hero'));
    }

    public function showAtlet($id)
    {
        $pelatih = Pelatih::with('cabors')->findOrFail($id);
        
        $pelatihCaborIds = $pelatih->cabors->pluck('id')->toArray();

        $atlets = Atlet::whereHas('cabors', function($q) use ($pelatihCaborIds) {
                            $q->whereIn('cabors.id', $pelatihCaborIds);
                        })
                        ->with(['cabors', 'nomors.cabor', 'spesialisasis.nomor'])
                        ->latest()
                        ->paginate(12);

        $hero = HomepageSection::where('section_name', 'hero')
                               ->where('is_active', true)
                               ->first();
        
        return view('web.pelatih.atlet', compact('pelatih', 'atlets', 'hero'));
    }
}