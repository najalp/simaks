<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Kompetitor;
use App\Models\TesKategori;
use App\Models\TesKategoriJenis;
use App\Models\TesJenisItem;
use App\Models\KompetitorTesPeriode;
use App\Models\KompetitorHasilTes;
use App\Models\KompetitorTesDokumen;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class KompetitorHasilTesController extends Controller
{
    public function index(Kompetitor $kompetitor)
    {
        $periodes = KompetitorTesPeriode::where('kompetitor_id', $kompetitor->id)
                        ->orderByDesc('tanggal_tes')
                        ->paginate(12);

        return view('admin.kompetitor.hasiltes.index', compact('kompetitor', 'periodes'));
    }

    public function storePeriode(Kompetitor $kompetitor, Request $request)
    {
        $request->validate([
            'tanggal_tes' => 'required|date',
            'catatan'     => 'nullable|string|max:2000'
        ]);

        KompetitorTesPeriode::create([
            'kompetitor_id' => $kompetitor->id,
            'tanggal_tes'   => $request->tanggal_tes,
            'catatan'       => $request->catatan,
        ]);

        return redirect()
            ->route('admin.kompetitor.show', [
                'kompetitor' => $kompetitor->id,
                'tab'        => 'hasiltes',
            ])
            ->with('success', 'Periode tes berhasil dibuat.');
    }

    public function showPeriode(Kompetitor $kompetitor, KompetitorTesPeriode $periode)
    {
        $kategori = TesKategori::with(['jenis.items'])
                        ->orderBy('nama_kategori')
                        ->get();

        $existing = KompetitorHasilTes::where('periode_id', $periode->id)
                        ->get()
                        ->keyBy('item_id');

        $dokumen = KompetitorTesDokumen::where('periode_id', $periode->id)->get();

        return view('admin.kompetitor.hasiltes.periode_show', compact(
            'kompetitor', 'periode', 'kategori', 'existing', 'dokumen'
        ));
    }

    public function storeNilai(Kompetitor $kompetitor, KompetitorTesPeriode $periode, Request $request)
    {
        $values = $request->input('values', []);

        DB::beginTransaction();
        try {
            foreach ($values as $itemId => $data) {

                $item = TesJenisItem::find($itemId);
                if (!$item) continue;

                $jenisId     = $item->tes_kategori_jenis_id;
                $kategoriId  = $item->jenis->tes_kategori_id ?? null;

                $existing = KompetitorHasilTes::where('periode_id', $periode->id)
                                ->where('item_id', $itemId)
                                ->first();

                $payload = [
                    'periode_id'     => $periode->id,
                    'kompetitor_id'  => $kompetitor->id,
                    'kategori_id'    => $kategoriId,
                    'jenis_id'       => $jenisId,
                    'item_id'        => $itemId,
                    'catatan'        => $data['catatan'] ?? null,
                ];

                $tipe = $data['tipe'] ?? 'number';
                $payload['tipe_nilai'] = $tipe;

                if ($tipe === 'text') {
                    $payload['nilai'] = $data['value'] ?? null;
                    $payload['satuan'] = null;
                } else {
                    $v = $data['value'] !== '' ? str_replace(',', '.', $data['value']) : null;
                    $payload['nilai']  = $v;
                    $payload['satuan'] = $data['satuan'] ?? null;
                }

                if ($existing) {
                    $existing->update($payload);
                } else {
                    KompetitorHasilTes::create($payload);
                }
            }

            DB::commit();
            return back()->with('success', 'Semua nilai berhasil disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Gagal simpan nilai kompetitor: ' . $e->getMessage());
            return back()->with('error', 'Gagal menyimpan nilai.');
        }
    }

    public function updateNilai(Kompetitor $kompetitor, KompetitorTesPeriode $periode, $id, Request $request)
    {
        $hasil = KompetitorHasilTes::findOrFail($id);
        $tipe  = $hasil->tipe_nilai;

        if ($tipe === 'text') {
            $hasil->nilai  = $request->input('nilai_text');
            $hasil->satuan = null;
        } else {
            $v = $request->input('nilai');
            $hasil->nilai  = $v !== '' ? str_replace(',', '.', $v) : null;
            $hasil->satuan = $request->input('satuan', $hasil->satuan);
        }

        $hasil->catatan = $request->input('catatan');
        $hasil->save();

        return back()->with('success', 'Nilai diperbarui.');
    }

    public function destroyNilai(Kompetitor $kompetitor, KompetitorTesPeriode $periode, $id)
    {
        $hasil = KompetitorHasilTes::where('periode_id', $periode->id)
                    ->where('id', $id)
                    ->firstOrFail();

        $hasil->delete();
        
        return back()->with('success', 'Nilai dihapus.');
    }

    public function uploadDokumen(Kompetitor $kompetitor, KompetitorTesPeriode $periode, Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:tes_kategori,id',
            'dokumen'     => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240'
        ]);

        $path = $request->file('dokumen')->store('kompetitor/tes-dokumen', 'public');

        KompetitorTesDokumen::create([
            'periode_id'  => $periode->id,
            'kategori_id' => $request->kategori_id,
            'nama_file'   => $request->file('dokumen')->getClientOriginalName(),
            'file_path'   => $path,
            'keterangan'  => $request->keterangan,
        ]);

        return back()->with('success', 'Dokumen berhasil diunggah.');
    }

    public function destroyDokumen(Kompetitor $kompetitor, KompetitorTesPeriode $periode, $id)
    {
        $dok = KompetitorTesDokumen::where('periode_id', $periode->id)
                    ->where('id', $id)
                    ->firstOrFail();

        if ($dok->file_path && Storage::disk('public')->exists($dok->file_path)) {
            Storage::disk('public')->delete($dok->file_path);
        }

        $dok->delete();

        return back()->with('success', 'Dokumen dihapus.');
    }
}
