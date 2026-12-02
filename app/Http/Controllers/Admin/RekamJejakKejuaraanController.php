<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RekamJejakKejuaraan;
use Illuminate\Http\Request;

class RekamJejakKejuaraanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_kejuaraan' => 'required|string|max:255',
        ]);

        RekamJejakKejuaraan::create([
            'nama_kejuaraan' => $request->nama_kejuaraan,
        ]);

        return back()->with('success', 'Kategori kejuaraan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $rq = RekamJejakKejuaraan::findOrFail($id);

        $request->validate([
            'nama_kejuaraan' => 'required|string|max:255',
        ]);

        $rq->update([
            'nama_kejuaraan' => $request->nama_kejuaraan,
        ]);

        return back()->with('success', 'Kategori kejuaraan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $rq = RekamJejakKejuaraan::findOrFail($id);
        $rq->delete();

        return back()->with('success', 'Kategori kejuaraan berhasil dihapus.');
    }
}
