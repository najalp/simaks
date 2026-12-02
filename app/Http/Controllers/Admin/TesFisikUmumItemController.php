<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TesFisikUmum;
use App\Models\TesFisikUmumItem;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class TesFisikUmumItemController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->q ?? '');
        $kategori_id = $request->fisik_umum_id;

        $kategori = TesFisikUmum::findOrFail($kategori_id);

        $items = TesFisikUmumItem::where('tes_fisik_umum_id', $kategori_id)
            ->when($q, function ($query) use ($q) {
                $query->where('nama_item', 'like', "%{$q}%");
            })
            ->orderBy('nama_item', 'asc')
            ->paginate(10)
            ->withQueryString();

        return redirect()->route('admin.tes.index', [
            'tab'  => 'fisik_umum',
            'show' => 'fisik_umum_item',
            'fisik_umum_id' => $kategori->id
        ])->with([
            'kategori' => $kategori,
            'items'    => $items,
            'q'        => $q,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tes_fisik_umum_id' => 'required|exists:tes_fisik_umum,id',
            'nama_item'         => 'required|string|min:2|max:255',
            'satuan'            => 'nullable|string|max:50', 
        ]);

        TesFisikUmumItem::create(
            $request->only('tes_fisik_umum_id', 'nama_item', 'satuan')
        );

        return back()->with('success', 'Item Tes Fisik Umum berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_item' => 'required|string|min:2|max:255',
            'satuan'    => 'nullable|string|max:50', 
        ]);

        TesFisikUmumItem::findOrFail($id)->update(
            $request->only('nama_item', 'satuan')
        );

        return back()->with('success', 'Item Tes Fisik Umum berhasil diperbarui!');
    }

    public function destroy($id)
    {
        try {

            TesFisikUmumItem::findOrFail($id)->delete();

            return back()->with('success', 'Item Tes Fisik Umum berhasil dihapus!');

        } catch (QueryException $e) {

            return back()->withErrors([
                'error' => 'Item tidak dapat dihapus karena masih digunakan pada data lain.'
            ]);
        }
    }
}