<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Atlet;
use App\Models\Pelatih;
use App\Models\TesFisikUmum;
use App\Models\AtletTesPeriodeFisikUmum;
use App\Models\AtletTesFisikUmumNilai;
use Illuminate\Support\Facades\Auth;

class AtletGrafikController extends Controller
{
    public function index(Atlet $atlet)
    {
        $user = Auth::user();
        if($user->hasRole('pelatih')) {
            $pelatih = Pelatih::where('user_id', $user->id)->first();
            if(!$pelatih || !$atlet->pelatihs->contains('id', $pelatih->id)) abort(403);
        }

        $periodes = AtletTesPeriodeFisikUmum::where('atlet_id', $atlet->id)->orderByDesc('tanggal_tes')->take(2)->get();
        $periodeLatest = $periodes->get(0) ?? null;
        $periodePrev   = $periodes->get(1) ?? null;
        $kategori = TesFisikUmum::with('items')->orderBy('nama_kategori')->get();

        $valsLatest = [];
        if ($periodeLatest) $valsLatest = AtletTesFisikUmumNilai::where('periode_id', $periodeLatest->id)->where('atlet_id', $atlet->id)->get()->keyBy('item_id');
        $valsPrev = [];
        if ($periodePrev) $valsPrev = AtletTesFisikUmumNilai::where('periode_id', $periodePrev->id)->where('atlet_id', $atlet->id)->get()->keyBy('item_id');

        $labels = []; $dataLatest = []; $dataPrev = [];

        foreach ($kategori as $kat) {
            foreach ($kat->items as $item) {
                $latest = $valsLatest[$item->id]->nilai ?? null;
                $prev   = $valsPrev[$item->id]->nilai ?? null;

                if (!is_numeric($latest) && !is_numeric($prev)) continue;

                $labels[] = $item->nama_item;
                $dataLatest[] = $latest !== null ? floatval($latest) : null;
                $dataPrev[]   = $prev !== null ? floatval($prev) : null;
            }
        }
        $chartData = ['labels' => $labels, 'dataLatest' => $dataLatest, 'dataPrev' => $dataPrev];
        return view('admin.atlet.grafik.index', compact('atlet', 'periodeLatest', 'periodePrev', 'chartData'));
    }
}