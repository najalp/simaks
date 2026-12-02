<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Kompetitor;
use App\Models\TesFisikUmum;                          
use App\Models\TesFisikUmumItem;                      
use App\Models\KompetitorTesPeriodeFisikUmum;         
use App\Models\KompetitorTesFisikUmumNilai;           
use App\Models\KompetitorTesDokumenFisikUmum;         

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KompetitorFisikUmumController extends Controller
{
    
    public function index(Kompetitor $kompetitor)
    {
        $periodes = KompetitorTesPeriodeFisikUmum::where('kompetitor_id', $kompetitor->id)
                    ->orderByDesc('tanggal_tes')
                    ->paginate(12);

        return view('admin.kompetitor.fisik_umum.index', compact('kompetitor','periodes'));
    }


    public function storePeriode(Kompetitor $kompetitor, Request $request)
    {
        $request->validate([
            'tanggal_tes' => 'required|date',
            'catatan'     => 'nullable|string',
        ]);

        KompetitorTesPeriodeFisikUmum::create([
            'kompetitor_id' => $kompetitor->id,
            'tanggal_tes'   => $request->tanggal_tes,
            'catatan'       => $request->catatan,
        ]);

        return redirect()->route('admin.kompetitor.show', [
            'kompetitor' => $kompetitor->id,
            'tab'        => 'fisikumum'
        ])->with('success', 'Periode Tes Fisik Umum berhasil dibuat.');
    }


    public function showPeriode(Kompetitor $kompetitor, KompetitorTesPeriodeFisikUmum $periode)
    {
        $kategori = TesFisikUmum::with('items')->orderBy('nama_kategori')->get();

        $existing = KompetitorTesFisikUmumNilai::where('periode_id', $periode->id)
                    ->get()
                    ->keyBy('item_id');

        $dokumen = KompetitorTesDokumenFisikUmum::where('periode_id', $periode->id)->get();

        return view('admin.kompetitor.fisik_umum.periode_show', compact(
            'kompetitor','periode','kategori','existing','dokumen'
        ));
    }


    public function storeNilai(Kompetitor $kompetitor, KompetitorTesPeriodeFisikUmum $periode, Request $request)
    {
        $values = $request->input('values', []);

        DB::beginTransaction();
        try {

            foreach ($values as $itemId => $data) {

                $item = TesFisikUmumItem::find($itemId);
                if (!$item) continue;

                $kategoriId = $item->tes_fisik_umum_id;

                $exist = KompetitorTesFisikUmumNilai::where('periode_id', $periode->id)
                        ->where('item_id', $itemId)
                        ->first();

                $payload = [
                    'periode_id'        => $periode->id,
                    'kompetitor_id'     => $kompetitor->id,
                    'tes_fisik_umum_id' => $kategoriId,
                    'item_id'           => $itemId,
                    'catatan'           => $data['catatan'] ?? null,
                ];

                $tipe = $data['tipe'] ?? 'number';
                $payload['tipe_nilai'] = $tipe;

                if ($tipe === 'text') {

                    $payload['nilai']  = $data['value'] ?? null;
                    $payload['satuan'] = null;

                } else {

                    $val = $data['value'] !== ''
                        ? str_replace(',', '.', $data['value'])
                        : null;

                    $payload['nilai']  = $val;
                    $payload['satuan'] = $data['satuan'] ?? null;
                }

                if ($exist)
                    $exist->update($payload);
                else
                    KompetitorTesFisikUmumNilai::create($payload);
            }

            DB::commit();
            return back()->with('success', 'Nilai Fisik Umum berhasil disimpan.');

        } catch (\Exception $e) {

            DB::rollBack();
            \Log::error("Gagal simpan nilai fisik umum kompetitor: ".$e->getMessage());

            return back()->with('error', 'Terjadi kesalahan saat menyimpan.');
        }
    }


    public function uploadDokumen(Kompetitor $kompetitor, KompetitorTesPeriodeFisikUmum $periode, Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:tes_fisik_umum,id',
            'dokumen'     => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $path = $request->file('dokumen')->store('kompetitor/fisik_umum_dokumen', 'public');

        KompetitorTesDokumenFisikUmum::create([
            'periode_id'  => $periode->id,
            'kategori_id' => $request->kategori_id,
            'nama_file'   => $request->file('dokumen')->getClientOriginalName(),
            'file_path'   => $path,
            'keterangan'  => $request->keterangan,
        ]);

        return back()->with('success','Dokumen berhasil diunggah.');
    }


    public function destroyDokumen(Kompetitor $kompetitor, KompetitorTesPeriodeFisikUmum $periode, $id)
    {
        $doc = KompetitorTesDokumenFisikUmum::where('periode_id', $periode->id)
                ->where('id',$id)
                ->firstOrFail();

        if ($doc->file_path && Storage::disk('public')->exists($doc->file_path)) {
            Storage::disk('public')->delete($doc->file_path);
        }

        $doc->delete();

        return back()->with('success','Dokumen berhasil dihapus.');
    }
}
