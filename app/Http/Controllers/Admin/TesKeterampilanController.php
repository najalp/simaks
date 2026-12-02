<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TesKeterampilan;
use App\Models\Cabor;
use Illuminate\Http\Request;

class TesKeterampilanController extends Controller
{
    public function index(Request $request)
    {
        $cabors = Cabor::orderBy('nama_cabor')->get();

        $caborId = $request->cabor_id ?? $cabors->first()?->id;
        $gender  = $request->gender ?? 'putra';

        $keterampilan = TesKeterampilan::where('cabor_id', $caborId)
                        ->where('gender', $gender)
                        ->orderBy('nama_keterampilan')
                        ->get();

        return view('admin.tes.partials.keterampilan_index', compact(
            'cabors',
            'caborId',
            'gender',
            'keterampilan'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cabor_id'          => 'required|exists:cabors,id',
            'gender'            => 'required|in:putra,putri',
            'nama_keterampilan' => 'required|string|max:255',
            'satuan'            => 'nullable|string|max:50', 
        ]);

        TesKeterampilan::create([
            'cabor_id'          => $request->cabor_id,
            'gender'            => $request->gender,
            'nama_keterampilan' => $request->nama_keterampilan,
            'satuan'            => $request->satuan, 
        ]);

        return back()->with('success', 'Keterampilan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $keterampilan = TesKeterampilan::findOrFail($id);

        $request->validate([
            'gender'            => 'required|in:putra,putri',
            'nama_keterampilan' => 'required|string|max:255',
            'satuan'            => 'nullable|string|max:50', 
        ]);

        $keterampilan->update([
            'gender'            => $request->gender,
            'nama_keterampilan' => $request->nama_keterampilan,
            'satuan'            => $request->satuan, 
        ]);

        return back()->with('success', 'Keterampilan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $keterampilan = TesKeterampilan::findOrFail($id);
        $keterampilan->delete();

        return back()->with('success', 'Keterampilan berhasil dihapus.');
    }
}