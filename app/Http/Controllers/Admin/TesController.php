<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TesKategori;
use App\Models\TesKategoriJenis;
use App\Models\TesKategoriJenisItem;
use App\Models\Cabor;
use App\Models\TesKeterampilan;
use App\Models\TesFisikCabor;
use App\Models\TesFisikUmum;
use App\Models\TesFisikUmumItem;
use App\Models\TesKesehatan;      
use App\Models\TesKesehatanItem;  
use App\Models\TesPsikologi;        
use App\Models\TesPsikologiItem;    
use App\Models\RekamJejakKejuaraan;
use App\Models\RekamJejakJenis;
use App\Models\AtletKategori;

use Illuminate\Http\Request;

class TesController extends Controller
{
    public function index(Request $request)
    {
        $activeTab = $request->query('tab', 'keterampilan');
        $show      = $request->query('show');

        if ($activeTab === 'umum') {
            if ($show === null) $show = 'kategori';
            if ($show === 'kategori') {
                $kategori = TesKategori::orderBy('nama_kategori')->paginate(10);
                return view('admin.tes.index', compact('activeTab', 'show', 'kategori'));
            }

            if ($show === 'jenis') {
                $kategori_id = $request->kategori_id;
                $current_kategori = $kategori_id ? TesKategori::find($kategori_id) : null;
                $jenis_tes = TesKategoriJenis::with('kategori')
                    ->when($kategori_id, fn($q) => $q->where('tes_kategori_id', $kategori_id))
                    ->paginate(10);
                $list_kategori = TesKategori::orderBy('nama_kategori')->get();
                return view('admin.tes.index', compact('activeTab', 'show', 'jenis_tes', 'list_kategori', 'current_kategori'));
            }

            if ($show === 'item') {
                $jenis_id = $request->jenis_id;
                $current_jenis = $jenis_id ? TesKategoriJenis::find($jenis_id) : null;
                $items = TesKategoriJenisItem::with('jenisTes')
                    ->when($jenis_id, fn($q) => $q->where('tes_kategori_jenis_id', $jenis_id))
                    ->paginate(10);
                $list_jenis = TesKategoriJenis::orderBy('nama_jenis')->get();
                return view('admin.tes.index', compact('activeTab', 'show', 'items', 'list_jenis', 'current_jenis'));
            }
        }

        if ($activeTab === 'keterampilan') {
            $cabors  = Cabor::orderBy('nama_cabor')->get();
            $caborId = $request->cabor_id ?? ($cabors->first()->id ?? null);
            $gender  = $request->gender ?? 'putra';
            $keterampilan = [];
            if ($caborId) {
                $keterampilan = TesKeterampilan::where('cabor_id', $caborId)
                    ->where('gender', $gender)
                    ->orderBy('id', 'asc')
                    ->get();
            }
            return view('admin.tes.index', compact('activeTab', 'cabors', 'caborId', 'gender', 'keterampilan'));
        }

        if ($activeTab === 'fisik_cabor') {
            $cabors  = Cabor::orderBy('nama_cabor')->get();
            $caborId = $request->cabor_id ?? ($cabors->first()->id ?? null);
            $gender  = $request->gender ?? 'putra';
            $fisikCabor = [];
            if ($caborId) {
                $fisikCabor = TesFisikCabor::where('cabor_id', $caborId)
                    ->where('gender', $gender)
                    ->orderBy('id', 'asc')
                    ->get();
            }
            return view('admin.tes.index', compact('activeTab', 'cabors', 'caborId', 'gender', 'fisikCabor'));
        }

        if ($activeTab === 'fisik_umum') {
            if ($show === null) $show = 'fisik_umum';
            if ($show === 'fisik_umum') {
                $kategori = TesFisikUmum::orderBy('id', 'asc')->get();
                return view('admin.tes.index', compact('activeTab', 'show', 'kategori'));
            }
            if ($show === 'fisik_umum_item') {
                $fisik_umum_id = $request->fisik_umum_id;
                $current_kategori = TesFisikUmum::findOrFail($fisik_umum_id);
                $items = TesFisikUmumItem::where('tes_fisik_umum_id', $fisik_umum_id)
                    ->orderBy('nama_item', 'asc')
                    ->get();
                return view('admin.tes.index', compact('activeTab', 'show', 'current_kategori', 'items'));
            }
        }

        if ($activeTab === 'kesehatan') {
            if ($show === null) $show = 'kesehatan';
            if ($show === 'kesehatan') {
                $kategori_kesehatan = TesKesehatan::orderBy('id', 'asc')->get();
                return view('admin.tes.index', compact('activeTab', 'show', 'kategori_kesehatan'));
            }
            if ($show === 'kesehatan_item') {
                $kesehatan_id = $request->kesehatan_id;
                $current_kategori_kesehatan = TesKesehatan::findOrFail($kesehatan_id);
                $items_kesehatan = TesKesehatanItem::where('tes_kesehatan_id', $kesehatan_id)
                    ->orderBy('id', 'asc')
                    ->get();
                return view('admin.tes.index', compact('activeTab', 'show', 'current_kategori_kesehatan', 'items_kesehatan'));
            }
        }

        if ($activeTab === 'psikologi') {
            if ($show === null) $show = 'psikologi';
            if ($show === 'psikologi') {
                $kategori_psikologi = TesPsikologi::orderBy('id', 'asc')->get();
                return view('admin.tes.index', compact('activeTab', 'show', 'kategori_psikologi'));
            }
            if ($show === 'psikologi_item') {
                $psikologi_id = $request->psikologi_id;
                $current_kategori_psikologi = TesPsikologi::findOrFail($psikologi_id);
                $items_psikologi = TesPsikologiItem::where('tes_psikologi_id', $psikologi_id)
                    ->orderBy('id', 'asc')
                    ->get();
                return view('admin.tes.index', compact('activeTab', 'show', 'current_kategori_psikologi', 'items_psikologi'));
            }
        }

        if ($activeTab === 'rekam') {
            $kejuaraans = RekamJejakKejuaraan::orderBy('nama_kejuaraan')->get();
            $kejuaraan_id = $request->kejuaraan_id ?? null;
            $currentKejuaraan = $kejuaraan_id ? RekamJejakKejuaraan::find($kejuaraan_id) : null;
            $jenis = RekamJejakJenis::with('kejuaraan')
                ->when($kejuaraan_id, fn($q) => $q->where('rekam_jejak_kejuaraan_id', $kejuaraan_id))
                ->orderBy('id', 'asc')
                ->get();
            return view('admin.tes.index', compact('activeTab', 'kejuaraans', 'currentKejuaraan', 'jenis'));
        }

        if ($activeTab === 'kategori_atlet') {
            $kategoriAtlet = AtletKategori::orderBy('id', 'asc')->get();
            return view('admin.tes.index', compact('activeTab', 'kategoriAtlet'));
        }

        return view('admin.tes.index', compact('activeTab', 'show'));
    }
    
