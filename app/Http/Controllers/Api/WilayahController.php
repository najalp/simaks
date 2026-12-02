<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wilayah;

class WilayahController extends Controller
{
    public function provinsi()
    {
        return Wilayah::whereRaw('LENGTH(kode) = 2')->get();
    }

    public function kabupaten($kodeProv)
    {
        return Wilayah::where('kode', 'like', $kodeProv . '.%')
                      ->whereRaw('LENGTH(kode) = 5')
                      ->get();
    }

    public function kecamatan($kodeKab)
    {
        return Wilayah::where('kode', 'like', $kodeKab . '.%')
                      ->whereRaw('LENGTH(kode) = 8')
                      ->get();
    }

    public function desa($kodeKec)
    {
        return Wilayah::where('kode', 'like', $kodeKec . '.%')
                      ->whereRaw('LENGTH(kode) > 8')
                      ->get();
    }
}
