<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Atlet;
use App\Models\HasilTest;
use App\Models\ParameterTest;
use App\Models\Cabor;
use App\Models\KategoriTes;
use Illuminate\Http\Request;

class HasilTestController extends Controller
{
    public function index(Request $request)
    {
        $cabors = Cabor::selectRaw('MIN(id) as id, nama_cabor')
            ->groupBy('nama_cabor')
            ->orderBy('nama_cabor')
            ->get();

        $selectedCabor = $request->cabor ? (int)$request->cabor : null;
        $selectedAtlet = $request->atlet ? (int)$request->atlet : null;

        $atlets = collect();

        if ($selectedCabor) {
            $cabor = Cabor::find($selectedCabor);

            if ($cabor) {
                $sameNameIds = Cabor::where('nama_cabor', $cabor->nama_cabor)->pluck('id');

                $atlets = Atlet::select('atlets.*')
                    ->join('atlet_cabor', 'atlet_cabor.atlet_id', '=', 'atlets.id')
                    ->whereIn('atlet_cabor.cabor_id', $sameNameIds)
                    ->orderBy('atlets.nama_lengkap')
                    ->get();
            }
        }

        $hasilTests = collect();

        if ($selectedAtlet) {
            $hasilTests = HasilTest::with('parameterTest')
                ->where('atlet_id', $selectedAtlet)
                ->orderBy('tanggal_tes', 'desc')
                ->get();
        }

        return view('admin.hasil_tests.index', compact(
            'cabors',
            'atlets',
            'hasilTests',
            'selectedCabor',
            'selectedAtlet'
        ));
    }

    public function create(Atlet $atlet, Request $request)
    {
        $caborId = $request->cabor;

        if (!$caborId) {
            return back()->with('error', 'Data cabor tidak ditemukan dalam request.');
        }

        $cabor = Cabor::find($caborId);

        if (!$cabor) {
            return back()->with('error', 'Cabor tidak valid.');
        }

        $sameNameIds = Cabor::where('nama_cabor', $cabor->nama_cabor)->pluck('id');

        $kategoriList = KategoriTes::join(
                'kategori_tes_cabor',
                'kategori_tes.id',
                '=',
                'kategori_tes_cabor.kategori_tes_id'
            )
            ->whereIn('kategori_tes_cabor.cabor_id', $sameNameIds)
            ->orderBy('kategori_tes.urutan', 'asc')
            ->select('kategori_tes.*')
            ->get();

        $selectedKategori = $request->kategori ?? null;

        $parameterTests = collect();
        if ($selectedKategori) {
            $parameterTests = ParameterTest::where('kategori_tes_id', $selectedKategori)
                ->orderBy('urutan', 'asc')
                ->get();
        }

        return view('admin.hasil_tests.create', compact(
            'atlet',
            'kategoriList',
            'selectedKategori',
            'parameterTests'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'atlet_id'        => 'required|exists:atlets,id',
            'tanggal_tes'     => 'required|date',
            'kategori_tes_id' => 'required|exists:kategori_tes,id',
            'penguji'         => 'nullable|string|max:150',
            'parameter'       => 'required|array|min:1',
        ]);

        foreach ($request->parameter as $paramId => $data) {
            HasilTest::create([
                'atlet_id'          => $request->atlet_id,
                'parameter_test_id' => $paramId,
                'tanggal_tes'       => $request->tanggal_tes,
                'nilai'             => $data['nilai'] ?? null,
                'catatan'           => $data['catatan'] ?? null,
                'penguji'           => $request->penguji,
            ]);
        }

        return redirect()
            ->route('admin.hasil-tests.index', [
                'cabor' => $request->cabor,
                'atlet' => $request->atlet_id
            ])
            ->with('success', 'Data hasil tes berhasil disimpan.');
    }

    public function edit(HasilTest $hasilTest)
    {
        return view('admin.hasil_tests.edit', compact('hasilTest'));
    }

    public function update(Request $request, HasilTest $hasilTest)
    {
        $request->validate([
            'nilai'       => 'nullable|string|max:255',
            'catatan'     => 'nullable|string',
            'penguji'     => 'nullable|string|max:150',
            'tanggal_tes' => 'required|date',
        ]);

        $hasilTest->update([
            'nilai'       => $request->nilai,
            'catatan'     => $request->catatan,
            'penguji'     => $request->penguji,
            'tanggal_tes' => $request->tanggal_tes,
        ]);

        return redirect()->route('admin.hasil-tests.index', [
            'cabor' => $hasilTest->atlet->cabors->first()->id ?? null,
            'atlet' => $hasilTest->atlet_id
        ])->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(HasilTest $hasilTest)
    {
        try {
            $hasilTest->delete();
            return back()->with('success', 'Data berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Data tidak dapat dihapus.');
        }
    }
}
