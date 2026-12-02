<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RekamJejakJenis;
use App\Models\RekamJejakKejuaraan;
use Illuminate\Http\Request;

class RekamJejakJenisController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'rekam_jejak_kejuaraan_id' => 'required|exists:rekam_jejak_kejuaraan,id',
            'nama_jenis' => 'required|string|max:255',
        ]);

        RekamJejakJenis::create($request->only('rekam_jejak_kejuaraan_id','nama_jenis'));

        return back()->with('success', 'Jenis kejuaraan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $jenis = RekamJejakJenis::findOrFail($id);

        $request->validate([
            'rekam_jejak_kejuaraan_id' => 'required|exists:rekam_jejak_kejuaraan,id',
            'nama_jenis' => 'required|string|max:255',
        ]);

        $jenis->update($request->only('rekam_jejak_kejuaraan_id','nama_jenis'));

        return back()->with('success', 'Jenis kejuaraan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jenis = RekamJejakJenis::findOrFail($id);
        $jenis->delete();

        return back()->with('success', 'Jenis kejuaraan berhasil dihapus.');
    }
}
