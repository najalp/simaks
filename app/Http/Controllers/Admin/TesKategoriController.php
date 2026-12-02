<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TesKategori;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class TesKategoriController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->q ?? '');

        $kategori = TesKategori::query()
            ->when($q, fn($q2) => $q2->where('nama_kategori','like',"%{$q}%"))
            ->orderBy('id','asc')
            ->paginate(10)
            ->withQueryString();

        return redirect()->route('admin.tes.index', [
            'tab'  => 'umum',
            'show' => 'kategori',
        ])->with([
            'kategori' => $kategori,
            'q'        => $q,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|min:3|max:255|unique:tes_kategori,nama_kategori',
        ]);

        TesKategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->route('admin.tes_kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $kategori = TesKategori::findOrFail($id);

        $request->validate([
            'nama_kategori' => 'required|string|min:3|max:255|unique:tes_kategori,nama_kategori,' . $kategori->id,
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->route('admin.tes_kategori.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy($id)
    {
        try {
            $kategori = TesKategori::findOrFail($id);
            $kategori->delete();

            return redirect()->route('admin.tes_kategori.index')
                ->with('success', 'Kategori berhasil dihapus!');
        } catch (QueryException $e) {
            Log::error("Gagal menghapus kategori ID $id: " . $e->getMessage());
            return back()->withErrors(['error' => 'Kategori tidak dapat dihapus karena terkait dengan data lain.']);
        }
    }
}
