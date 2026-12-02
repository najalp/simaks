<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaborNomor;
use App\Models\CaborSpesialis;
use Illuminate\Http\Request;

class CaborSpesialisController extends Controller
{
    public function store(Request $request, CaborNomor $nomor)
    {
        $request->validate([
            'spesialis' => 'required|string|max:100'
        ]);

        $nomor->spesialis()->create([
            'spesialis' => $request->spesialis
        ]);

        return back()->with('success', 'Spesialis berhasil ditambahkan!');
    }

    public function edit(CaborSpesialis $spesialis)
    {
        return view('admin.cabor.spesialis.edit', compact('spesialis'));
    }

    public function update(Request $request, CaborSpesialis $spesialis)
    {
        $request->validate([
            'spesialis' => 'required|string|max:100'
        ]);

        $spesialis->update([
            'spesialis' => $request->spesialis
        ]);

        return redirect()
            ->route('admin.cabor.show', $spesialis->nomor->cabor_id)
            ->with('success', 'Spesialis berhasil diperbarui!');
    }

    public function destroy(CaborSpesialis $spesialis)
    {
        $spesialis->delete();

        return back()->with('success', 'Spesialis berhasil dihapus!');
    }
}
