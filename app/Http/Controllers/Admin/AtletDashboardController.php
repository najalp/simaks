<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Atlet;
use App\Models\Kompetitor;
use App\Models\KompetitorTesPeriodeFisikUmum;
use App\Models\KompetitorTesFisikUmumNilai;
use App\Models\AtletHasilTes;
use App\Models\AtletTesPeriode;
use App\Models\AtletTesDokumen;
use App\Models\TesKategori;
use App\Models\AtletTesPeriodeFisikUmum;
use Illuminate\Support\Facades\Storage;

class AtletDashboardController extends Controller
{
    public function index()
    {
        $atlet = $this->getAtlet();
        $data = array_merge(
            ['atlet' => $atlet, 'section' => 'overview'],
            $this->getOverviewData($atlet)
        );
        return view('admin.atlet.dashboard.dashboard', $data);
    }
    public function profile()
    {
        $atlet = $this->getAtlet();
        return view('admin.atlet.dashboard.dashboard', [
            'atlet' => $atlet,
            'section' => 'profile'
        ]);
    }
    public function fisikumum()
    {
        $atlet = $this->getAtlet();
        $data = array_merge(
            ['atlet' => $atlet, 'section' => 'fisikumum'],
            $this->getFisikUmumData($atlet)
        );
        return view('admin.atlet.dashboard.dashboard', $data);
    }
    public function hasiltes(Request $request)
    {
        $atlet = $this->getAtlet();
        if ($request->has('periode')) {
            $periode = AtletTesPeriode::findOrFail($request->periode);
            if ($periode->atlet_id != $atlet->id) {
                abort(403, 'Anda tidak memiliki akses ke data ini.');
            }
            
            $kategori = TesKategori::with(['jenis' => function($query) {
                $query->with(['items']);
            }])->get();
            
            $existing = AtletHasilTes::where('periode_id', $periode->id)
                ->get()
                ->keyBy('item_id');
                
            $dokumen = AtletTesDokumen::where('periode_id', $periode->id)
                ->with('kategori')
                ->get();

            return view('admin.atlet.dashboard.dashboard', [
                'atlet' => $atlet,
                'periode' => $periode,
                'kategori' => $kategori,
                'existing' => $existing,
                'dokumen' => $dokumen,
                'section' => 'hasiltes_detail'
            ]);
        }
        $data = array_merge(
            ['atlet' => $atlet, 'section' => 'hasiltes'],
            $this->getHasilTesData($atlet)
        );
        return view('admin.atlet.dashboard.dashboard', $data);
    }
    public function grafik()
    {
        $atlet = $this->getAtlet();
        $data = array_merge(
            ['atlet' => $atlet, 'section' => 'grafik'],
            $this->getGrafikData($atlet)
        );
        return view('admin.atlet.dashboard.dashboard', $data);
    }
    public function headtohead(Request $request)
    {
        $atlet = $this->getAtlet();
        $data = array_merge(
            ['atlet' => $atlet, 'section' => 'headtohead'],
            $this->getHeadToHeadData($atlet, $request)
        );
        return view('admin.atlet.dashboard.dashboard', $data);
    }
    public function prestasi()
    {
        $atlet = $this->getAtlet();
        $data = array_merge(
            ['atlet' => $atlet, 'section' => 'prestasi'],
            $this->getPrestasiData($atlet)
        );
        return view('admin.atlet.dashboard.dashboard', $data);
    }
    public function alamat()
    {
        $atlet = $this->getAtlet();
        return view('admin.atlet.dashboard.dashboard', [
            'atlet' => $atlet,
            'section' => 'alamat'
        ]);
    }
public function fisikumumDetail($periodeId)
{
    $atlet = $this->getAtlet();
    $periode = AtletTesPeriodeFisikUmum::findOrFail($periodeId);
    if ($periode->atlet_id != $atlet->id) {
        abort(403, 'Anda tidak memiliki akses ke data ini.');
    }
    return view('admin.atlet.dashboard.dashboard', [
        'atlet' => $atlet,
        'section' => 'fisikumum_detail',
        'periode' => $periode
    ]);
}
    public function dokumen()
    {
        $atlet = $this->getAtlet();
        return view('admin.atlet.dashboard.dashboard', [
            'atlet' => $atlet,
            'section' => 'dokumen'
        ]);
    }
    public function pelatih()
    {
        $atlet = $this->getAtlet();
        return view('admin.atlet.dashboard.dashboard', [
            'atlet' => $atlet,
            'section' => 'pelatih'
        ]);
    }
    public function updateProfile(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'email' => 'required|email|max:255',
            'no_hp' => 'nullable|string|max:20',
        ]);

        $user = Auth::user();
        $atlet = Atlet::where('user_id', $user->id)->firstOrFail();
        
        $atlet->update([
            'nama_lengkap' => $request->nama_lengkap,
            'no_hp' => $request->no_hp,
        ]);
        
        $user->update([
            'name' => $request->nama_lengkap,
            'email' => $request->email,
        ]);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui');
    }
    public function updateBiodata(Request $request)
    {
        $request->validate([
            'gender' => 'required|in:putra,putri',
            'nik' => 'nullable|string|max:16',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'agama' => 'nullable|string|max:50',
            'tinggi_badan' => 'nullable|numeric',
            'berat_badan' => 'nullable|numeric',
            'nama_ayah' => 'nullable|string|max:150',
            'nama_ibu' => 'nullable|string|max:150',
            'asal_sekolah' => 'nullable|string|max:200',
            'asal_pembinaan' => 'nullable|string|max:200',
            'nama_pembinaan' => 'nullable|string|max:200',
            'nisn' => 'nullable|string|max:20',
            'bpjs_kesehatan' => 'nullable|string|max:50',
            'bpjs_ketenagakerjaan' => 'nullable|string|max:50',
            'provinsi_kode' => 'nullable|string',
            'kabupaten_kode' => 'nullable|string',
            'kecamatan_kode' => 'nullable|string',
            'desa_kode' => 'nullable|string',
            'alamat_detail' => 'nullable|string',
        ]);

        $user = Auth::user();
        $atlet = Atlet::where('user_id', $user->id)->firstOrFail();

        $atlet->update($request->all());

        return redirect()->back()->with('success', 'Biodata berhasil diperbarui');
    }
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user = Auth::user();
        $atlet = Atlet::where('user_id', $user->id)->firstOrFail();
        if ($atlet->foto && \Storage::disk('public')->exists($atlet->foto)) {
            \Storage::disk('public')->delete($atlet->foto);
        }
        $path = $request->file('foto')->store('atlet-foto', 'public');
        $atlet->update(['foto' => $path]);
        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui');
    }
    public function updateCover(Request $request)
{
    $request->validate([
        'cover_foto' => 'required|image|mimes:jpeg,png,jpg|max:2048'
    ]);

    $atlet = Auth::user()->atlet;
    
    if (!$atlet) {
        return response()->json([
            'success' => false,
            'message' => 'Data atlet tidak ditemukan'
        ], 404);
    }

    try {
        if ($atlet->cover_foto && Storage::exists('public/' . $atlet->cover_foto)) {
            Storage::delete('public/' . $atlet->cover_foto);
        }
        $path = $request->file('cover_foto')->store('covers', 'public');
        
        $atlet->update([
            'cover_foto' => $path
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cover berhasil diupdate',
            'cover_url' => asset('storage/' . $path)
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengupload cover: ' . $e->getMessage()
        ], 500);
    }
}
    private function getAtlet()
    {
        $user = Auth::user();
        return Atlet::where('user_id', $user->id)
            ->with(['cabor', 'nomor', 'spesialis', 'kategori', 'provinsi', 'kabupaten', 'kecamatan', 'desa'])
            ->firstOrFail();
    }
    private function getOverviewData($atlet)
    {
        $periodesFisik = AtletTesPeriodeFisikUmum::where('atlet_id', $atlet->id)
            ->orderByDesc('tanggal_tes')
            ->take(3)
            ->get();

        $periodesHasil = AtletTesPeriode::where('atlet_id', $atlet->id)
            ->orderByDesc('tanggal_tes')
            ->take(3)
            ->get();

        $statPrestasi = \DB::table('atlet_prestasis')
            ->select('prestasi', \DB::raw('COUNT(*) AS total'))
            ->where('atlet_id', $atlet->id)
            ->groupBy('prestasi')
            ->get();
            
        $periodeLatest = AtletTesPeriodeFisikUmum::where('atlet_id', $atlet->id)
            ->orderByDesc('tanggal_tes')
            ->first();

        $periodePrev = AtletTesPeriodeFisikUmum::where('atlet_id', $atlet->id)
            ->orderByDesc('tanggal_tes')
            ->skip(1)
            ->first();

        $chartData = null;
        if ($periodeLatest) {
            $chartData = $this->prepareChartData($atlet, $periodeLatest, $periodePrev);
        }

        return [
            'periodes' => $periodesFisik,
            'periodesHasil' => $periodesHasil,
            'statPrestasi' => $statPrestasi,
            'periodeLatest' => $periodeLatest,
            'periodePrev' => $periodePrev,
            'chartData' => $chartData,
        ];
    }
    private function getFisikUmumData($atlet)
    {
        $periodes = AtletTesPeriodeFisikUmum::where('atlet_id', $atlet->id)
            ->with(['nilai.item'])
            ->orderByDesc('tanggal_tes')
            ->paginate(10);

        return [
            'periodes' => $periodes,
        ];
    }
    private function getHasilTesData($atlet)
    {
        $periodes = AtletTesPeriode::where('atlet_id', $atlet->id)
            ->with(['hasil.item', 'dokumen'])
            ->orderByDesc('tanggal_tes')
            ->paginate(10);

        return [
            'periodes' => $periodes,
        ];
    }
    private function getGrafikData($atlet)
    {
        $periodeLatest = AtletTesPeriodeFisikUmum::where('atlet_id', $atlet->id)
            ->orderByDesc('tanggal_tes')
            ->first();

        $periodePrev = AtletTesPeriodeFisikUmum::where('atlet_id', $atlet->id)
            ->orderByDesc('tanggal_tes')
            ->skip(1)
            ->first();

        $chartData = null;
        if ($periodeLatest) {
            $chartData = $this->prepareChartData($atlet, $periodeLatest, $periodePrev);
        }

        return [
            'periodeLatest' => $periodeLatest,
            'periodePrev' => $periodePrev,
            'chartData' => $chartData,
        ];
    }
    private function getHeadToHeadData($atlet, $request)
    {
        $periodeLatestAtlet = AtletTesPeriodeFisikUmum::where('atlet_id', $atlet->id)
            ->orderByDesc('tanggal_tes')
            ->first();

        if (!$periodeLatestAtlet) {
            return [
                'periodeLatestAtlet' => null,
                'chartAtlet' => null,
                'kompetitors' => [],
            ];
        }

        $kategori = TesFisikUmum::with('items')->orderBy('nama_kategori')->get();

        $nilaiAtlet = AtletTesFisikUmumNilai::where('periode_id', $periodeLatestAtlet->id)
            ->where('atlet_id', $atlet->id)
            ->get()
            ->keyBy('item_id');

        $labels = [];
        $dataAtlet = [];

        foreach ($kategori as $kat) {
            foreach ($kat->items as $item) {
                $labels[] = $item->nama_item;
                $dataAtlet[] = isset($nilaiAtlet[$item->id])
                    ? floatval($nilaiAtlet[$item->id]->nilai)
                    : null;
            }
        }

        $chartAtlet = [
            'labels' => $labels,
            'dataAtlet' => $dataAtlet,
        ];

        $kompetitors = Kompetitor::where('cabor_id', $atlet->cabor_id)
            ->where('gender', $atlet->gender)
            ->orderBy('nama_lengkap')
            ->get();

        $data = [
            'periodeLatestAtlet' => $periodeLatestAtlet,
            'chartAtlet' => $chartAtlet,
            'kompetitors' => $kompetitors,
        ];
        
        if ($request->compare) {
            $kompetitorSelected = Kompetitor::findOrFail($request->compare);

            $periodeLatestKompetitor = KompetitorTesPeriodeFisikUmum::where('kompetitor_id', $kompetitorSelected->id)
                ->orderByDesc('tanggal_tes')
                ->first();

            $nilaiKompetitor = [];

            if ($periodeLatestKompetitor) {
                $nilaiKompetitor = KompetitorTesFisikUmumNilai::where('periode_id', $periodeLatestKompetitor->id)
                    ->get()
                    ->keyBy('item_id');
            }

            $dataKompetitor = [];
            foreach ($kategori as $kat) {
                foreach ($kat->items as $item) {
                    $dataKompetitor[] = isset($nilaiKompetitor[$item->id])
                        ? floatval($nilaiKompetitor[$item->id]->nilai)
                        : null;
                }
            }

            $chartCompare = [
                'labels' => $labels,
                'dataAtlet' => $dataAtlet,
                'dataKompetitor' => $dataKompetitor,
            ];

            $data['kompetitorSelected'] = $kompetitorSelected;
            $data['periodeLatestKompetitor'] = $periodeLatestKompetitor;
            $data['chartCompare'] = $chartCompare;
        }

        return $data;
    }
    private function getPrestasiData($atlet)
    {
        $statPrestasi = \DB::table('atlet_prestasis')
            ->select('prestasi', \DB::raw('COUNT(*) AS total'))
            ->where('atlet_id', $atlet->id)
            ->groupBy('prestasi')
            ->get();

        return [
            'statPrestasi' => $statPrestasi,
        ];
    }
    private function prepareChartData($atlet, $periodeLatest, $periodePrev = null)
    {
        $kategori = TesFisikUmum::with('items')
            ->orderBy('nama_kategori')
            ->get();

        $valsLatest = [];
        if ($periodeLatest) {
            $valsLatest = AtletTesFisikUmumNilai::where('periode_id', $periodeLatest->id)
                ->where('atlet_id', $atlet->id)
                ->get()
                ->keyBy('item_id');
        }

        $valsPrev = [];
        if ($periodePrev) {
            $valsPrev = AtletTesFisikUmumNilai::where('periode_id', $periodePrev->id)
                ->where('atlet_id', $atlet->id)
                ->get()
                ->keyBy('item_id');
        }

        $labels = [];
        $dataLatest = [];
        $dataPrev = [];

        foreach ($kategori as $kat) {
            foreach ($kat->items as $item) {
                $itemId = $item->id;
                $latest = $valsLatest[$itemId]->nilai ?? null;
                $prev = $valsPrev[$itemId]->nilai ?? null;

                if (!is_numeric($latest) && !is_numeric($prev)) {
                    continue;
                }

                $labels[] = $item->nama_item;
                $dataLatest[] = $latest !== null ? floatval($latest) : null;
                $dataPrev[] = $prev !== null ? floatval($prev) : null;
            }
        }

        return [
            'labels' => $labels,
            'dataLatest' => $dataLatest,
            'dataPrev' => $dataPrev,
        ];
    }
}