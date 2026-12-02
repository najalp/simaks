<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TesFisikUmum;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class TesFisikUmumController extends Controller
{
    
    public function index(Request $request)
    {
        $q = trim($request->q ?? '');

        $kategori = TesFisikUmum::query()
            ->when($q, fn($q2) => $q2->where('nama_kategori', 'like', "%{$q}%"))
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        return redirect()->route('admin.tes.index', [
            'tab'  => 'fisik_umum',
            'show' => 'fisik_umum',
        ])->with([
            'kategori' => $kategori,
            'q'        => $q,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|min:3|max:255|unique:tes_fisik_umum,nama_kategori',
        ]);

        TesFisikUmum::create([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->route('admin.tes_fisik_umum.index')
            ->with('success', 'Kategori Tes Fisik Umum berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $kategori = TesFisikUmum::findOrFail($id);

        $request->validate([
            'nama_kategori' => 'required|string|min:3|max:255|unique:tes_fisik_umum,nama_kategori,' . $kategori->id,
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->route('admin.tes_fisik_umum.index')
            ->with('success', 'Kategori Tes Fisik Umum berhasil diperbarui!');
    }

    public function destroy($id)
    {
        try {

            $kategori = TesFisikUmum::findOrFail($id);
            $kategori->delete();

            return redirect()->route('admin.tes_fisik_umum.index')
                ->with('success', 'Kategori Tes Fisik Umum berhasil dihapus!');

        } catch (QueryException $e) {

            Log::error("Gagal menghapus Tes Fisik Umum ID $id: " . $e->getMessage());

            return back()->withErrors([
                'error' => 'Kategori ini tidak dapat dihapus karena masih terkait dengan data item tes.'
            ]);
        }
    }
}
