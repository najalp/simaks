{{-- resources/views/admin/atlet/headtohead/index.blade.php --}}

@php
    if (!isset($kompetitors)) {
        $userAuth = auth()->user();
        $kompQuery = \App\Models\Kompetitor::query();
        
        if ($userAuth->hasRole('pemprov') && $userAuth->kode_pemprov) {
            $pemprovId = intval(substr($userAuth->kode_pemprov, -3));
            $kompQuery->whereHas('cabors', function($q) use ($pemprovId) {
                $q->where('cabors.pengurus_pbs_id', $pemprovId);
            });
        } elseif ($userAuth->hasRole('cabor') && $userAuth->kode_cabor) {
            $caborId = intval(substr($userAuth->kode_cabor, -3));
            $kompQuery->whereHas('cabors', function($q) use ($caborId) {
                $q->where('cabors.id', $caborId);
            });
        } elseif ($userAuth->hasRole('pelatih')) {
            $pelatihId = \App\Models\Pelatih::where('user_id', $userAuth->id)->value('id') ?? 0;
            $pelatihCaborIds = \App\Models\Pelatih::with('cabors')->find($pelatihId)?->cabors->pluck('id')->toArray() ?? [];
            if (!empty($pelatihCaborIds)) {
                $kompQuery->whereHas('cabors', function($q) use ($pelatihCaborIds) {
                    $q->whereIn('cabors.id', $pelatihCaborIds);
                });
            } else {
                $kompQuery->where('id', 0); 
            }
        }
        $kompetitors = $kompQuery->orderBy('nama_lengkap')->get();
    }

    $kompetitorSelected = null;
    $chartCompare = null;
    $periodeLatestAtlet = null;
    $periodeLatestKompetitor = null;

    if (request('compare')) {
        $compareId = request('compare');
        $kompetitorSelected = \App\Models\Kompetitor::with(['cabors', 'nomors', 'spesialisasis'])->find($compareId);

        if ($kompetitorSelected) {
            
            $periodeLatestAtlet = \App\Models\AtletTesPeriode::where('atlet_id', $atlet->id)
                ->orderBy('tanggal_tes', 'desc')
                ->first();

            $periodeLatestKompetitor = \Illuminate\Support\Facades\DB::table('kompetitor_tes_periode')
                ->where('kompetitor_id', $kompetitorSelected->id)
                ->orderBy('tanggal_tes', 'desc')
                ->first();

            $labels = [];
            $dataAtlet = [];
            $dataKompetitor = [];

            if ($periodeLatestAtlet) {
                $nilaiAtlet = \App\Models\AtletHasilTes::with('item')
                    ->where('periode_id', $periodeLatestAtlet->id)
                    ->get();

                foreach ($nilaiAtlet as $na) {
                    // Ambil nama tes otomatis dari Model, jika kosong pakai ID-nya
                    $labels[] = $na->item ? $na->item->nama_tes : 'Item ' . $na->item_id;
                    $dataAtlet[] = floatval($na->nilai);

                    $nilaiKomp = 0;
                    if ($periodeLatestKompetitor) {
                        $nk = \Illuminate\Support\Facades\DB::table('kompetitor_hasil_tes')
                            ->where('periode_id', $periodeLatestKompetitor->id)
                            ->where('item_id', $na->item_id) 
                            ->first();
                        if ($nk) {
                            $nilaiKomp = floatval($nk->nilai);
                        }
                    }
                    $dataKompetitor[] = $nilaiKomp;
                }
            } 

            elseif ($periodeLatestKompetitor) {
                 $nilaiKomp = \Illuminate\Support\Facades\DB::table('kompetitor_hasil_tes')
                    ->where('periode_id', $periodeLatestKompetitor->id)
                    ->get();
                    
                 foreach ($nilaiKomp as $nk) {
                    // Ambil nama item tes via Model TesFisikCabor
                    $itemTes = \App\Models\TesFisikCabor::find($nk->item_id);
                    $labels[] = $itemTes ? $itemTes->nama_tes : 'Item ' . $nk->item_id;
                    $dataKompetitor[] = floatval($nk->nilai);
                    $dataAtlet[] = 0; 
                 }
            }

            if (empty($labels)) {
                $labels = ['Belum Ada Tes'];
                $dataAtlet = [0];
                $dataKompetitor = [0];
            }

            $chartCompare = [
                'labels' => $labels,
                'dataAtlet' => $dataAtlet,
                'dataKompetitor' => $dataKompetitor
            ];
        }
    }
