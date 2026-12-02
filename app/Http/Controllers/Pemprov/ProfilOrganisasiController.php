<?php

namespace App\Http\Controllers\Pemprov;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\PengurusPb;
use App\Models\Wilayah; // <--- KITA GUNAKAN MODEL INI

class ProfilOrganisasiController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        
        // 1. Ambil Data Pengurus milik User yang Login
        $pengurusPb = PengurusPb::where('email_resmi', $user->email)->firstOrFail();

        // 2. Siapkan Data Wilayah Menggunakan Model Wilayah
        
        // A. Provinsi (Kode 2 digit)
        $provinces = Wilayah::whereRaw('LENGTH(kode) = 2')
                            ->orderBy('nama', 'asc')
                            ->get();
        
        // B. Kabupaten (Kode 5 digit, diawali kode provinsi terpilih)
        $regencies = [];
        if ($pengurusPb->province_id) {
            $regencies = Wilayah::where('kode', 'like', $pengurusPb->province_id . '.%')
                                ->whereRaw('LENGTH(kode) = 5')
                                ->orderBy('nama', 'asc')
                                ->get();
        }

        // C. Kecamatan (Kode 8 digit, diawali kode kabupaten terpilih)
        $districts = [];
        if ($pengurusPb->regency_id) {
            $districts = Wilayah::where('kode', 'like', $pengurusPb->regency_id . '.%')
                                ->whereRaw('LENGTH(kode) = 8')
                                ->orderBy('nama', 'asc')
                                ->get();
        }

        // D. Desa/Kelurahan (Kode > 8 digit, diawali kode kecamatan terpilih)
        $villages = [];
        if ($pengurusPb->district_id) {
            $villages = Wilayah::where('kode', 'like', $pengurusPb->district_id . '.%')
                               ->whereRaw('LENGTH(kode) > 8')
                               ->orderBy('nama', 'asc')
                               ->get();
        }

        // 3. Tampilkan View
        return view('pemprov.profil_edit', compact('pengurusPb', 'provinces', 'regencies', 'districts', 'villages'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $pengurusPb = PengurusPb::where('email_resmi', $user->email)->firstOrFail();

        // Validasi
        $request->validate([
            'nama_singkat' => 'required|string|max:50',
            'nama_lengkap' => 'required|string|max:255',
            'email_resmi' => 'required|email|unique:pengurus_pbs,email_resmi,' . $pengurusPb->id,
            // Validasi wilayah (opsional, sesuaikan kebutuhan)
            'province_id' => 'nullable|string',
            'regency_id'  => 'nullable|string',
            'district_id' => 'nullable|string',
            'village_id'  => 'nullable|string',
            'alamat_sekretariat' => 'nullable|string',
            'nomor_kontak' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'file_sk' => 'nullable|mimes:pdf|max:5120',
        ]);

        $data = $request->except(['logo', 'file_sk']);

        // Upload Logo
        if ($request->hasFile('logo')) {
            if ($pengurusPb->logo) Storage::disk('public')->delete($pengurusPb->logo);
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        // Upload SK
        if ($request->hasFile('file_sk')) {
            if ($pengurusPb->file_sk) Storage::disk('public')->delete($pengurusPb->file_sk);
            $data['file_sk'] = $request->file('file_sk')->store('sk_files', 'public');
        }

        $pengurusPb->update($data);

        return redirect()->route('admin.pemprov.dashboard')->with('success', 'Profil Organisasi berhasil diperbarui!');
    }
}