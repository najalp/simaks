<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\Models\Atlet;
use App\Models\Pelatih;
use App\Models\TesKesehatan;
use App\Models\TesKesehatanItem;
use App\Models\AtletTesKesehatan;
use App\Models\AtletTesKesehatanDetail;

class AtletKesehatanController extends Controller
{
    private function checkOwnership($atlet) {
        $user = Auth::user();
        if($user->hasRole('atlet')) abort(403);
        if($user->hasRole('pelatih')) {
            $pelatih = Pelatih::where('user_id', $user->id)->first();
            if(!$pelatih || !$atlet->pelatihs->contains('id', $pelatih->id)) abort(403);
        }
    }

    public function storePeriode(Request $request, Atlet $atlet) {
        $this->checkOwnership($atlet);
        $request->validate(['tanggal_tes' => 'required|date'], ['tanggal_tes.required' => 'Tanggal pemeriksaan wajib diisi.']);
        AtletTesKesehatan::create(['atlet_id' => $atlet->id, 'tanggal_tes' => $request->tanggal_tes, 'pemeriksa' => $request->pemeriksa, 'catatan' => $request->catatan]);
        return redirect()->route('admin.atlet.edit', ['atlet' => $atlet->id, 'tab' => 'kesehatan'])->with('success', 'Periode dibuat.');
    }

    public function showPeriode(Atlet $atlet, AtletTesKesehatan $periode) {
        $kategori = TesKesehatan::with('items')->orderBy('nama_kategori')->get();
        $existing = AtletTesKesehatanDetail::where('atlet_tes_kesehatan_id', $periode->id)->get()->keyBy('tes_kesehatan_item_id');
        return view('admin.atlet.kesehatan.periode_show', compact('atlet', 'periode', 'kategori', 'existing'));
    }

    public function storeNilai(Atlet $atlet, AtletTesKesehatan $periode, Request $request) {
        $this->checkOwnership($atlet);
        DB::beginTransaction();
        try {
            $periode->update(['rekomendasi' => $request->input('rekomendasi'), 'anjuran' => $request->input('anjuran')]);
            $values = $request->input('values', []);
            foreach ($values as $itemId => $data) {
                $item = TesKesehatanItem::find($itemId); if (!$item) continue;
                $exist = AtletTesKesehatanDetail::where('atlet_tes_kesehatan_id', $periode->id)->where('tes_kesehatan_item_id', $itemId)->first();
                $hasil = $data['hasil'] ?? null; $catatan = $data['catatan'] ?? null;
                if ($exist) $exist->update(['hasil' => $hasil, 'catatan' => $catatan]);
                elseif ($hasil !== null || $catatan !== null) AtletTesKesehatanDetail::create(['atlet_tes_kesehatan_id' => $periode->id, 'tes_kesehatan_item_id' => $itemId, 'hasil' => $hasil, 'catatan' => $catatan]);
            }
            DB::commit();
            return back()->with('success', 'Hasil kesehatan disimpan.');
        } catch (\Exception $e) { DB::rollBack(); return back()->with('error', 'Gagal menyimpan.'); }
    }

    public function destroyPeriode(Atlet $atlet, AtletTesKesehatan $periode) {
        $this->checkOwnership($atlet);
        $periode->delete(); 
        return redirect()->route('admin.atlet.edit', ['atlet' => $atlet->id, 'tab' => 'kesehatan'])->with('success', 'Riwayat dihapus.');
    }
}