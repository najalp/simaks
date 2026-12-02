<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Atlet;
use App\Models\Pelatih;
use App\Models\TesFisikCabor; 
use App\Models\AtletTesPeriode;
use App\Models\AtletHasilTes;
use App\Models\AtletTesDokumen;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AtletHasilTesController extends Controller
{
    private function checkOwnership($atlet) {
        $user = Auth::user();
        if($user->hasRole('atlet')) abort(403);
        if($user->hasRole('pelatih')) {
            $pelatih = Pelatih::where('user_id', $user->id)->first();
            if(!$pelatih || !$atlet->pelatihs->contains('id', $pelatih->id)) abort(403);
        }
    }

    public function index(Atlet $atlet) {
        $periodes = AtletTesPeriode::where('atlet_id', $atlet->id)->orderByDesc('tanggal_tes')->paginate(12);
        return view('admin.atlet.hasiltes.index', compact('atlet','periodes'));
    }

    public function storePeriode(Atlet $atlet, Request $request) {
        $this->checkOwnership($atlet);
        $request->validate(['tanggal_tes' => 'required|date'], ['tanggal_tes.required' => 'Tanggal Tes Cabor wajib diisi.']);
        $caborPertama = $atlet->cabors->first();
        if (!$caborPertama) return back()->with('error', 'Gagal! Atlet ini belum memiliki Cabang Olahraga.');
        AtletTesPeriode::create(['atlet_id' => $atlet->id, 'tanggal_tes' => $request->tanggal_tes, 'catatan' => $request->catatan, 'cabor_id' => $caborPertama->id]);
        return redirect()->route('admin.atlet.show', ['atlet' => $atlet->id, 'tab' => 'kecabangan'])->with('success', 'Periode dibuat.');
    }

    public function showPeriode(Atlet $atlet, AtletTesPeriode $periode) {
        $itemsFisikCabor = TesFisikCabor::where('cabor_id', $periode->cabor_id)->where('gender', $atlet->gender)->orderBy('nama_fisik')->get();
        $existing = AtletHasilTes::where('periode_id', $periode->id)->get()->keyBy('item_id');
        $dokumen = AtletTesDokumen::where('periode_id', $periode->id)->get();
        return view('admin.atlet.hasiltes.periode_show', compact('atlet', 'periode', 'itemsFisikCabor', 'existing', 'dokumen'));
    }

    public function storeNilai(Atlet $atlet, AtletTesPeriode $periode, Request $request) {
        $this->checkOwnership($atlet);
        $values = $request->input('values', []);
        DB::beginTransaction();
        try {
            foreach($values as $itemId => $data) {
                $nilaiInput = $data['value'] ?? null;
                $satuanInput = $data['satuan'] ?? null;
                $catatanInput = $data['catatan'] ?? null;
                if ($nilaiInput === null && $satuanInput === null && $catatanInput === null) continue;
                $nilaiFinal = $nilaiInput !== null ? str_replace(',', '.', $nilaiInput) : null;
                AtletHasilTes::updateOrCreate(
                    ['periode_id' => $periode->id, 'item_id' => $itemId],
                    ['atlet_id' => $atlet->id, 'nilai' => $nilaiFinal, 'satuan' => $satuanInput, 'catatan' => $catatanInput, 'tipe_nilai' => 'text']
                );
            }
            DB::commit();
            return back()->with('success', 'Nilai Tes Fisik Kecabangan disimpan.');
        } catch(\Exception $e) { DB::rollBack(); return back()->with('error', 'Gagal menyimpan nilai.'); }
    }

    public function uploadDokumen(Atlet $atlet, AtletTesPeriode $periode, Request $request) {
        $this->checkOwnership($atlet);
        $request->validate(['dokumen' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', 'keterangan' => 'required|string|max:255'], ['dokumen.required' => 'File wajib dilampirkan.', 'keterangan.required' => 'Keterangan wajib.']);
        $path = $request->file('dokumen')->store('atlet/tes-dokumen', 'public');
        AtletTesDokumen::create(['periode_id' => $periode->id, 'atlet_id' => $atlet->id, 'nama_file' => $request->file('dokumen')->getClientOriginalName(), 'file_path' => $path, 'keterangan' => $request->keterangan]);
        return back()->with('success','Dokumen diunggah.');
    }

    public function destroyDokumen(Atlet $atlet, AtletTesPeriode $periode, $id) {
        $this->checkOwnership($atlet);
        $dok = AtletTesDokumen::where('periode_id',$periode->id)->where('id',$id)->firstOrFail();
        if($dok->file_path && Storage::disk('public')->exists($dok->file_path)) Storage::disk('public')->delete($dok->file_path);
        $dok->delete();
        return back()->with('success','Dokumen dihapus.');
    }

    public function updatePeriode(Request $request, $atletId, $periodeId) {
        $atlet = Atlet::findOrFail($atletId); $this->checkOwnership($atlet);
        $request->validate(['tanggal_tes' => 'required|date'], ['tanggal_tes.required' => 'Tanggal Tes wajib diisi.']);
        AtletTesPeriode::findOrFail($periodeId)->update($request->only(['tanggal_tes', 'catatan']));
        return redirect()->route('admin.atlet.edit', $atletId)->with(['success' => 'Data diperbarui.', 'tab' => 'kecabangan']);
    }

    public function destroyPeriode(Atlet $atlet, AtletTesPeriode $periode) {
        $this->checkOwnership($atlet);
        DB::beginTransaction();
        try {
            $dokumens = AtletTesDokumen::where('periode_id', $periode->id)->get();
            foreach($dokumens as $dok) { if($dok->file_path && Storage::disk('public')->exists($dok->file_path)) Storage::disk('public')->delete($dok->file_path); }
            $periode->delete();
            DB::commit();
            return redirect()->route('admin.atlet.edit', $atlet->id)->with(['success' => 'Periode dihapus.', 'tab' => 'kecabangan']);
        } catch (\Exception $e) { DB::rollBack(); return back()->with(['error' => 'Gagal hapus.', 'tab' => 'kecabangan']); }
    }
}