<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MasterLisensiWasit;

class MasterLisensiWasitController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'tingkat_skala' => 'required|in:Daerah,Nasional,Internasional',
            'jenjang_level' => 'required|string|max:255',
            'keterangan' => 'nullable|string'
        ]);

        MasterLisensiWasit::create($request->all());

        return redirect()->route('admin.wasit.index', ['tab' => 'lisensi'])
            ->with('success', 'Master Lisensi Wasit berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tingkat_skala' => 'required|in:Daerah,Nasional,Internasional',
            'jenjang_level' => 'required|string|max:255',
            'keterangan' => 'nullable|string'
        ]);

        $lisensi = MasterLisensiWasit::findOrFail($id);
        $lisensi->update($request->all());

        return redirect()->route('admin.wasit.index', ['tab' => 'lisensi'])
            ->with('success', 'Master Lisensi Wasit berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $lisensi = MasterLisensiWasit::findOrFail($id);
        
        $lisensi->delete();

        return redirect()->route('admin.wasit.index', ['tab' => 'lisensi'])
            ->with('success', 'Master Lisensi Wasit berhasil dihapus.');
    }
}