    public function storeKesehatan(Request $request)
    {
        $request->validate(['nama_kategori' => 'required|string|max:255']);
        TesKesehatan::create(['nama_kategori' => $request->nama_kategori]);

        return redirect()->route('admin.tes.index', ['tab' => 'kesehatan'])
            ->with('success', 'Kategori Kesehatan berhasil ditambahkan.');
    }

    public function updateKesehatan(Request $request, $id)
    {
        $request->validate(['nama_kategori' => 'required|string|max:255']);
        $kategori = TesKesehatan::findOrFail($id);
        $kategori->update(['nama_kategori' => $request->nama_kategori]);

        return redirect()->route('admin.tes.index', ['tab' => 'kesehatan'])
            ->with('success', 'Kategori Kesehatan berhasil diperbarui.');
    }

    public function destroyKesehatan($id)
    {
        $kategori = TesKesehatan::findOrFail($id);
        $kategori->delete();

        return redirect()->route('admin.tes.index', ['tab' => 'kesehatan'])
            ->with('success', 'Kategori Kesehatan berhasil dihapus.');
    }

    private function extractSatuanFromJson($jsonString)
    {
        if (empty($jsonString)) return null;

        $decoded = json_decode($jsonString, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $options = [];
            foreach ($decoded as $key => $value) {
                if (strtolower($key) !== 'default') {
                    $options[] = ucfirst(strtolower($key)); 
                }
            }
            if (count($options) > 0) {
                if (count($options) > 1) {
                    $last = array_pop($options);
                    return implode(', ', $options) . ' atau ' . $last;
                }
                return $options[0];
            }
        }
        return null; 
    }

    public function storeKesehatanItem(Request $request)
    {
        $request->validate([
            'tes_kesehatan_id' => 'required|exists:tes_kesehatan,id',
            'nama_item'        => 'required|string|max:255',
            'tipe_input'       => 'required|in:text,number', 
            'auto_logic'       => 'nullable|string'          
        ]);

        $satuan = $request->satuan;

        if ($request->tipe_input == 'text' && !empty($request->auto_logic)) {
            $extractedSatuan = $this->extractSatuanFromJson($request->auto_logic);
            if ($extractedSatuan) {
                $satuan = $extractedSatuan;
            }
        }

        TesKesehatanItem::create([
            'tes_kesehatan_id' => $request->tes_kesehatan_id,
            'nama_item'        => $request->nama_item,
            'satuan'           => $satuan,
            'tipe_input'       => $request->tipe_input,      
            'auto_logic'       => $request->auto_logic        
        ]);

        return redirect()->route('admin.tes.index', [
            'tab' => 'kesehatan', 
            'show' => 'kesehatan_item', 
            'kesehatan_id' => $request->tes_kesehatan_id
        ])->with('success', 'Parameter Kesehatan berhasil ditambahkan.');
    }

