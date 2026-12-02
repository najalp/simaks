<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriCabor;
use App\Models\Cabor;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class KategoriCaborController extends Controller
{
    /**
     * Tampilkan daftar semua kategori cabor.
     */
    public function index()
    {
        $kategoriCabors = KategoriCabor::with('cabor')->latest()->paginate(10);
        return view('admin.kategori_cabor.index', compact('kategoriCabors'));
    }

    /**
     * Tampilkan form tambah kategori baru.
     */
    public function create()
    {
        $cabors = Cabor::all();
        return view('admin.kategori_cabor.create', compact('cabors'));
    }

    /**
     * Simpan data kategori baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cabor_id' => 'required|exists:cabors,id',
            'nama_kategori' => 'required|string|max:150',
        ]);

        try {
            $kategori = KategoriCabor::create($request->all());

            return redirect()
                ->route('admin.kategori-cabor.index')
                ->with('success', "
                    ✅ Kategori <strong>{$kategori->nama_kategori}</strong> berhasil ditambahkan!<br>
                    <small class='text-muted'>Cabor terkait: <b>{$kategori->cabor->nama_cabor}</b></small>
                ");
        } catch (QueryException $e) {
            Log::error('❌ Gagal menambah kategori: ' . $e->getMessage());
            return back()->withInput()->with('error', "
                Terjadi kesalahan saat menyimpan data.<br>
                <small class='text-muted'>Silakan coba lagi nanti.</small>
            ");
        }
    }

    /**
     * Tampilkan form edit kategori.
     */
    public function edit(KategoriCabor $kategoriCabor)
    {
        $cabors = Cabor::all();
        return view('admin.kategori_cabor.edit', compact('kategoriCabor', 'cabors'));
    }

    /**
     * Update data kategori cabor.
     */
    public function update(Request $request, KategoriCabor $kategoriCabor)
    {
        $request->validate([
            'cabor_id' => 'required|exists:cabors,id',
            'nama_kategori' => 'required|string|max:150',
        ]);

        try {
            $oldData = $kategoriCabor->getOriginal();
            $kategoriCabor->update($request->all());

            if ($kategoriCabor->wasChanged()) {
                return redirect()
                    ->route('admin.kategori-cabor.index')
                    ->with('success', "
                        ✏️ Data Kategori <strong>{$kategoriCabor->nama_kategori}</strong> berhasil diperbarui!<br>
                        <small class='text-muted'>Perubahan tersimpan di database.</small>
                    ");
            }

            return back()->with('warning', "
                Tidak ada perubahan yang dilakukan.<br>
                <small class='text-muted'>Coba ubah nama kategori atau cabornya.</small>
            ");
        } catch (QueryException $e) {
            Log::error('❌ Gagal update kategori: ' . $e->getMessage());
            return back()->with('error', "
                Terjadi kesalahan saat memperbarui data.<br>
                <small class='text-muted'>Silakan coba lagi nanti.</small>
            ");
        }
    }

    /**
     * Hapus kategori cabor dari database.
     */
    public function destroy(KategoriCabor $kategoriCabor)
    {
        try {
            $nama = $kategoriCabor->nama_kategori;
            $kategoriCabor->delete();

            return redirect()
                ->route('admin.kategori-cabor.index')
                ->with('success', "
                    🗑️ Kategori <strong>{$nama}</strong> berhasil dihapus!<br>
                    <small class='text-muted'>Data tidak dapat dipulihkan kembali.</small>
                ");
        } catch (QueryException $e) {
            Log::error('❌ Gagal hapus kategori: ' . $e->getMessage());
            return back()->with('error', "
                Data gagal dihapus.<br>
                <small class='text-muted'>Pastikan kategori ini tidak digunakan di tabel lain.</small>
            ");
        }
    }

    /**
     * Ambil kategori berdasarkan cabor (untuk AJAX dropdown).
     */
    public function getByCabor($caborId)
    {
        $kategori = KategoriCabor::where('cabor_id', $caborId)
            ->select('id', 'nama_kategori')
            ->orderBy('nama_kategori', 'asc')
            ->get();

        return response()->json($kategori);
    }
}
