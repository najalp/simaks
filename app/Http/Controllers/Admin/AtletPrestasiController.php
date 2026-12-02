<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Atlet;
use App\Models\Pelatih;
use App\Models\AtletPrestasi;
use App\Models\RekamJejakJenis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AtletPrestasiController extends Controller
{
    private function checkOwnership($atlet) {
        $user = Auth::user();
        if($user->hasRole('atlet') && $atlet->user_id != $user->id) abort(403);
        if($user->hasRole('pelatih')) {
            $pelatih = Pelatih::where('user_id', $user->id)->first();
            if(!$pelatih || !$atlet->pelatihs->contains('id', $pelatih->id)) abort(403);
        }
    }

    public function store(Request $request, Atlet $atlet)
    {
        $this->checkOwnership($atlet);

        $customMessages = [
            'event.required'    => 'Nama Event wajib diisi.',
            'tahun.required'    => 'Tahun perolehan wajib diisi.',
            'tahun.digits'      => 'Tahun harus berupa 4 angka.',
            'prestasi.required' => 'Hasil Prestasi wajib diisi.',
        ];

        $request->validate([
            'rekam_jejak_kejuaraan_id'       => 'nullable|exists:rekam_jejak_kejuaraan,id',
            'rekam_jejak_kejuaraan_jenis_id' => 'nullable|exists:rekam_jejak_jenis,id',
            'nama_jenis_manual'              => 'nullable|string|max:255',
            'event'                          => 'required|string|max:255',
            'tahun'                          => 'required|digits:4',
            'prestasi'                       => 'required|string|max:255',
        ], $customMessages);

        $jenisId = $request->rekam_jejak_kejuaraan_jenis_id ?? null;
        if (!$jenisId && $request->filled('nama_jenis_manual') && $request->filled('rekam_jejak_kejuaraan_id')) {
            $jenis = RekamJejakJenis::create(['rekam_jejak_kejuaraan_id' => $request->rekam_jejak_kejuaraan_id, 'nama_jenis' => $request->nama_jenis_manual]);
            $jenisId = $jenis->id;
        }

        AtletPrestasi::create(array_merge($request->all(), ['atlet_id' => $atlet->id, 'rekam_jejak_kejuaraan_jenis_id' => $jenisId]));
        return back()->with('success', 'Prestasi ditambahkan!')->with('tab', 'prestasi');
    }

    public function update(Request $request, AtletPrestasi $prestasi)
    {
        $atlet = Atlet::findOrFail($prestasi->atlet_id);
        $this->checkOwnership($atlet);

        $request->validate([
            'event' => 'required|string|max:255', 'tahun' => 'required|digits:4', 'prestasi' => 'required|string|max:255',
        ], ['event.required' => 'Nama Event wajib diisi.', 'tahun.required' => 'Tahun wajib diisi.', 'prestasi.required' => 'Hasil Prestasi wajib diisi.']);

        $jenisId = $request->rekam_jejak_kejuaraan_jenis_id ?? null;
        if (!$jenisId && $request->filled('nama_jenis_manual') && $request->filled('rekam_jejak_kejuaraan_id')) {
            $jenis = RekamJejakJenis::create(['rekam_jejak_kejuaraan_id' => $request->rekam_jejak_kejuaraan_id, 'nama_jenis' => $request->nama_jenis_manual]);
            $jenisId = $jenis->id;
        }

        $prestasi->update(array_merge($request->all(), ['rekam_jejak_kejuaraan_jenis_id' => $jenisId]));
        return back()->with('success', 'Prestasi diperbarui!')->with('tab', 'prestasi');
    }

    public function destroy(AtletPrestasi $prestasi)
    {
        $atlet = Atlet::findOrFail($prestasi->atlet_id);
        $this->checkOwnership($atlet);
        $prestasi->delete();
        return back()->with('success', 'Prestasi dihapus!')->with('tab', 'prestasi');
    }
}