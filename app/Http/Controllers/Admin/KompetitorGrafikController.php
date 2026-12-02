<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kompetitor;
use App\Models\KompetitorTesPeriode;
use App\Models\KompetitorHasilTes;
use App\Models\TesKategori; 
use Illuminate\Support\Arr;

class KompetitorGrafikController extends Controller
{
    public function index(Kompetitor $kompetitor)
    {
        $periodes = KompetitorTesPeriode::where('kompetitor_id', $kompetitor->id)
                        ->orderByDesc('tanggal_tes')
                        ->take(2)
                        ->get();

        $periodeLatest = $periodes->get(0) ?? null;
        $periodePrev   = $periodes->get(1) ?? null;

        $kategori = TesKategori::with(['jenis.items'])->orderBy('nama_kategori')->get();

        $valsLatest = [];
        $valsPrev   = [];

        if ($periodeLatest) {
            $rows = KompetitorHasilTes::where('periode_id', $periodeLatest->id)
                        ->where('kompetitor_id', $kompetitor->id)
                        ->get();
            $valsLatest = $rows->keyBy('item_id')->toArray();
        }

        if ($periodePrev) {
            $rows = KompetitorHasilTes::where('periode_id', $periodePrev->id)
                        ->where('kompetitor_id', $kompetitor->id)
                        ->get();
            $valsPrev = $rows->keyBy('item_id')->toArray();
        }

        $chartData = [];

        foreach ($kategori as $kat) {
            $katEntry = [
                'id'   => $kat->id,
                'nama' => $kat->nama_kategori,
                'jenis' => []
            ];

            foreach ($kat->jenis as $jen) {
                $labels = [];
                $dataLatest = [];
                $dataPrev = [];

                foreach ($jen->items as $item) {
                    $itemId = $item->id;

                    $eLatest = Arr::get($valsLatest, $itemId);
                    $ePrev   = Arr::get($valsPrev, $itemId);

                    $isNumeric = false;

                    if ($eLatest) {
                        if (isset($eLatest['tipe_nilai']) && $eLatest['tipe_nilai'] === 'number') {
                            $isNumeric = true;
                        } elseif (isset($eLatest['nilai']) && is_numeric($eLatest['nilai'])) {
                            $isNumeric = true;
                        }
                    }

                    if (!$isNumeric && $ePrev) {
                        if (isset($ePrev['tipe_nilai']) && $ePrev['tipe_nilai'] === 'number') {
                            $isNumeric = true;
                        } elseif (isset($ePrev['nilai']) && is_numeric($ePrev['nilai'])) {
                            $isNumeric = true;
                        }
                    }

                    if (!$isNumeric) {
                        continue;
                    }

                    $labels[] = $item->nama_item;
                    $dataLatest[] = $eLatest['nilai'] ?? null;
                    $dataPrev[]   = $ePrev['nilai'] ?? null;
                }

                if (count($labels) > 0) {
                    $katEntry['jenis'][] = [
                        'id'         => $jen->id,
                        'nama'       => $jen->nama_jenis ?? ($jen->nama ?? 'Jenis '.$jen->id),
                        'labels'     => $labels,
                        'dataLatest' => $dataLatest,
                        'dataPrev'   => $dataPrev,
                    ];
                }
            }

            if (count($katEntry['jenis']) > 0) {
                $chartData[] = $katEntry;
            }
        }

        return view('admin.kompetitor.grafik.index', [
            'kompetitor'    => $kompetitor,
            'periodeLatest' => $periodeLatest,
            'periodePrev'   => $periodePrev,
            'chartData'     => $chartData
        ]);
    }
}
