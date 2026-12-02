<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Atlet;
use App\Models\Pelatih;
use App\Models\AtletDokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AtletDocumentController extends Controller
{
    private function checkOwnership($atlet) {
        $user = Auth::user();
        if($user->hasRole('atlet') && $atlet->user_id != $user->id) abort(403);
        if($user->hasRole('pelatih')) {
            $pelatih = Pelatih::where('user_id', $user->id)->first();
            if(!$pelatih || !$atlet->pelatihs->contains('id', $pelatih->id)) abort(403);
        }
    }

    public function store(Request $request, Atlet $atlet)
    {
        $this->checkOwnership($atlet);

        $request->validate([
            'jenis' => 'required|string',
            'jenis_lainnya' => 'nullable|string|max:255',
            'file' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:4096',
        ], ['jenis.required' => 'Jenis dokumen wajib diisi.', 'file.required' => 'File wajib diupload.']);

        $jenis = $request->jenis === 'Lainnya' ? $request->jenis_lainnya : $request->jenis;
        $path = $request->file('file')->store('atlet-dokumen', 'public');

        AtletDokumen::create(['atlet_id' => $atlet->id, 'jenis' => $jenis, 'file_path' => $path]);
        return redirect()->back()->with('success', 'Dokumen berhasil ditambahkan')->with('tab', 'documents');
    }

    public function update(Request $request, AtletDokumen $document)
    {
        $atlet = Atlet::findOrFail($document->atlet_id);
        $this->checkOwnership($atlet);

        $request->validate([
            'jenis' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ], ['jenis.required' => 'Jenis wajib diisi.']);

        $jenisDokumen = $request->jenis === 'Lainnya' ? $request->jenis_lainnya : $request->jenis;

        if ($request->hasFile('file')) {
            if ($document->file_path && Storage::disk('public')->exists($document->file_path)) Storage::disk('public')->delete($document->file_path);
            $path = $request->file('file')->store('atlet-dokumen', 'public');
            $document->update(['jenis' => $jenisDokumen, 'file_path' => $path]);
        } else {
            $document->update(['jenis' => $jenisDokumen]);
        }

        return back()->with('success', 'Dokumen berhasil diperbarui.')->with('tab', 'documents');
    }
        
    public function destroy($documentId)
    {
        $document = AtletDokumen::findOrFail($documentId);
        $atlet = Atlet::findOrFail($document->atlet_id);
        $this->checkOwnership($atlet);

        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) Storage::disk('public')->delete($document->file_path);
        $document->delete();
        return back()->with('success', 'Dokumen berhasil dihapus.')->with('tab', 'documents');
    }
}