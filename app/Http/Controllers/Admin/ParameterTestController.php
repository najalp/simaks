<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParameterTest;
use App\Models\Cabor;
use App\Models\KategoriTes;
use App\Models\KategoriTesCabor;
use Illuminate\Http\Request;

class ParameterTestController extends Controller
{
    public function index(Request $request)
    {
        // Daftar cabor (pakai teknik MIN(id) per nama_cabor seperti sebelumnya)
        $cabors = Cabor::select('id', 'nama_cabor')
            ->whereIn('id', function ($query) {
                $query->selectRaw('MIN(id)')
                    ->from('cabors')
                    ->groupBy('nama_cabor');
            })
            ->orderBy('nama_cabor')
            ->get();

        $selectedCabor    = $request->query('cabor') ? (int) $request->query('cabor') : null;
        $selectedKategori = $request->query('kategori') ? (int) $request->query('kategori') : null;

        // Kategori dari tabel KategoriTesCabor (bukan dari parameter_tests lagi)
        $kategoriList = collect();
        if ($selectedCabor) {
            $kategoriList = KategoriTes::join('kategori_tes_cabor', 'kategori_tes.id', '=', 'kategori_tes_cabor.kategori_tes_id')
                ->where('kategori_tes_cabor.cabor_id', $selectedCabor)
                ->orderBy('kategori_tes.urutan')
                ->select('kategori_tes.id', 'kategori_tes.nama_kategori')
                ->get();
        }

        // Data parameter per cabor + kategori
        $parameterTests = collect();
        if ($selectedCabor && $selectedKategori) {
            $parameterTests = ParameterTest::where('cabor_id', $selectedCabor)
                ->where('kategori_tes_id', $selectedKategori)
                ->orderBy('urutan', 'asc')
                ->get();
        }

        return view('admin.parameter_test.index', compact(
            'cabors',
            'selectedCabor',
            'selectedKategori',
            'kategoriList',
            'parameterTests'
        ));
    }

    public function create(Request $request)
    {
        // Ambil cabor & kategori aktif dari sidebar (jika ada)
        $selectedCabor    = $request->query('cabor') ? (int) $request->query('cabor') : null;
        $selectedKategori = $request->query('kategori') ? (int) $request->query('kategori') : null;

        // Daftar cabor (fallback dropdown)
        $cabors = Cabor::select('id', 'nama_cabor')
            ->whereIn('id', function ($query) {
                $query->selectRaw('MIN(id)')
                    ->from('cabors')
                    ->groupBy('nama_cabor');
            })
            ->orderBy('nama_cabor')
            ->get();

        // Kategori tes untuk dropdown:
        // - jika ada cabor terpilih -> ambil dari KategoriTesCabor
        // - jika tidak -> tampilkan semua master
        if ($selectedCabor) {
            $kategoriTes = KategoriTes::join('kategori_tes_cabor', 'kategori_tes.id', '=', 'kategori_tes_cabor.kategori_tes_id')
                ->where('kategori_tes_cabor.cabor_id', $selectedCabor)
                ->orderBy('kategori_tes.urutan')
                ->select('kategori_tes.id', 'kategori_tes.nama_kategori')
                ->get();
        } else {
            $kategoriTes = KategoriTes::orderBy('urutan')->get();
        }

        // Jika datang dari sidebar → tampilkan nama cabor di readonly
        $caborModel = null;
        if ($selectedCabor) {
            $caborModel = Cabor::find($selectedCabor);
        }

        // Auto-set urutan berikutnya (cabor + kategori yang sedang aktif)
        $nextOrder = 1;
        if ($selectedCabor && $selectedKategori) {
            $last = ParameterTest::where('cabor_id', $selectedCabor)
                ->where('kategori_tes_id', $selectedKategori)
                ->max('urutan');

            $nextOrder = ($last ?? 0) + 1;
        }

        return view('admin.parameter_test.create', compact(
            'cabors',
            'kategoriTes',
            'selectedCabor',
            'selectedKategori',
            'caborModel',
            'nextOrder'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cabor_id'        => 'required|exists:cabors,id',
            'kategori_tes_id' => 'required|exists:kategori_tes,id',
            'nama_parameter'  => 'required|string|max:100',
            'satuan'          => 'nullable|string|max:20',
            'tipe_input'      => 'required|string|in:text,number,select,date,textarea',
            'opsi'            => 'nullable|string',
            'keterangan'      => 'nullable|string',
            'urutan'          => 'nullable|integer|min:1',
        ]);

        // Auto urutan jika kosong → lanjut urutan terakhir di cabor + kategori tersebut
        if (!$request->filled('urutan')) {
            $last = ParameterTest::where('cabor_id', $request->cabor_id)
                ->where('kategori_tes_id', $request->kategori_tes_id)
                ->max('urutan');

            $validated['urutan'] = ($last ?? 0) + 1;
        }

        // Simpan opsi sebagai array (biar cast JSON tidak double-encode)
        if ($request->filled('opsi')) {
            $validated['opsi'] = array_map('trim', explode(',', $request->opsi));
        }

        ParameterTest::create($validated);

        return redirect()->route('admin.parameter-tests.index', [
            'cabor'    => $validated['cabor_id'],
            'kategori' => $validated['kategori_tes_id'],
        ])->with('success', '✅ Parameter tes berhasil ditambahkan.');
    }

    public function edit(ParameterTest $parameterTest)
    {
        $cabors = Cabor::orderBy('nama_cabor')->get();

        // Untuk edit, boleh gunakan semua master kategori (sederhana & aman)
        $kategoriTes = KategoriTes::orderBy('urutan')->get();

        return view('admin.parameter_test.edit', compact('parameterTest', 'cabors', 'kategoriTes'));
    }

    public function update(Request $request, ParameterTest $parameterTest)
    {
        $validated = $request->validate([
            'cabor_id'        => 'required|exists:cabors,id',
            'kategori_tes_id' => 'required|exists:kategori_tes,id',
            'nama_parameter'  => 'required|string|max:100',
            'satuan'          => 'nullable|string|max:20',
            'tipe_input'      => 'required|string|in:text,number,select,date,textarea',
            'opsi'            => 'nullable|string',
            'keterangan'      => 'nullable|string',
            'urutan'          => 'nullable|integer|min:1',
        ]);

        if ($request->filled('opsi')) {
            $validated['opsi'] = array_map('trim', explode(',', $request->opsi));
        } else {
            $validated['opsi'] = null;
        }

        $parameterTest->update($validated);

        return redirect()->route('admin.parameter-tests.index', [
            'cabor'    => $validated['cabor_id'],
            'kategori' => $validated['kategori_tes_id'],
        ])->with('success', '✅ Parameter tes berhasil diperbarui.');
    }

    public function destroy(ParameterTest $parameterTest)
    {
        try {
            $caborId    = $parameterTest->cabor_id;
            $kategoriId = $parameterTest->kategori_tes_id;

            $parameterTest->delete();

            return redirect()->route('admin.parameter-tests.index', [
                'cabor'    => $caborId,
                'kategori' => $kategoriId,
            ])->with('success', '🗑️ Parameter tes berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', '❌ Data tidak dapat dihapus karena masih digunakan di modul lain.');
        }
    }
}
