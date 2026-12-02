<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cabor;
use App\Models\KategoriTes;
use App\Models\KategoriTesCabor;
use App\Models\Pelatih;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KategoriTesCaborController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $selectedCabor = $request->query('cabor') ? (int)$request->query('cabor') : null;

        // ISOLASI DATA CABOR
        $caborsQuery = Cabor::selectRaw('MIN(id) as id, nama_cabor')->groupBy('nama_cabor')->orderBy('nama_cabor');
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $caborsQuery->where('pengurus_pbs_id', intval(substr($user->kode_pemprov, -3)));
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborsQuery->where('id', intval(substr($user->kode_cabor, -3)));
        } elseif ($user->hasRole('pelatih')) {
            $pelatihCaborIds = Pelatih::with('cabors')->where('user_id', $user->id)->first()->cabors->pluck('id')->toArray() ?? [];
            $caborsQuery->whereIn('id', $pelatihCaborIds);
        }
        $cabors = $caborsQuery->get();

        $items = KategoriTesCabor::with(['cabor', 'kategori'])
            ->when($selectedCabor, fn($q) => $q->where('cabor_id', $selectedCabor))
            ->orderBy('cabor_id')
            ->orderBy('kategori_tes_id')
            ->get();

        return view('admin.kategori_tes_cabor.index', compact('items', 'cabors', 'selectedCabor'));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        
        $caborsQuery = Cabor::selectRaw('MIN(id) as id, nama_cabor')->groupBy('nama_cabor')->orderBy('nama_cabor');
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $caborsQuery->where('pengurus_pbs_id', intval(substr($user->kode_pemprov, -3)));
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborsQuery->where('id', intval(substr($user->kode_cabor, -3)));
        } elseif ($user->hasRole('pelatih')) {
            $pelatihCaborIds = Pelatih::with('cabors')->where('user_id', $user->id)->first()->cabors->pluck('id')->toArray() ?? [];
            $caborsQuery->whereIn('id', $pelatihCaborIds);
        }
        $cabors = $caborsQuery->get();

        $kategori = KategoriTes::orderBy('urutan')->get();
        $selectedCabor = $request->query('cabor'); 

        $existingKategori = [];
        if ($selectedCabor) {
            $existingKategori = KategoriTesCabor::where('cabor_id', $selectedCabor)->pluck('kategori_tes_id')->toArray();
        }

        return view('admin.kategori_tes_cabor.create', compact('cabors', 'kategori', 'selectedCabor', 'existingKategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cabor_id' => 'required|exists:cabors,id',
            'kategori_tes_id' => 'required|array|min:1',
            'kategori_tes_id.*' => 'exists:kategori_tes,id',
        ]);

        foreach ($validated['kategori_tes_id'] as $kategoriID) {
            $exists = KategoriTesCabor::where('cabor_id', $validated['cabor_id'])
                ->where('kategori_tes_id', $kategoriID)->exists();

            if (!$exists) {
                KategoriTesCabor::create([
                    'cabor_id' => $validated['cabor_id'],
                    'kategori_tes_id' => $kategoriID,
                ]);
            }
        }

        return redirect()->route('admin.kategori-tes-cabor.index', ['cabor' => $validated['cabor_id']])
            ->with('success', 'Kategori Tes berhasil ditambahkan.');
    }

    public function destroy(KategoriTesCabor $kategoriTesCabor)
    {
        try {
            $kategoriTesCabor->delete();
            return back()->with('success', 'Kategori Tes berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Data tidak dapat dihapus karena digunakan di modul lain.');
        }
    }
}