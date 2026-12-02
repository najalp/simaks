<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wasit;
use App\Models\WasitDokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class WasitDokumenController extends Controller
{

    public function index(Wasit $wasit)
    {
        return redirect()->route('admin.wasit.show', [
            'wasit' => $wasit->id,
            'tab'   => 'dokumen'
        ]);
    }

    public function store(Request $request, Wasit $wasit)
    {
        $request->validate([
            'tipe_dokumen'    => ['required', Rule::in(['sertifikat','lisensi','profesi','lainnya'])],
            'level'           => 'nullable|string|max:50',
            'nama_dokumen'    => 'required|string|max:255',
            'penyelenggara'   => 'required|string|max:150',
            'nomor_dokumen'   => 'nullable|string|max:100',
            'tanggal_terbit'  => 'nullable|date',
            'tmt'             => 'nullable|date',
            'tanggal_berakhir'=> 'nullable|date|after_or_equal:tanggal_terbit',
            'file_path'       => 'required|file|mimes:pdf,jpeg,jpg,png|max:5120',
        ]);

        DB::beginTransaction();

        try {
            $data = $request->only([
                'tipe_dokumen','level','nama_dokumen','penyelenggara',
                'nomor_dokumen','tanggal_terbit','tmt','tanggal_berakhir'
            ]);

            if ($request->hasFile('file_path')) {
                $data['file_path'] = $request->file('file_path')->store('wasit-dokumen', 'public');
            }

            $wasit->dokumen()->create($data);

            DB::commit();

            return redirect()->route('admin.wasit.show', [
                'wasit' => $wasit->id,
                'tab'   => 'dokumen'
            ])->with('success', 'Dokumen wasit berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('WasitDokumen STORE error: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan dokumen.');
        }
    }

    public function update(Request $request, Wasit $wasit, $id)
    {
        $dokumen = WasitDokumen::find($id);

        if (!$dokumen) {
            return back()->with('error', 'Data dokumen tidak ditemukan.');
        }

        if ((int)$dokumen->wasit_id !== (int)$wasit->id) {
            return back()->with('error', 'Akses ditolak. Dokumen ini bukan milik wasit tersebut.');
        }

        $request->validate([
            'tipe_dokumen'    => ['required', Rule::in(['sertifikat','lisensi','profesi','lainnya'])],
            'level'           => 'nullable|string|max:50',
            'nama_dokumen'    => 'required|string|max:255',
            'penyelenggara'   => 'required|string|max:150',
            'nomor_dokumen'   => 'nullable|string|max:100',
            'tanggal_terbit'  => 'nullable|date',
            'tmt'             => 'nullable|date',
            'tanggal_berakhir'=> 'nullable|date|after_or_equal:tanggal_terbit',
            'file_path'       => 'nullable|file|mimes:pdf,jpeg,jpg,png|max:5120',
        ]);

        DB::beginTransaction();

        try {
            $data = $request->only([
                'tipe_dokumen','level','nama_dokumen','penyelenggara',
                'nomor_dokumen','tanggal_terbit','tmt','tanggal_berakhir'
            ]);

            if ($request->hasFile('file_path')) {
                if ($dokumen->file_path && Storage::disk('public')->exists($dokumen->file_path)) {
                    Storage::disk('public')->delete($dokumen->file_path);
                }

                $data['file_path'] = $request->file('file_path')->store('wasit-dokumen', 'public');
            }

            $dokumen->update($data);

            DB::commit();

            return redirect()->route('admin.wasit.show', [
                'wasit' => $wasit->id,
                'tab'   => 'dokumen'
            ])->with('success', 'Dokumen wasit berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('WasitDokumen UPDATE error: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui dokumen.');
        }
    }

    public function destroy(Wasit $wasit, $id)
    {
        $dokumen = WasitDokumen::find($id);

        if (!$dokumen) {
            return back()->with('error', 'Dokumen tidak ditemukan atau sudah dihapus.');
        }

        if ((int)$dokumen->wasit_id !== (int)$wasit->id) {
            return back()->with('error', 'Akses ditolak. Dokumen ini bukan milik wasit tersebut.');
        }

        DB::beginTransaction();

        try {
            if ($dokumen->file_path && Storage::disk('public')->exists($dokumen->file_path)) {
                Storage::disk('public')->delete($dokumen->file_path);
            }

            $dokumen->delete();

            DB::commit();

            return redirect()->route('admin.wasit.show', [
                'wasit' => $wasit->id,
                'tab'   => 'dokumen'
            ])->with('success', 'Dokumen berhasil dihapus!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('WasitDokumen DELETE error: ' . $e->getMessage());

            return back()->with('error', 'Terjadi kesalahan saat menghapus dokumen.');
        }
    }
}
