<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MasterPeranPendukung;

class MasterPeranPendukungController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'kategori_tim' => 'required|string|max:150',
            'nama_peran'   => 'required|string|max:150'
        ]);

        MasterPeranPendukung::create([
            'kategori_tim' => $request->kategori_tim,
            'nama_peran'   => $request->nama_peran
        ]);

        return redirect()->route('admin.tenaga-pendukung.index', ['tab' => 'peran'])
                         ->with('success', 'Master Peran berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori_tim' => 'required|string|max:150',
            'nama_peran'   => 'required|string|max:150'
        ]);

        $peran = MasterPeranPendukung::findOrFail($id);
        $peran->update([
            'kategori_tim' => $request->kategori_tim,
            'nama_peran'   => $request->nama_peran
        ]);

        return redirect()->route('admin.tenaga-pendukung.index', ['tab' => 'peran'])
                         ->with('success', 'Master Peran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $peran = MasterPeranPendukung::findOrFail($id);
        $peran->delete();

        return redirect()->route('admin.tenaga-pendukung.index', ['tab' => 'peran'])
                         ->with('success', 'Master Peran berhasil dihapus.');
    }
}