<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelatih;
use App\Models\PelatihDokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PelatihDokumenController extends Controller
{
    public function index(Pelatih $pelatih)
    {
        return redirect()->route('admin.pelatih.show', [
            'pelatih' => $pelatih->id, 
            'tab' => 'dokumen'
        ]);
    }

    public function store(Request $request, Pelatih $pelatih)
    {
        $request->validate([
            'tipe_dokumen'    => ['required', Rule::in(['sertifikat', 'lisensi', 'profesi', 'lainnya'])],
            'level'           => 'nullable|string|max:50',
            'nama_dokumen'    => 'required|string|max:255',
            'penyelenggara'   => 'required|string|max:150',
            'nomor_dokumen'   => 'nullable|string|max:100',
            'tanggal_terbit'  => 'nullable|date',
            'tmt'             => 'nullable|date',
            'tanggal_berakhir'=> 'nullable|date|after_or_equal:tanggal_terbit',
            'file_path'       => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', 
        ]);

        DB::beginTransaction();

        try {
            $data = $request->only([
                'tipe_dokumen', 'level', 'nama_dokumen', 'penyelenggara', 'nomor_dokumen',
                'tanggal_terbit', 'tmt', 'tanggal_berakhir'
            ]);

            if ($request->hasFile('file_path')) {
                $data['file_path'] = $request->file('file_path')->store('pelatih-dokumen', 'public');
            }
            
            $pelatih->dokumen()->create($data);

            DB::commit();

            return redirect()->route('admin.pelatih.show', [
                'pelatih' => $pelatih->id, 
                'tab' => 'dokumen'
            ])->with('success', 'Dokumen berhasil ditambahkan');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal menyimpan dokumen pelatih: ' . $e->getMessage());
            
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan dokumen.');
        }
    }

    public function update(Request $request, Pelatih $pelatih, $id) 
    {
        $dokumen = PelatihDokumen::find($id);

        if (!$dokumen) {
            return back()->with('error', 'Data dokumen tidak ditemukan.');
        }

        if ((int)$dokumen->pelatih_id !== (int)$pelatih->id) { 
            return back()->with('error', 'Akses ditolak. Dokumen ini bukan milik pelatih tersebut.');
        }
        
        $request->validate([
            'tipe_dokumen'    => ['required', Rule::in(['sertifikat', 'lisensi', 'profesi', 'lainnya'])],
            'level'           => 'nullable|string|max:50',
            'nama_dokumen'    => 'required|string|max:255',
            'penyelenggara'   => 'required|string|max:150',
            'nomor_dokumen'   => 'nullable|string|max:100',
            'tanggal_terbit'  => 'nullable|date',
            'tmt'             => 'nullable|date',
            'tanggal_berakhir'=> 'nullable|date|after_or_equal:tanggal_terbit',
            'file_path'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        DB::beginTransaction();

        try {
            $data = $request->only([
                'tipe_dokumen', 'level', 'nama_dokumen', 'penyelenggara', 'nomor_dokumen',
                'tanggal_terbit', 'tmt', 'tanggal_berakhir'
            ]);

            if ($request->hasFile('file_path')) {
                if ($dokumen->file_path && Storage::disk('public')->exists($dokumen->file_path)) {
                    Storage::disk('public')->delete($dokumen->file_path);
                }
                $data['file_path'] = $request->file('file_path')->store('pelatih-dokumen', 'public');
            }
            
            $dokumen->update($data); 

            DB::commit();

            return redirect()->route('admin.pelatih.show', [
                'pelatih' => $pelatih->id, 
                'tab' => 'dokumen'
            ])->with('success', 'Dokumen berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal update dokumen pelatih: ' . $e->getMessage());
            
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui dokumen.');
        }
    }

    public function destroy(Pelatih $pelatih, $id) 
    {
        $dokumen = PelatihDokumen::find($id);

        if (!$dokumen) {
            return back()->with('error', 'Data dokumen tidak ditemukan atau sudah dihapus.');
        }

        if ((int)$dokumen->pelatih_id !== (int)$pelatih->id) { 
            return back()->with('error', 'Akses ditolak. Dokumen ini bukan milik pelatih tersebut.');
        }

        DB::beginTransaction();

        try {
            if ($dokumen->file_path && Storage::disk('public')->exists($dokumen->file_path)) {
                Storage::disk('public')->delete($dokumen->file_path);
            }

            $dokumen->delete();

            DB::commit();

            return redirect()->route('admin.pelatih.show', [
                'pelatih' => $pelatih->id, 
                'tab' => 'dokumen'
            ])->with('success', 'Dokumen berhasil dihapus');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal hapus dokumen pelatih: ' . $e->getMessage());
            
            return back()->with('error', 'Terjadi kesalahan saat menghapus dokumen.');
        }
    }
}