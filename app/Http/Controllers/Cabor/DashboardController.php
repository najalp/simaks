<?php

namespace App\Http\Controllers\Cabor;

use App\Http\Controllers\Controller;
use App\Models\Atlet;
use App\Models\Pelatih;
use App\Models\Cabor;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $cabor = Cabor::where('user_id', Auth::id())->first();

        if (!$cabor) {
            abort(403, 'Data Cabor tidak ditemukan untuk akun ini.');
        }

        $data = [
            'cabor'         => $cabor, 
            'total_atlet'   => Atlet::where('cabor_id', $cabor->id)->count(),
            'total_pelatih' => Pelatih::where('cabor_id', $cabor->id)->count(),
        ];

        return view('cabor.dashboard', $data);
    }
}