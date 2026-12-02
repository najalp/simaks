<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Atlet;
use App\Models\HasilTest;
use App\Models\ParameterTest;
use Illuminate\Http\Request;

class HasilTestRekapController extends Controller
{
    public function index(Request $request)
    {
        $parameters = ParameterTest::with('kategoriTes')
            ->orderBy('kategori_tes_id')
            ->orderBy('urutan')
            ->get();
        $paramsByCategory = $parameters->groupBy(function ($p) {
            return $p->kategoriTes->nama_kategori ?? 'Tanpa Kategori';
        });
        $parameterIdsOrdered = $parameters->pluck('id')->toArray();
        $atlets = Atlet::with('cabors', 'user')->orderBy('nama_lengkap')->get();
        if ($atlets->isEmpty() || empty($parameterIdsOrdered)) {
            $latestMap = collect();
        } else {
            $hasilAll = HasilTest::whereIn('parameter_test_id', $parameterIdsOrdered)
                ->whereIn('atlet_id', $atlets->pluck('id')->toArray())
                ->orderBy('tanggal_tes', 'desc')
                ->orderBy('updated_at', 'desc')
                ->get();
            $unique = $hasilAll->unique(function ($h) {
                return $h->atlet_id . '-' . $h->parameter_test_id;
            });
            $latestMap = [];
            foreach ($unique as $h) {
                $latestMap[$h->atlet_id][$h->parameter_test_id] = $h;
            }
            $latestMap = collect($latestMap);
        }

        return view('admin.hasil_tests.rekap', compact(
            'paramsByCategory',
            'parameters',
            'parameterIdsOrdered',
            'atlets',
            'latestMap'
        ));
    }
}
