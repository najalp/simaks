<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelatih;
use App\Models\Atlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelatihDashboardController extends Controller
{
    public function index()
    {
        $pelatih = Pelatih::where('user_id', Auth::id())->firstOrFail();
        $jumlahAtlet = Atlet::where('cabor_id', $pelatih->cabor_id)->count();
        $jumlahDokumen = $pelatih->dokumen()->count();
        $sertifikasiAktif = $pelatih->dokumen()
            ->where('tipe_dokumen', 'sertifikasi')
            ->where('tanggal_berakhir', '>=', now())
            ->count();
        
        return view('admin.pelatih.dashboard', compact('pelatih', 'jumlahAtlet', 'jumlahDokumen', 'sertifikasiAktif'));
    }

    public function profile()
    {
        $pelatih = Pelatih::where('user_id', Auth::id())->firstOrFail();
        return view('admin.pelatih.profile', compact('pelatih'));
    }

    public function dokumen()
    {
        $pelatih = Pelatih::where('user_id', Auth::id())->firstOrFail();
        $dokumen = $pelatih->dokumen()->orderBy('tanggal_terbit', 'desc')->get();
        
        return view('admin.pelatih.dokumen', compact('pelatih', 'dokumen'));
    }

    public function akun()
    {
        $pelatih = Pelatih::where('user_id', Auth::id())->firstOrFail();
        return view('admin.pelatih.akun', compact('pelatih'));
    }

    public function atlet()
    {
        $pelatih = Pelatih::where('user_id', Auth::id())->firstOrFail();
        $atlet = Atlet::where('cabor_id', $pelatih->cabor_id)
            ->with(['user', 'cabor'])
            ->paginate(10);
        
        return view('admin.pelatih.atlet', compact('pelatih', 'atlet'));
    }

    public function updateProfile(Request $request)
    {
        $pelatih = Pelatih::where('user_id', Auth::id())->firstOrFail();
        
        $validated = $request->validate([
            'nomor_hp' => 'required|string|max:15',
            'alamat_detail' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($pelatih->foto && \Storage::exists('public/' . $pelatih->foto)) {
                \Storage::delete('public/' . $pelatih->foto);
            }
            
            $validated['foto'] = $request->file('foto')->store('pelatih/foto', 'public');
        }

        $pelatih->update($validated);

        return redirect()->route('pelatih.profile')->with('success', 'Profile berhasil diupdate!');
    }

    public function updateAkun(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        
        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }
        
        $user->save();

        return redirect()->route('pelatih.akun')->with('success', 'Akun berhasil diupdate!');
    }
}