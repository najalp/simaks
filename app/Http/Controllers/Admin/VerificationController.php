<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    public function update(Request $request, $type, $id)
    {
        if (!Auth::user()->hasRole(['admin', 'super-admin'])) {
            return back()->with('error', 'Anda tidak memiliki hak akses verifikasi.');
        }

        $modelMap = [
            'atlet'       => \App\Models\Atlet::class,
            'pelatih'     => \App\Models\Pelatih::class,
            'cabor'       => \App\Models\Cabor::class,
            'pengurus_pb' => \App\Models\PengurusPb::class, 
            'event'       => \App\Models\Event::class, 
        ];

        if (!array_key_exists($type, $modelMap)) {
            return back()->with('error', 'Tipe data tidak dikenali.');
        }

        $modelClass = $modelMap[$type];
        $data = $modelClass::find($id);

        if (!$data) {
            return back()->with('error', 'Data tidak ditemukan.');
        }

        $action = $request->input('action'); 
        
        if ($action === 'verify') {
            $data->updateVerification('verified');
            
            $msg = 'Data berhasil diverifikasi (Disetujui).';
            $statusType = 'success';
        } 
        elseif ($action === 'reject') {
            $catatan = $request->input('catatan', 'Data belum lengkap/sesuai.');
            
            $data->updateVerification('rejected', $catatan);
            
            $msg = 'Data ditolak dan dikembalikan ke status Rejected.';
            $statusType = 'warning';
        } 
        else {
            return back()->with('error', 'Aksi tidak valid.');
        }

        return back()->with($statusType, $msg);
    }
}