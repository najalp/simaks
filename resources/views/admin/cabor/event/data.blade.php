{{-- resources/views/admin/cabor/event/data.blade.php --}}

@php
    use App\Models\EventCaborNomor;
    use App\Models\EventCaborNomorSpesialis;

    $eventsForCabor = \App\Models\Event::whereHas('eventCabors', fn($q) =>
        $q->where('cabor_id', $cabor->id)
    )->with(['eventCabors' => function($q) use ($cabor) {
        $q->where('cabor_id', $cabor->id)
          ->with(['nomors.spesialis']);
    }])->get();

    $medaliPerTahun = \App\Models\EventCaborNomorSpesialisAtlet::selectRaw('
            YEAR(created_at) as tahun,
            SUM(CASE WHEN medali = "emas" THEN 1 ELSE 0 END) as emas,
            SUM(CASE WHEN medali = "perak" THEN 1 ELSE 0 END) as perak,
            SUM(CASE WHEN medali = "perunggu" THEN 1 ELSE 0 END) as perunggu
        ')
        ->whereHas('eventCaborNomorSp.eventCaborNomor.eventCabor', fn($q) =>
            $q->where('cabor_id', $cabor->id)
        )
        ->groupBy('tahun')
        ->orderBy('tahun')
        ->get();

    $rawLaporan = \App\Models\EventCaborNomorSpesialisAtlet::with([
        'atlet',
        'eventCaborNomorSp.spesialis',
        'eventCaborNomorSp.eventCaborNomor.nomor',
        'eventCaborNomorSp.eventCaborNomor.eventCabor.cabor',
        'eventCaborNomorSp.eventCaborNomor.eventCabor.event',
        'nomor' 
    ])
    ->whereHas('eventCaborNomorSp.eventCaborNomor.eventCabor', fn($q) =>
        $q->where('cabor_id', $cabor->id)
    )
    ->orderBy('event_id')
    ->get();

    $laporanCabor = $rawLaporan->map(function ($row) {

        $nomorName = '-';
        $spesialisName = '-';

        if (!empty($row->event_cabor_nomor_sp_id) && $row->relationLoaded('eventCaborNomorSp') && $row->eventCaborNomorSp) {
            if ($row->eventCaborNomorSp->relationLoaded('eventCaborNomor') && $row->eventCaborNomorSp->eventCaborNomor) {
                $nomorName = $row->eventCaborNomorSp->eventCaborNomor->nomor->nama_nomor
                    ?? $row->eventCaborNomorSp->eventCaborNomor->nomor->no_cabor
                    ?? '-';
            }
            $spesialisName = $row->eventCaborNomorSp->spesialis->nama_spesialis ?? ($row->eventCaborNomorSp->spesialis->spesialis ?? '-');
        }

        if (($nomorName === '-' || $nomorName === null) && !empty($row->event_cabor_nomor_id)) {

            if ($row->relationLoaded('eventCaborNomorSp') && $row->eventCaborNomorSp && $row->eventCaborNomorSp->eventCaborNomor) {
                $nomorName = $row->eventCaborNomorSp->eventCaborNomor->nomor->nama_nomor
                    ?? $row->eventCaborNomorSp->eventCaborNomor->nomor->no_cabor
                    ?? '-';
            } else {
                // fallback DB lookup sekali-per-row (safe)
                $ecn = EventCaborNomor::with('nomor')->find($row->event_cabor_nomor_id);
                if ($ecn && $ecn->nomor) {
                    $nomorName = $ecn->nomor->nama_nomor ?? $ecn->nomor->no_cabor ?? '-';
                }
            }
        }

        if (($spesialisName === '-' || $spesialisName === null) && !empty($row->event_cabor_nomor_sp_id)) {
            if ($row->relationLoaded('eventCaborNomorSp') && $row->eventCaborNomorSp && $row->eventCaborNomorSp->spesialis) {
                $spesialisName = $row->eventCaborNomorSp->spesialis->nama_spesialis ?? '-';
            } else {
                $ecs = EventCaborNomorSpesialis::with('spesialis')->find($row->event_cabor_nomor_sp_id);
                if ($ecs && $ecs->spesialis) {
                    $spesialisName = $ecs->spesialis->nama_spesialis ?? '-';
                }
            }
        }

        if (($nomorName === '-' || $nomorName === null) && $row->relationLoaded('nomor') && $row->nomor) {
            $nomorName = $row->nomor->nama_nomor ?? $row->nomor->no_cabor ?? '-';
        }

        $eventNama = $row->eventCabor ? ($row->eventCabor->event->nama_event ?? '-') : (
            $row->eventCaborNomorSp->eventCaborNomor->eventCabor->event->nama_event ?? '-'
        );

        $periode = '-';
        if ($row->relationLoaded('eventCaborNomorSp') && $row->eventCaborNomorSp
            && $row->eventCaborNomorSp->eventCaborNomor
            && $row->eventCaborNomorSp->eventCaborNomor->eventCabor
            && $row->eventCaborNomorSp->eventCaborNomor->eventCabor->event) {

            $ev = $row->eventCaborNomorSp->eventCaborNomor->eventCabor->event;
            $periode = ($ev->tanggal_mulai ?? '') . ' s/d ' . ($ev->tanggal_selesai ?? '');
        } elseif ($row->relationLoaded('event') && $row->event) {
            $periode = ($row->event->tanggal_mulai ?? '') . ' s/d ' . ($row->event->tanggal_selesai ?? '');
        }

        return [
            'event'     => $eventNama ?? '-',
            'periode'   => $periode,
            'nomor'     => $nomorName ?? '-',
            'spesialis' => $spesialisName ?? '-',
            'atlet'     => $row->atlet->nama_lengkap ?? '-',
            'medali'    => $row->medali ?? '-',
        ];
    });
@endphp

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold mb-0">
                <i class="fa fa-calendar-alt me-2"></i>
                Event Cabor: {{ $cabor->nama_cabor }}
            </h5>

            <a href="{{ route('admin.event.index') }}" class="btn btn-primary btn-sm">
                <i class="fa fa-list me-1"></i> Kelola Semua Event
            </a>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="fa fa-chart-line text-primary me-2"></i>
                    Grafik Perolehan Medali — {{ $cabor->nama_cabor }}
                </h6>
            </div>
            <div class="card-body">
                <canvas id="chartMedaliCabor" height="90"></canvas>
            </div>
        </div>

        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <button class="nav-link active"
                        data-bs-toggle="tab"
                        data-bs-target="#eventTabList">
                    <i class="fa fa-th-large me-1"></i> Event
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link"
                        data-bs-toggle="tab"
                        data-bs-target="#eventTabLaporan">
                    <i class="fa fa-file-alt me-1"></i> Laporan Event
                </button>
            </li>
        </ul>


        <div class="tab-content">

            <div class="tab-pane fade show active" id="eventTabList">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Event</th>
                                <th>Periode</th>
                                <th>Total Nomor</th>
                                <th>Total Spesialis</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($eventsForCabor as $item)
                                @php
                                    $eventCabor = $item->eventCabors->first();
                                    $totalNomor = $eventCabor ? $eventCabor->nomors->count() : 0;
                                    $totalSpesialis = $eventCabor ? $eventCabor->nomors->flatMap(fn($n) => $n->spesialis)->count() : 0;
                                @endphp

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td class="text-start fw-semibold">
                                        {{ $item->nama_event }}
                                    </td>

                                    <td class="text-muted">
                                        {{ $item->tanggal_mulai }} — {{ $item->tanggal_selesai }}
                                    </td>

                                    <td><span class="badge bg-primary px-3">{{ $totalNomor }}</span></td>

                                    <td><span class="badge bg-warning px-3">{{ $totalSpesialis }}</span></td>

                                    <td>
                                        <a href="{{ route('admin.event.cabor.index', $item->id) }}"
                                           class="btn btn-success btn-sm">
                                            <i class="fa fa-list"></i> Detail
                                        </a>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fa fa-info-circle me-1"></i>
                                        Belum ada event untuk cabor ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>

            <div class="tab-pane fade" id="eventTabLaporan">

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">
                            <i class="fa fa-file-alt me-2 text-primary"></i>
                            Laporan Event Cabor — {{ $cabor->nama_cabor }}
                        </h5>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">

                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-dark text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Event</th>
                                        <th>Periode</th>
                                        <th>Nomor</th>
                                        <th>Spesialis</th>
                                        <th>Atlet</th>
                                        <th>Medali</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($laporanCabor as $row)
                                        @php
                                            $badge = match(strtolower($row['medali'] ?? '')) {
                                                'emas'     => 'warning',
                                                'perak'    => 'secondary',
                                                'perunggu' => 'danger',
                                                default    => 'dark'
                                            };
                                        @endphp

                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>{{ $row['event'] }}</td>
                                            <td>{{ $row['periode'] }}</td>
                                            <td>{{ $row['nomor'] }}</td>
                                            <td>{{ $row['spesialis'] }}</td>
                                            <td>{{ $row['atlet'] }}</td>
                                            <td class="text-center">
                                                <span class="badge bg-{{ $badge }}">{{ $row['medali'] }}</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-3">
                                                Belum ada data laporan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>

                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const tahun    = @json($medaliPerTahun->pluck('tahun'));
    const emas     = @json($medaliPerTahun->pluck('emas'));
    const perak    = @json($medaliPerTahun->pluck('perak'));
    const perunggu = @json($medaliPerTahun->pluck('perunggu'));

    new Chart(document.getElementById('chartMedaliCabor'), {
        type: 'bar',
        data: {
            labels: tahun,
            datasets: [
                { label: "Emas",     data: emas,     backgroundColor: "gold" },
                { label: "Perak",    data: perak,    backgroundColor: "silver" },
                { label: "Perunggu", data: perunggu, backgroundColor: "#cd7f32" }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top' }},
            scales: { y: { beginAtZero: true }}
        }
    });
});
</script>
@endpush