@endphp

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">
            Head to Head — {{ $atlet->nama_lengkap }}
        </h4>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <h5 class="mb-3">Pilih Kompetitor Pembanding</h5>

            <form method="GET" action="{{ route('admin.atlet.show', $atlet->id) }}">
                <input type="hidden" name="tab" value="headtohead">

                <div class="row g-3 align-items-end">

                    <div class="col-md-6">
                        <label class="form-label">Kompetitor</label>
                        <select name="compare" class="form-select" onchange="this.form.submit()">
                            <option value="" disabled selected>-- Pilih Kompetitor --</option>
                            @foreach($kompetitors as $k)
                                <option value="{{ $k->id }}" {{ request('compare') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    @if(request('compare'))
                    <div class="col-md-3">
                        <a href="{{ route('admin.atlet.show', ['atlet' => $atlet->id, 'tab' => 'headtohead']) }}"
                           class="btn btn-secondary w-100">
                            Reset Pilihan
                        </a>
                    </div>
                    @endif

                </div>
            </form>

        </div>
    </div>

    @if(request('compare') && $kompetitorSelected)
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">

            <div class="row align-items-center">
                
                <div class="col-md-3 text-center">
                    <img src="{{ $kompetitorSelected->foto 
                                ? asset('storage/'.$kompetitorSelected->foto) 
                                : asset('admin/assets/img/iconuser.png') }}"
                        class="rounded border shadow-sm"
                        style="width:160px;height:160px;object-fit:cover;">
                </div>

                <div class="col-md-9">
                    <h3 class="fw-bold text-uppercase mb-1">
                        {{ $kompetitorSelected->nama_lengkap }}
                    </h3>

                    <p class="text-muted mb-2">
                        <strong>Gender:</strong> {{ ucfirst($kompetitorSelected->gender) }}
                        <span class="mx-2">|</span>
                        <strong>Lahir:</strong> 
                        {{ $kompetitorSelected->tempat_lahir }},
                        {{ $kompetitorSelected->tanggal_lahir }}
                    </p>

                    <p class="mb-1">
                        <strong>Cabor:</strong> 
                        {{ $kompetitorSelected->cabors->first()->nama_cabor ?? '-' }}
                    </p>

                    <p class="mb-1">
                        <strong>Nomor:</strong> 
                        {{ $kompetitorSelected->nomors->first()->no_cabor ?? '-' }}
                    </p>

                    <p class="mb-0">
                        <strong>Spesialis:</strong> 
                        {{ $kompetitorSelected->spesialisasis->first()->spesialis ?? '-' }}
                    </p>
                </div>

            </div>

        </div>
    </div>
    @endif

    @if(request('compare') && $chartCompare)

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <h5 class="mb-3 text-center fw-bold text-primary">
                Grafik Perbandingan Kecabangan: {{ $atlet->nama_lengkap }} vs {{ $kompetitorSelected->nama_lengkap }}
            </h5>

            <div class="mb-4 text-center text-muted small bg-light p-2 rounded border">
                Periode Tes Atlet Terakhir:
                <strong>{{ $periodeLatestAtlet ? \Carbon\Carbon::parse($periodeLatestAtlet->tanggal_tes)->translatedFormat('d F Y') : 'Belum Ada Data' }}</strong>
                &nbsp;|&nbsp;
                Periode Tes Kompetitor Terakhir:
                <strong>{{ $periodeLatestKompetitor ? \Carbon\Carbon::parse($periodeLatestKompetitor->tanggal_tes)->translatedFormat('d F Y') : 'Belum Ada Data' }}</strong>
            </div>

            @if($chartCompare['labels'][0] == 'Belum Ada Tes')
                <div class="alert alert-warning text-center">
                    <i class="fas fa-exclamation-triangle fa-2x mb-2 opacity-50"></i><br>
                    Kedua atlet belum memiliki riwayat penilaian Tes Fisik Cabor yang dapat dibandingkan.
                </div>
            @else
                <div class="row">
                    <div class="col-md-6 d-flex justify-content-center align-items-center mb-4">
                        <div style="height:350px; width:100%; max-width:400px;">
                            <canvas id="radar-h2h"
                                    data-labels="{{ json_encode($chartCompare['labels']) }}"
                                    data-atlet="{{ json_encode($chartCompare['dataAtlet']) }}"
                                    data-komp="{{ json_encode($chartCompare['dataKompetitor']) }}">
                            </canvas>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex justify-content-center align-items-center mb-4 border-start">
                        <div style="height:350px; width:100%;">
                            <canvas id="bar-h2h"
                                    data-labels="{{ json_encode($chartCompare['labels']) }}"
                                    data-atlet="{{ json_encode($chartCompare['dataAtlet']) }}"
                                    data-komp="{{ json_encode($chartCompare['dataKompetitor']) }}">
                            </canvas>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>

    @elseif(!request('compare'))
        <div class="alert alert-info shadow-sm border-0 border-start border-info border-5">
            <i class="fas fa-info-circle me-2"></i> Silakan pilih kompetitor dari *dropdown* di atas untuk menampilkan grafik perbandingan Head to Head.
        </div>
    @endif

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    function parseJson(el, key) {
        try { return JSON.parse(el.getAttribute(key)); }
        catch { return []; }
    }

    const radH2H = document.getElementById('radar-h2h');
    if (radH2H) {
        const labels = parseJson(radH2H, 'data-labels');
        const atlet = parseJson(radH2H, 'data-atlet');
        const komp  = parseJson(radH2H, 'data-komp');

        new Chart(radH2H.getContext('2d'), {
            type: 'radar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: "{{ $atlet->nama_lengkap }} (Atlet)",
                        data: atlet,
                        fill: true,
                        backgroundColor: 'rgba(54,162,235,0.2)',
                        borderColor: 'rgba(54,162,235,1)',
                        pointBackgroundColor: 'rgba(54,162,235,1)',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: 'rgba(54,162,235,1)'
                    },
                    {
                        label: "{{ $kompetitorSelected->nama_lengkap ?? 'Kompetitor' }}",
                        data: komp,
                        fill: true,
                        backgroundColor: 'rgba(255,99,132,0.2)',
                        borderColor: 'rgba(255,99,132,1)',
                        pointBackgroundColor: 'rgba(255,99,132,1)',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: 'rgba(255,99,132,1)'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { 
                    r: { 
                        angleLines: { display: true },
                        suggestedMin: 0
                    }
                },
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

    const barH2H = document.getElementById('bar-h2h');
    if (barH2H) {
        const labels = parseJson(barH2H, 'data-labels');
        const atlet = parseJson(barH2H, 'data-atlet');
        const komp  = parseJson(barH2H, 'data-komp');

        new Chart(barH2H.getContext('2d'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: "{{ $atlet->nama_lengkap }}",
                        data: atlet,
                        backgroundColor: 'rgba(54,162,235,0.7)',
                        borderColor: 'rgba(54,162,235,1)',
                        borderWidth: 1
                    },
                    {
                        label: "{{ $kompetitorSelected->nama_lengkap ?? 'Kompetitor' }}",
                        data: komp,
                        backgroundColor: 'rgba(255,99,132,0.7)',
                        borderColor: 'rgba(255,99,132,1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true }},
                plugins: { legend: { position: 'bottom' }}
            }
        });
    }
});
</script>
@endpush