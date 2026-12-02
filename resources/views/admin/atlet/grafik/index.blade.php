{{-- resources/views/admin/atlet/grafik/index.blade.php --}}

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">
            Grafik Perkembangan Tes Fisik Umum — {{ $atlet->nama_lengkap }}
        </h4>
    </div>

    @if(!$periodeLatest && !$periodePrev)
        <div class="alert alert-warning">
            Belum ada periode tes untuk atlet ini.
        </div>

    @else

        <div class="mb-3 text-muted small">
            Periode terbaru:
            @if($periodeLatest)
                <strong>{{ \Carbon\Carbon::parse($periodeLatest->tanggal_tes)->format('d M Y') }}</strong>
            @else
                <em>- tidak ada -</em>
            @endif

            &nbsp;/&nbsp;

            Periode sebelumnya:
            @if($periodePrev)
                <strong>{{ \Carbon\Carbon::parse($periodePrev->tanggal_tes)->format('d M Y') }}</strong>
            @else
                <em>- tidak ada -</em>
            @endif
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body">

                <h5 class="mb-3">Grafik Radar Tes Fisik Umum</h5>

                <div style="height:520px;">
                    <canvas id="radar-all-items"
                        data-labels="{{ json_encode($chartData['labels']) }}"
                        data-latest="{{ json_encode($chartData['dataLatest']) }}"
                        data-prev="{{ json_encode($chartData['dataPrev']) }}">
                    </canvas>
                </div>

            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body">

                <h5 class="mb-3">Grafik Bar Tes Fisik Umum</h5>

                <div style="height:520px;">
                    <canvas id="bar-all-items"
                        data-labels="{{ json_encode($chartData['labels']) }}"
                        data-latest="{{ json_encode($chartData['dataLatest']) }}"
                        data-prev="{{ json_encode($chartData['dataPrev']) }}">
                    </canvas>
                </div>

            </div>
        </div>

    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    function parseAttr(el, key) {
        try {
            const raw = el.getAttribute(key);
            return raw ? JSON.parse(raw) : [];
        } catch {
            return [];
        }
    }

    const canvas = document.getElementById('radar-all-items');
    if (canvas) {

        const labels = parseAttr(canvas, 'data-labels');
        const latest = parseAttr(canvas, 'data-latest').map(v => v !== null ? Number(v) : null);
        const prev   = parseAttr(canvas, 'data-prev').map(v => v !== null ? Number(v) : null);

        const datasets = [
            {
                label: 'Periode terbaru',
                data: latest,
                fill: true,
                backgroundColor: 'rgba(54, 162, 235, 0.12)',
                borderColor: 'rgba(54, 162, 235, 1)',
                pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                pointRadius: 3,
                spanGaps: true
            }
        ];

        if (prev.some(v => v !== null)) {
            datasets.push({
                label: 'Periode sebelumnya',
                data: prev,
                fill: true,
                backgroundColor: 'rgba(255, 159, 64, 0.10)',
                borderColor: 'rgba(255, 159, 64, 0.95)',
                pointBackgroundColor: 'rgba(255, 159, 64, 0.95)',
                pointRadius: 3,
                spanGaps: true
            });
        }

        new Chart(canvas.getContext('2d'), {
            type: 'radar',
            data: { labels: labels, datasets: datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    r: {
                        ticks: { beginAtZero: true },
                        pointLabels: { font: { size: 11 }}
                    }
                },
                plugins: { legend: { position: 'top' }}
            }
        });
    }

    const barCanvas = document.getElementById('bar-all-items');
    if (barCanvas) {

        const labelsBar = parseAttr(barCanvas, 'data-labels');
        const latestBar = parseAttr(barCanvas, 'data-latest').map(v => v !== null ? Number(v) : null);
        const prevBar   = parseAttr(barCanvas, 'data-prev').map(v => v !== null ? Number(v) : null);

        new Chart(barCanvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: labelsBar,
                datasets: [
                    {
                        label: 'Periode Terbaru',
                        data: latestBar,
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Periode Sebelumnya',
                        data: prevBar,
                        backgroundColor: 'rgba(255, 159, 64, 0.6)',
                        borderColor: 'rgba(255, 159, 64, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { stacked: false },
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                },
                plugins: {
                    legend: { position: 'top' }
                }
            }
        });
    }

});
</script>
@endpush
