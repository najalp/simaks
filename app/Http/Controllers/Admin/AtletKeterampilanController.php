<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Atlet;
use App\Models\Pelatih;
use App\Models\AtletKeterampilanPeriode;
use App\Models\AtletHasilKeterampilan;
use App\Models\AtletKeterampilanDokumen;
use App\Models\TesKeterampilan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; 
use Illuminate\Support\Facades\Auth;

class AtletKeterampilanController extends Controller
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
        $request->validate(['tanggal_tes' => 'required|date'], ['tanggal_tes.required' => 'Tanggal Tes Keterampilan wajib diisi.']);
        $caborId = $atlet->cabors->first()->id ?? $atlet->cabor_id ?? null;
        if (!$caborId) return back()->with('error', 'Atlet belum memiliki Cabang Olahraga.');
        AtletKeterampilanPeriode::create(['atlet_id' => $atlet->id, 'cabor_id' => $caborId, 'tanggal_tes' => $request->tanggal_tes, 'catatan' => $request->catatan]);
        return redirect()->route('admin.atlet.show', ['atlet' => $atlet->id, 'tab' => 'keterampilan'])->with('success', 'Periode dibuat.');
    }

    public function showPeriode(Atlet $atlet, $periodeId) {
        $periode = AtletKeterampilanPeriode::with(['cabor', 'dokumen'])->where('atlet_id', $atlet->id)->findOrFail($periodeId);
        $itemsKeterampilan = TesKeterampilan::where('cabor_id', $periode->cabor_id)->where('gender', strtolower($atlet->gender))->orderBy('nama_keterampilan', 'asc')->get();
        $hasilExist = AtletHasilKeterampilan::where('periode_id', $periode->id)->get()->keyBy('item_id');
        return view('admin.atlet.keterampilan.periode_show', compact('atlet', 'periode', 'itemsKeterampilan', 'hasilExist'));
    }

    public function storeNilai(Request $request, Atlet $atlet, $periodeId) {
        $this->checkOwnership($atlet);
        $periode = AtletKeterampilanPeriode::where('atlet_id', $atlet->id)->findOrFail($periodeId);
        foreach ($request->input('values', []) as $itemId => $data) {
            $nilaiInput = $data['value'] ?? null;
            if ($nilaiInput !== null && $nilaiInput !== '') AtletHasilKeterampilan::updateOrCreate(['periode_id' => $periode->id, 'atlet_id' => $atlet->id, 'item_id' => $itemId], ['nilai' => $nilaiInput, 'satuan' => $data['satuan'] ?? null, 'catatan' => $data['catatan'] ?? null]);
            else AtletHasilKeterampilan::where('periode_id', $periode->id)->where('item_id', $itemId)->delete();
        }
        return redirect()->route('admin.atlet.edit', $atlet->id)->with(['success' => 'Nilai tes Keterampilan disimpan.', 'tab' => 'keterampilan']);
    }

    public function uploadDokumen(Request $request, Atlet $atlet, $periodeId) {
        $this->checkOwnership($atlet);
        $request->validate(['dokumen' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', 'keterangan' => 'required|string'], ['dokumen.required' => 'File wajib.', 'keterangan.required' => 'Keterangan wajib.']);
        if ($request->hasFile('dokumen')) {
            $file = $request->file('dokumen'); $path = $file->store('atlet-keterampilan-dokumen', 'public');
            AtletKeterampilanDokumen::create(['periode_id' => $periodeId, 'atlet_id' => $atlet->id, 'nama_file' => $file->getClientOriginalName(), 'file_path' => $path, 'keterangan' => $request->keterangan]);
        }
        return back()->with('success', 'Dokumen diunggah.');
    }

    public function destroyDokumen(Atlet $atlet, $periodeId, $id) {
        $this->checkOwnership($atlet);
        $doc = AtletKeterampilanDokumen::where('periode_id', $periodeId)->findOrFail($id);
        if($doc->file_path && Storage::disk('public')->exists($doc->file_path)) Storage::disk('public')->delete($doc->file_path);
        $doc->delete();
        return back()->with('success', 'Dokumen dihapus.');
    }

    public function updatePeriode(Request $request, $atletId, $periodeId) {
        $atlet = Atlet::findOrFail($atletId); $this->checkOwnership($atlet);
        $request->validate(['tanggal_tes' => 'required|date']);
        AtletKeterampilanPeriode::where('atlet_id', $atletId)->findOrFail($periodeId)->update($request->only(['tanggal_tes', 'catatan']));
        return redirect()->route('admin.atlet.edit', $atletId)->with(['success' => 'Periode diperbarui.', 'tab' => 'keterampilan']);
    }

    public function destroyPeriode(Atlet $atlet, $periodeId) {
        $this->checkOwnership($atlet);
        $periode = AtletKeterampilanPeriode::where('atlet_id', $atlet->id)->findOrFail($periodeId);
        foreach(AtletKeterampilanDokumen::where('periode_id', $periode->id)->get() as $dok) {
            if($dok->file_path && Storage::disk('public')->exists($dok->file_path)) Storage::disk('public')->delete($dok->file_path);
        }
        $periode->delete();
        return redirect()->route('admin.atlet.edit', $atlet->id)->with(['success' => 'Periode dihapus.', 'tab' => 'keterampilan']);
    }
}