<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kompetitor;
use App\Models\KompetitorPrestasi;
use App\Models\RekamJejakJenis;
use Illuminate\Http\Request;

class KompetitorPrestasiController extends Controller
{
    public function store(Request $request, Kompetitor $kompetitor)
    {
        $request->validate([
            'rekam_jejak_kejuaraan_id'         => 'nullable|exists:rekam_jejak_kejuaraan,id',
            'rekam_jejak_kejuaraan_jenis_id'   => 'nullable|exists:rekam_jejak_jenis,id',
            'nama_jenis_manual'                => 'nullable|string|max:255',
            'cabor_id'                         => 'nullable|exists:cabors,id',
            'cabor_nomor_id'                   => 'nullable|exists:cabor_nomors,id',
            'cabor_spesialis_id'               => 'nullable|exists:cabor_spesialis,id',
            'event'                            => 'required|string|max:255',
            'tahun'                            => 'required|digits:4',
            'tempat'                           => 'nullable|string|max:255',
            'prestasi'                         => 'required|string|max:255',
            'catatan'                          => 'nullable|string|max:1000',
        ]);

        $jenisId = $request->rekam_jejak_kejuaraan_jenis_id ?? null;
        if (
            !$jenisId &&
            $request->filled('nama_jenis_manual') &&
            $request->filled('rekam_jejak_kejuaraan_id')
        ) {
            $jenis = RekamJejakJenis::create([
                'rekam_jejak_kejuaraan_id' => $request->rekam_jejak_kejuaraan_id,
                'nama_jenis'               => $request->nama_jenis_manual,
            ]);
            $jenisId = $jenis->id;
        }

        KompetitorPrestasi::create([
            'kompetitor_id'                   => $kompetitor->id,
            'rekam_jejak_kejuaraan_id'        => $request->rekam_jejak_kejuaraan_id,
            'rekam_jejak_kejuaraan_jenis_id'  => $jenisId,
            'cabor_id'                        => $request->cabor_id,
            'cabor_nomor_id'                  => $request->cabor_nomor_id,
            'cabor_spesialis_id'              => $request->cabor_spesialis_id,
            'event'                           => $request->event,
            'tahun'                           => $request->tahun,
            'tempat'                          => $request->tempat,
            'prestasi'                        => $request->prestasi,
            'catatan'                         => $request->catatan,
        ]);

        return back()->with('success', 'Prestasi kompetitor berhasil ditambahkan!');
    }

    public function update(Request $request, KompetitorPrestasi $prestasi)
    {
        $request->validate([
            'rekam_jejak_kejuaraan_id'         => 'nullable|exists:rekam_jejak_kejuaraan,id',
            'rekam_jejak_kejuaraan_jenis_id'   => 'nullable|exists:rekam_jejak_jenis,id',
            'nama_jenis_manual'                => 'nullable|string|max:255',
            'cabor_id'                         => 'nullable|exists:cabors,id',
            'cabor_nomor_id'                   => 'nullable|exists:cabor_nomors,id',
            'cabor_spesialis_id'               => 'nullable|exists:cabor_spesialis,id',
            'event'                            => 'required|string|max:255',
            'tahun'                            => 'required|digits:4',
            'tempat'                           => 'nullable|string|max:255',
            'prestasi'                         => 'required|string|max:255',
            'catatan'                          => 'nullable|string|max:1000',
        ]);

        $jenisId = $request->rekam_jejak_kejuaraan_jenis_id ?? null;

        if (
            !$jenisId &&
            $request->filled('nama_jenis_manual') &&
            $request->filled('rekam_jejak_kejuaraan_id')
        ) {
            $jenis = RekamJejakJenis::create([
                'rekam_jejak_kejuaraan_id' => $request->rekam_jejak_kejuaraan_id,
                'nama_jenis'               => $request->nama_jenis_manual,
            ]);
            $jenisId = $jenis->id;
        }

        $prestasi->update([
            'rekam_jejak_kejuaraan_id'        => $request->rekam_jejak_kejuaraan_id,
            'rekam_jejak_kejuaraan_jenis_id'  => $jenisId,
            'cabor_id'                        => $request->cabor_id,
            'cabor_nomor_id'                  => $request->cabor_nomor_id,
            'cabor_spesialis_id'              => $request->cabor_spesialis_id,
            'event'                           => $request->event,
            'tahun'                           => $request->tahun,
            'tempat'                          => $request->tempat,
            'prestasi'                        => $request->prestasi,
            'catatan'                         => $request->catatan,
        ]);

        return back()->with('success', 'Prestasi kompetitor berhasil diperbarui!');
    }

    public function destroy(KompetitorPrestasi $prestasi)
    {
        $prestasi->delete();
        return back()->with('success', 'Prestasi kompetitor berhasil dihapus!');
    }
}
