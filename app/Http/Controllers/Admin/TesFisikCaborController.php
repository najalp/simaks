<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TesFisikCabor;
use App\Models\Cabor;
use Illuminate\Http\Request;

class TesFisikCaborController extends Controller
{
    public function index(Request $request)
    {
        $cabors = Cabor::orderBy('nama_cabor')->get();

        $caborId = $request->cabor_id ?? $cabors->first()?->id;
        $gender  = $request->gender ?? 'putra';

        $fisikCabor = TesFisikCabor::where('cabor_id', $caborId)
                        ->where('gender', $gender)
                        ->orderBy('nama_fisik')
                        ->get();

        return view('admin.tes.partials.fisik_cabor_index', compact(
            'cabors',
            'caborId',
            'gender',
            'fisikCabor'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cabor_id'   => 'required|exists:cabors,id',
            'gender'     => 'required|in:putra,putri',
            'nama_fisik' => 'required|string|max:255',
            'satuan'     => 'nullable|string|max:50', 
        ]);

        TesFisikCabor::create([
            'cabor_id'   => $request->cabor_id,
            'gender'     => $request->gender,
            'nama_fisik' => $request->nama_fisik,
            'satuan'     => $request->satuan, 
        ]);

        return back()->with('success', 'Tes fisik cabor berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $fisik = TesFisikCabor::findOrFail($id);

        $request->validate([
            'gender'     => 'required|in:putra,putri',
            'nama_fisik' => 'required|string|max:255',
            'satuan'     => 'nullable|string|max:50', 
        ]);

        $fisik->update([
            'gender'     => $request->gender,
            'nama_fisik' => $request->nama_fisik,
            'satuan'     => $request->satuan, 
        ]);

        return back()->with('success', 'Tes fisik cabor berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $fisik = TesFisikCabor::findOrFail($id);
        $fisik->delete();

        return back()->with('success', 'Tes fisik cabor berhasil dihapus.');
    }
}