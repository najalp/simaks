<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MasterLisensi;
use Illuminate\Http\Request;

class MasterLisensiController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'tingkat_skala' => 'required|in:Daerah,Nasional,Internasional',
            'jenjang_level' => 'required|string|max:150',
            'keterangan'    => 'nullable|string'
        ]);

        MasterLisensi::create($request->all());
        return redirect()->route('admin.pelatih.index', ['tab' => 'lisensi'])->with('success', 'Master Lisensi berhasil ditambahkan!');
    }

    public function update(Request $request, MasterLisensi $masterLisensi)
    {
        $request->validate([
            'tingkat_skala' => 'required|in:Daerah,Nasional,Internasional',
            'jenjang_level' => 'required|string|max:150',
            'keterangan'    => 'nullable|string'
        ]);

        $masterLisensi->update($request->all());
        return redirect()->route('admin.pelatih.index', ['tab' => 'lisensi'])->with('success', 'Master Lisensi berhasil diperbarui!');
    }

    public function destroy(MasterLisensi $masterLisensi)
    {
        $masterLisensi->delete();
        return redirect()->route('admin.pelatih.index', ['tab' => 'lisensi'])->with('success', 'Master Lisensi berhasil dihapus!');
    }
}