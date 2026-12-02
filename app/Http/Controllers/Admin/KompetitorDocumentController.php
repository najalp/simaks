<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kompetitor;
use App\Models\KompetitorDokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KompetitorDocumentController extends Controller
{
    public function store(Request $request, Kompetitor $kompetitor)
    {
        $request->validate([
            'jenis' => 'required|string',
            'jenis_lainnya' => 'nullable|string|max:255',
            'file' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:4096',
        ]);

        $jenis = $request->jenis === 'Lainnya'
            ? $request->jenis_lainnya
            : $request->jenis;

        $path = $request->file('file')->store('kompetitor-dokumen', 'public');

        KompetitorDokumen::create([
            'kompetitor_id' => $kompetitor->id,
            'jenis'         => $jenis,
            'file_path'     => $path,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Dokumen kompetitor berhasil ditambahkan');
    }

    public function update(Request $request, KompetitorDokumen $document)
    {
        $request->validate([
            'jenis' => 'required|string|max:255',
            'jenis_lainnya' => 'nullable|string|max:255',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:4096',
        ]);

        $jenisDokumen = $request->jenis === 'Lainnya'
            ? $request->jenis_lainnya
            : $request->jenis;

        if ($request->hasFile('file')) {

            if (!empty($document->file_path) && Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }

            $path = $request->file('file')->store('kompetitor-dokumen', 'public');

            $document->update([
                'jenis'     => $jenisDokumen,
                'file_path' => $path,
            ]);

        } else {

            $document->update([
                'jenis' => $jenisDokumen,
            ]);
        }

        return back()->with('success', 'Dokumen kompetitor berhasil diperbarui.');
    }

    public function destroy($documentId)
    {
        $document = KompetitorDokumen::findOrFail($documentId);

        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return back()->with('success', 'Dokumen kompetitor berhasil dihapus.');
    }
}
