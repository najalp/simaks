<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AtletKategori;

class AtletKategoriController extends Controller
{
    public function index()
    {
        $kategori = AtletKategori::orderBy('nama_kategori')->get();
        return view('admin.tes.partials.kategori_atlet_index', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:150|unique:atlet_kategoris,nama_kategori',
        ], [
            'nama_kategori.required' => 'Nama Kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama Kategori ini sudah ada di sistem.'
        ]);

        AtletKategori::create(['nama_kategori' => $request->nama_kategori]);
        return back()->with('success', 'Kategori Atlet berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $kategori = AtletKategori::findOrFail($id);
        $request->validate([
            'nama_kategori' => 'required|string|max:150|unique:atlet_kategoris,nama_kategori,' . $id,
        ], [
            'nama_kategori.required' => 'Nama Kategori wajib diisi.'
        ]);

        $kategori->update(['nama_kategori' => $request->nama_kategori]);
        return back()->with('success', 'Kategori Atlet berhasil diperbarui!');
    }
}