<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TenagaPendukung;
use App\Models\TenagaPendukungDokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth; 

class TenagaPendukungDokumenController extends Controller
{
    private function checkAccess($user, TenagaPendukung $tenaga)
    {
        if ($user->hasRole('pemprov')) {
            $pemprovId = intval(substr($user->kode_pemprov, -3));
            $isOwned = $tenaga->cabors()->where('pengurus_pbs_id', $pemprovId)->exists();
            if (!$isOwned) abort(403, 'Akses Ditolak. Anda tidak berhak mengelola dokumen tenaga pendukung ini.');
        } 
        elseif ($user->hasRole('cabor')) {
            $caborId = $user->kode_cabor;
            $isOwned = $tenaga->cabors()->where('cabors.id', $caborId)->exists();
            if (!$isOwned) abort(403, 'Akses Ditolak. Anda tidak berhak mengelola dokumen tenaga pendukung ini.');
        }
    }

    public function store(Request $request, TenagaPendukung $tenagaPendukung)
    {
        $this->checkAccess(Auth::user(), $tenagaPendukung);

        $validated = $request->validate([
            'tipe_dokumen'     => 'required|string',
            'nama_dokumen'     => 'required|string',
            'penyelenggara'    => 'required|string',
            'level'            => 'nullable|string',
            'nomor_dokumen'    => 'nullable|string',
            'tanggal_terbit'   => 'nullable|date',
            'tmt'              => 'nullable|date',
            'tanggal_berakhir' => 'nullable|date',
            'file_path'        => 'required|file|max:5120',
        ]);

        $path = $request->file('file_path')->store('tenaga-pendukung/dokumen', 'public');

        $validated['file_path'] = $path;
        $validated['tenaga_id'] = $tenagaPendukung->id;

        TenagaPendukungDokumen::create($validated);

        return redirect()
            ->back()
            ->with('success', 'Dokumen berhasil ditambahkan.');
    }

    public function update(Request $request, TenagaPendukung $tenagaPendukung, TenagaPendukungDokumen $dokumen)
    {
        if ($dokumen->tenaga_id != $tenagaPendukung->id) {
            abort(403, 'Data dokumen tidak valid.');
        }
        $this->checkAccess(Auth::user(), $tenagaPendukung);

        $validated = $request->validate([
            'tipe_dokumen'     => 'required|string',
            'nama_dokumen'     => 'required|string',
            'penyelenggara'    => 'required|string',
            'level'            => 'nullable|string',
            'nomor_dokumen'    => 'nullable|string',
            'tanggal_terbit'   => 'nullable|date',
            'tmt'              => 'nullable|date',
            'tanggal_berakhir' => 'nullable|date',
            'file_path'        => 'nullable|file|max:5120',
        ]);

        if ($request->hasFile('file_path')) {
            if ($dokumen->file_path && Storage::disk('public')->exists($dokumen->file_path)) {
                Storage::disk('public')->delete($dokumen->file_path);
            }
            $validated['file_path'] = $request->file('file_path')->store('tenaga-pendukung/dokumen', 'public');
        }

        $dokumen->update($validated);

        return redirect()
            ->back()
            ->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(TenagaPendukung $tenagaPendukung, TenagaPendukungDokumen $dokumen)
    {
        if ($dokumen->tenaga_id != $tenagaPendukung->id) {
            abort(403, 'Data dokumen tidak valid.');
        }
        
        $this->checkAccess(Auth::user(), $tenagaPendukung);

        if ($dokumen->file_path && Storage::disk('public')->exists($dokumen->file_path)) {
            Storage::disk('public')->delete($dokumen->file_path);
        }

        $dokumen->delete();

        return redirect()
            ->back()
            ->with('success', 'Dokumen berhasil dihapus.');
    }
}