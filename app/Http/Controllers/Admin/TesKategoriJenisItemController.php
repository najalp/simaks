<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TesKategoriJenis;
use App\Models\TesKategoriJenisItem;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class TesKategoriJenisItemController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->q ?? '');
        $jenis_id = $request->jenis_id;

        $current_jenis = $jenis_id ? TesKategoriJenis::find($jenis_id) : null;

        $items = TesKategoriJenisItem::with('jenisTes')
            ->when($jenis_id, fn($q2) => $q2->where('tes_kategori_jenis_id', $jenis_id))
            ->when($q, fn($q2) => $q2->where('nama_item','like',"%{$q}%"))
            ->orderBy('id','asc')
            ->paginate(10)
            ->withQueryString();

        $list_jenis = TesKategoriJenis::orderBy('nama_jenis','asc')->get();

        return redirect()->route('admin.tes.index', [
            'tab'  => 'umum',
            'show' => 'item',
            'jenis_id' => $jenis_id
        ])->with([
            'items'        => $items,
            'current_jenis'=> $current_jenis,
            'list_jenis'   => $list_jenis,
            'q'            => $q
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'tes_kategori_jenis_id' => 'required|exists:tes_kategori_jenis,id',
            'nama_item' => 'required|min:2'
        ]);

        TesKategoriJenisItem::create($request->only('tes_kategori_jenis_id', 'nama_item'));

        return back()->with('success', 'Item tes berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tes_kategori_jenis_id' => 'required|exists:tes_kategori_jenis,id',
            'nama_item' => 'required|min:2'
        ]);

        TesKategoriJenisItem::findOrFail($id)->update($request->only('tes_kategori_jenis_id', 'nama_item'));

        return back()->with('success', 'Item tes berhasil diperbarui!');
    }

    public function destroy($id)
    {
        try {
            TesKategoriJenisItem::findOrFail($id)->delete();
            return back()->with('success', 'Item tes berhasil dihapus!');
        } catch (QueryException $e) {
            return back()->withErrors(['error' => 'Item tes tidak dapat dihapus karena masih terkait data lain.']);
        }
    }
}
