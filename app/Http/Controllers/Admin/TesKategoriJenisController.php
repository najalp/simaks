<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TesKategori;
use App\Models\TesKategoriJenis;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class TesKategoriJenisController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->q ?? '');
        $kategori_id = $request->kategori_id;

        $current_kategori = null;
        if ($kategori_id) {
            $current_kategori = TesKategori::find($kategori_id);
        }

        $jenis_tes = TesKategoriJenis::with('kategori')
            ->when($kategori_id, function ($query) use ($kategori_id) {
                $query->where('tes_kategori_id', $kategori_id);
            })
            ->when($q, function ($query) use ($q) {
                $query->where(function($sub) use ($q) {
                    $sub->where('nama_jenis', 'like', "%{$q}%")
                        ->orWhereHas('kategori', function($k) use ($q) {
                            $k->where('nama_kategori', 'like', "%{$q}%");
                        });
                });
            })
            ->orderBy('tes_kategori_id', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        $list_kategori = TesKategori::orderBy('nama_kategori', 'asc')->get();

        return redirect()->route('admin.tes.index', [
            'tab' => 'umum',
            'show' => 'jenis',
            'kategori_id' => $kategori_id
        ])->with([
            'jenis_tes' => $jenis_tes,
            'list_kategori' => $list_kategori,
            'current_kategori' => $current_kategori,
            'q' => $q,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tes_kategori_id' => 'required|exists:tes_kategori,id',
            'nama_jenis' => 'required|min:2'
        ]);

        TesKategoriJenis::create($request->only('tes_kategori_id', 'nama_jenis'));

        return back()->with('success', 'Jenis tes berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tes_kategori_id' => 'required|exists:tes_kategori,id',
            'nama_jenis' => 'required|min:2'
        ]);

        TesKategoriJenis::findOrFail($id)->update($request->only('tes_kategori_id', 'nama_jenis'));

        return back()->with('success', 'Jenis tes berhasil diperbarui!');
    }

    public function destroy($id)
    {
        try {
            TesKategoriJenis::findOrFail($id)->delete();
            return back()->with('success', 'Jenis tes berhasil dihapus!');
        } catch (QueryException $e) {
            return back()->withErrors(['error' => 'Data tidak dapat dihapus karena masih digunakan.']);
        }
    }
}
