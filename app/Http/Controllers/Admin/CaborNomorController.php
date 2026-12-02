<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cabor;
use App\Models\CaborNomor;
use Illuminate\Http\Request;

class CaborNomorController extends Controller
{
    public function store(Request $request, Cabor $cabor)
    {
        $request->validate([
            'no_cabor' => 'required|string|max:100'
        ]);

        $cabor->nomors()->create([
            'no_cabor' => $request->no_cabor
        ]);

        return back()->with('success', 'Nomor cabor berhasil ditambahkan!');
    }

    public function edit(CaborNomor $nomor)
    {
        return view('admin.cabor.nomor.edit', compact('nomor'));
    }

    public function update(Request $request, CaborNomor $nomor)
    {
        $request->validate([
            'no_cabor' => 'required|string|max:100'
        ]);

        $nomor->update([
            'no_cabor' => $request->no_cabor
        ]);

        return redirect()
            ->route('admin.cabor.show', $nomor->cabor_id)
            ->with('success', 'Nomor cabor berhasil diperbarui!');
    }

    public function destroy(CaborNomor $nomor)
    {
        $nomor->delete();

        return back()->with('success', 'Nomor cabor berhasil dihapus!');
    }
}
