<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NomorCabor;
use App\Models\KategoriCabor;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class NomorCaborController extends Controller
{
   
    public function index()
    {
        $nomorCabors = NomorCabor::with('kategori.cabor')->latest()->paginate(10);
        return view('admin.nomor_cabor.index', compact('nomorCabors'));
    }

    public function create()
    {
        $kategoriCabors = KategoriCabor::with('cabor')->get();
        return view('admin.nomor_cabor.create', compact('kategoriCabors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori_cabors,id',
            'nama_nomor'  => 'required|string|max:150',
            'keterangan'  => 'nullable|string|max:500',
        ]);

        try {
            $nomor = NomorCabor::create($request->all());

            return redirect()
                ->route('admin.nomor-cabor.index')
                ->with('success', "
                    Nomor Cabor <strong>{$nomor->nama_nomor}</strong> berhasil ditambahkan!<br>
                    <small class='text-muted'>Kategori: <b>{$nomor->kategori->nama_kategori}</b> — Cabor: <b>{$nomor->kategori->cabor->nama_cabor}</b></small>
                ");
        } catch (QueryException $e) {
            Log::error('❌ Gagal menambah nomor cabor: ' . $e->getMessage());
            return back()->withInput()->with('error', "
                Terjadi kesalahan saat menyimpan data.<br>
                <small class='text-muted'>Silakan coba lagi nanti.</small>
            ");
        }
    }

    public function edit(NomorCabor $nomorCabor)
    {
        $kategoriCabors = KategoriCabor::with('cabor')->get();
        return view('admin.nomor_cabor.edit', compact('nomorCabor', 'kategoriCabors'));
    }

    public function update(Request $request, NomorCabor $nomorCabor)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori_cabors,id',
            'nama_nomor'  => 'required|string|max:150',
            'keterangan'  => 'nullable|string|max:500',
        ]);

        try {
            $nomorCabor->update($request->all());

            if ($nomorCabor->wasChanged()) {
                return redirect()
                    ->route('admin.nomor-cabor.index')
                    ->with('success', "
                        ✏️ Nomor Cabor <strong>{$nomorCabor->nama_nomor}</strong> berhasil diperbarui!<br>
                        <small class='text-muted'>Perubahan tersimpan ke database.</small>
                    ");
            }

            return back()->with('warning', "
                Tidak ada perubahan yang dilakukan.<br>
                <small class='text-muted'>Coba ubah nama atau keterangan sebelum menyimpan.</small>
            ");
        } catch (QueryException $e) {
            Log::error('❌ Gagal update nomor cabor: ' . $e->getMessage());
            return back()->with('error', "
                Terjadi kesalahan saat memperbarui data.<br>
                <small class='text-muted'>Silakan coba lagi nanti.</small>
            ");
        }
    }

    public function destroy(NomorCabor $nomorCabor)
    {
        try {
            $nama = $nomorCabor->nama_nomor;
            $nomorCabor->delete();

            return redirect()
                ->route('admin.nomor-cabor.index')
                ->with('success', "
                    🗑️ Nomor Cabor <strong>{$nama}</strong> berhasil dihapus!<br>
                    <small class='text-muted'>Data tidak dapat dipulihkan kembali.</small>
                ");
        } catch (QueryException $e) {
            Log::error('❌ Gagal hapus nomor cabor: ' . $e->getMessage());
            return back()->with('error', "
                Data gagal dihapus.<br>
                <small class='text-muted'>Pastikan nomor ini tidak digunakan di tabel lain.</small>
            ");
        }
    }
        
    public function getByKategori($kategoriId)
    {
        $nomorCabors = NomorCabor::where('kategori_id', $kategoriId)
            ->orderBy('nama_nomor')
            ->get(['id', 'nama_nomor']);

        return response()->json($nomorCabors);
    }

}
