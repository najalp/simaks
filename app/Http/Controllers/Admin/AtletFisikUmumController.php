<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Atlet;
use App\Models\Pelatih;
use App\Models\TesFisikUmum;              
use App\Models\TesFisikUmumItem;          
use App\Models\AtletTesPeriodeFisikUmum;  
use App\Models\AtletTesFisikUmumNilai;     
use App\Models\AtletTesDokumenFisikUmum;  
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AtletFisikUmumController extends Controller
{
    private function checkOwnership($atlet) {
        $user = Auth::user();
        if($user->hasRole('atlet')) abort(403, 'Akses Read-Only');
        if($user->hasRole('pelatih')) {
            $pelatih = Pelatih::where('user_id', $user->id)->first();
            if(!$pelatih || !$atlet->pelatihs->contains('id', $pelatih->id)) abort(403);
        }
    }

    public function index(Atlet $atlet)
    {
        $periodes = AtletTesPeriodeFisikUmum::where('atlet_id', $atlet->id)->orderByDesc('tanggal_tes')->paginate(12);
        return view('admin.atlet.fisik_umum.index', compact('atlet','periodes'));
    }

    public function storePeriode(Atlet $atlet, Request $request)
    {
        $this->checkOwnership($atlet);
        $request->validate(['tanggal_tes' => 'required|date'], ['tanggal_tes.required' => 'Tanggal pelaksanaan tes wajib diisi!']);

        AtletTesPeriodeFisikUmum::create([
            'atlet_id' => $atlet->id, 'tanggal_tes' => $request->tanggal_tes, 'catatan' => $request->catatan,
        ]);
        return redirect()->route('admin.atlet.show', ['atlet' => $atlet->id, 'tab' => 'fisikumum'])->with('success', 'Periode Tes Fisik Umum dibuat.');
    }

    public function showPeriode(Atlet $atlet, AtletTesPeriodeFisikUmum $periode)
    {
        $kategori = TesFisikUmum::with('items')->orderBy('nama_kategori')->get();
        $existing = AtletTesFisikUmumNilai::where('periode_id', $periode->id)->get()->keyBy('item_id');
        $dokumen = AtletTesDokumenFisikUmum::where('periode_id', $periode->id)->get();
        return view('admin.atlet.fisik_umum.periode_show', compact('atlet','periode','kategori','existing','dokumen'));
    }

    public function storeNilai(Atlet $atlet, AtletTesPeriodeFisikUmum $periode, Request $request)
    {
        $this->checkOwnership($atlet);
        $values = $request->input('values', []);
        DB::beginTransaction();
        try {
            foreach ($values as $itemId => $data) {
                $item = TesFisikUmumItem::find($itemId);
                if (!$item) continue;
                $exist = AtletTesFisikUmumNilai::where('periode_id', $periode->id)->where('item_id', $itemId)->first();

                $payload = [
                    'periode_id' => $periode->id, 'atlet_id' => $atlet->id, 'tes_fisik_umum_id' => $item->tes_fisik_umum_id,
                    'item_id' => $itemId, 'catatan' => $data['catatan'] ?? null, 'tipe_nilai' => $data['tipe'] ?? 'number'
                ];

                if ($payload['tipe_nilai'] === 'text') {
                    $payload['nilai'] = $data['value'] ?? null; $payload['satuan'] = null;
                } else {
                    $payload['nilai'] = ($data['value'] !== '') ? str_replace(',', '.', $data['value']) : null;
                    $payload['satuan'] = $data['satuan'] ?? null;
                }
                if ($exist) $exist->update($payload); else AtletTesFisikUmumNilai::create($payload);
            }
            DB::commit();
            return back()->with('success', 'Nilai Fisik Umum disimpan.');
        } catch (\Exception $e) {
            DB::rollBack(); return back()->with('error', 'Gagal menyimpan.');
        }
    }

    public function uploadDokumen(Atlet $atlet, AtletTesPeriodeFisikUmum $periode, Request $request)
    {
        $this->checkOwnership($atlet);
        $request->validate([
            'kategori_id' => 'required|exists:tes_fisik_umum,id', 'dokumen' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ], ['kategori_id.required' => 'Pilih kategori dokumen.', 'dokumen.required' => 'File wajib dilampirkan.']);

        $path = $request->file('dokumen')->store('atlet/fisik_umum_dokumen', 'public');
        AtletTesDokumenFisikUmum::create([
            'periode_id' => $periode->id, 'kategori_id' => $request->kategori_id,
            'nama_file' => $request->file('dokumen')->getClientOriginalName(), 'file_path' => $path, 'keterangan' => $request->keterangan,
        ]);
        return back()->with('success','Dokumen diunggah.');
    }

    public function destroyDokumen(Atlet $atlet, AtletTesPeriodeFisikUmum $periode, $id)
    {
        $this->checkOwnership($atlet);
        $doc = AtletTesDokumenFisikUmum::where('periode_id', $periode->id)->where('id',$id)->firstOrFail();
        if ($doc->file_path && Storage::disk('public')->exists($doc->file_path)) Storage::disk('public')->delete($doc->file_path);
        $doc->delete();
        return back()->with('success','Dokumen dihapus.');
    }

    public function updatePeriode(Request $request, $atletId, $periodeId)
    {
        $atlet = Atlet::findOrFail($atletId); $this->checkOwnership($atlet);
        $request->validate(['tanggal_tes' => 'required|date'], ['tanggal_tes.required' => 'Tanggal tes wajib diisi.']);
        DB::table('atlet_tes_periode_fisik_umum')->where('id', $periodeId)->where('atlet_id', $atletId)->update(['tanggal_tes' => $request->tanggal_tes, 'catatan' => $request->catatan, 'updated_at' => now()]);
        return redirect()->route('admin.atlet.edit', $atletId)->with(['success' => 'Periode diperbarui.', 'tab' => 'fisik']);
    }

    public function destroyPeriode($atletId, $periodeId)
    {
        $atlet = Atlet::findOrFail($atletId); $this->checkOwnership($atlet);
        DB::table('atlet_tes_periode_fisik_umum')->where('id', $periodeId)->where('atlet_id', $atletId)->delete();
        return redirect()->route('admin.atlet.edit', $atletId)->with(['success' => 'Periode dihapus.', 'tab' => 'fisik']);
    }
}