    public function updateKesehatanItem(Request $request, $id)
    {
        $request->validate([
            'nama_item'  => 'required|string|max:255',
            'tipe_input' => 'required|in:text,number', 
            'auto_logic' => 'nullable|string'          
        ]);

        $item = TesKesehatanItem::findOrFail($id);
        $satuan = $request->satuan;

        if ($request->tipe_input == 'text' && !empty($request->auto_logic)) {
            $extractedSatuan = $this->extractSatuanFromJson($request->auto_logic);
            if ($extractedSatuan) {
                $satuan = $extractedSatuan;
            }
        }
        
        $item->update([
            'nama_item'  => $request->nama_item,
            'satuan'     => $satuan,
            'tipe_input' => $request->tipe_input,      
            'auto_logic' => $request->auto_logic        
        ]);

        return redirect()->route('admin.tes.index', [
            'tab' => 'kesehatan', 
            'show' => 'kesehatan_item', 
            'kesehatan_id' => $item->tes_kesehatan_id
        ])->with('success', 'Parameter Kesehatan berhasil diperbarui.');
    }

    public function destroyKesehatanItem($id)
    {
        $item = TesKesehatanItem::findOrFail($id);
        $kesehatanId = $item->tes_kesehatan_id;
        $item->delete();

        return redirect()->route('admin.tes.index', [
            'tab' => 'kesehatan', 
            'show' => 'kesehatan_item', 
            'kesehatan_id' => $kesehatanId
        ])->with('success', 'Parameter Kesehatan berhasil dihapus.');
    }

    public function storePsikologi(Request $request)
    {
        $request->validate(['nama_kategori' => 'required|string|max:255']);
        TesPsikologi::create(['nama_kategori' => $request->nama_kategori]);

        return redirect()->route('admin.tes.index', ['tab' => 'psikologi'])
            ->with('success', 'Kategori Psikologi berhasil ditambahkan.');
    }

    public function updatePsikologi(Request $request, $id)
    {
        $request->validate(['nama_kategori' => 'required|string|max:255']);
        $kategori = TesPsikologi::findOrFail($id);
        $kategori->update(['nama_kategori' => $request->nama_kategori]);

        return redirect()->route('admin.tes.index', ['tab' => 'psikologi'])
            ->with('success', 'Kategori Psikologi berhasil diperbarui.');
    }

    public function destroyPsikologi($id)
    {
        $kategori = TesPsikologi::findOrFail($id);
        $kategori->delete();

        return redirect()->route('admin.tes.index', ['tab' => 'psikologi'])
            ->with('success', 'Kategori Psikologi berhasil dihapus.');
    }

    public function storePsikologiItem(Request $request)
    {
        $request->validate([
            'tes_psikologi_id' => 'required|exists:tes_psikologi,id',
            'nama_item'        => 'required|string|max:255'
        ]);

        TesPsikologiItem::create($request->only('tes_psikologi_id', 'nama_item'));

        return redirect()->route('admin.tes.index', [
            'tab' => 'psikologi', 
            'show' => 'psikologi_item', 
            'psikologi_id' => $request->tes_psikologi_id
        ])->with('success', 'Parameter Psikologi berhasil ditambahkan.');
    }

    public function updatePsikologiItem(Request $request, $id)
    {
        $request->validate([
            'nama_item' => 'required|string|max:255'
        ]);

        $item = TesPsikologiItem::findOrFail($id);
        $item->update(['nama_item' => $request->nama_item]);

        return redirect()->route('admin.tes.index', [
            'tab' => 'psikologi', 
            'show' => 'psikologi_item', 
            'psikologi_id' => $item->tes_psikologi_id
        ])->with('success', 'Parameter Psikologi berhasil diperbarui.');
    }

    public function destroyPsikologiItem($id)
    {
        $item = TesPsikologiItem::findOrFail($id);
        $psikologiId = $item->tes_psikologi_id;
        $item->delete();

        return redirect()->route('admin.tes.index', [
            'tab' => 'psikologi', 
            'show' => 'psikologi_item', 
            'psikologi_id' => $psikologiId
        ])->with('success', 'Parameter Psikologi berhasil dihapus.');
    }
}