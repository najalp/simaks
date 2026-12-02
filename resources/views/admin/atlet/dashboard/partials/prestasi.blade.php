{{-- resources/views/admin/atlet/dashboard/partials/prestasi.blade.php --}}
<div class="content-section">
    <div class="section-header">
        <h3 class="section-title">
            <i class="fas fa-trophy"></i>
            Prestasi
        </h3>
    </div>

    @if(isset($statPrestasi) && $statPrestasi->count() > 0)
        <div class="prestasi-summary">
            <div class="summary-cards">
                @foreach($statPrestasi as $stat)
                    <div class="summary-card {{ strtolower($stat->prestasi) }}">
                        <div class="card-icon">
                            @if(strtolower($stat->prestasi) === 'emas')
                                <i class="fas fa-medal"></i>
                            @elseif(strtolower($stat->prestasi) === 'perak')
                                <i class="fas fa-medal"></i>
                            @elseif(strtolower($stat->prestasi) === 'perunggu')
                                <i class="fas fa-medal"></i>
                            @else
                                <i class="fas fa-trophy"></i>
                            @endif
                        </div>
                        <div class="card-content">
                            <h4>{{ $stat->total }}</h4>
                            <p>{{ ucfirst($stat->prestasi) }}</p>
                        </div>
                    </div>
                @endforeach
                
                <div class="summary-card total">
                    <div class="card-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="card-content">
                        <h4>{{ $statPrestasi->sum('total') }}</h4>
                        <p>Total Prestasi</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Grafik Prestasi --}}
        <div class="chart-container">
            <h4 class="chart-title">Grafik Prestasi per Tahun</h4>
            <canvas id="prestasiChart"></canvas>
        </div>

        {{-- Tabel Detail Prestasi --}}
        @if($atlet->prestasis->count() > 0)
            <div class="prestasi-table-container">
                <h4 class="table-title">Detail Prestasi</h4>
                <div class="table-responsive">
                    <table class="prestasi-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tahun</th>
                                <th>Kejuaraan</th>
                                <th>Jenis</th>
                                <th>Event</th>
                                <th>Cabor</th>
                                <th>Nomor</th>
                                <th>Prestasi</th>
                                <th>Tempat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($atlet->prestasis->sortByDesc('tahun') as $index => $prestasi)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $prestasi->tahun }}</td>
                                    <td>{{ $prestasi->kejuaraan->nama_kejuaraan ?? '-' }}</td>
                                    <td>{{ $prestasi->jenis->nama_jenis ?? '-' }}</td>
                                    <td>{{ $prestasi->event }}</td>
                                    <td>{{ $prestasi->cabor->nama_cabor ?? '-' }}</td>
                                    <td>{{ $prestasi->caborNomor->nomor ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-{{ strtolower($prestasi->prestasi) }}">
                                            {{ ucfirst($prestasi->prestasi) }}
                                        </span>
                                    </td>
                                    <td>{{ $prestasi->tempat ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @else
        <div class="empty-state">
            <i class="fas fa-trophy"></i>
            <h3>Belum Ada Prestasi</h3>
            <p>Data prestasi belum tersedia untuk atlet ini.</p>
        </div>
    @endif
</div>

<style>
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.prestasi-summary {
    margin-bottom: 2rem;
}

.summary-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 1rem;
}

.summary-card {
    background: white;
    border-radius: 8px;
    padding: 1.25rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    border: 1px solid #dee2e6;
    transition: transform 0.2s;
}

.summary-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.summary-card.emas {
    background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
    color: white;
    border: none;
}

.summary-card.perak {
    background: linear-gradient(135deg, #C0C0C0 0%, #A9A9A9 100%);
    color: white;
    border: none;
}

.summary-card.perunggu {
    background: linear-gradient(135deg, #CD7F32 0%, #B87333 100%);
    color: white;
    border: none;
}

.summary-card.total {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
}

.card-icon {
    font-size: 2rem;
}

.card-content h4 {
    margin: 0;
    font-size: 1.75rem;
    font-weight: 700;
}

.card-content p {
    margin: 0.25rem 0 0;
    font-size: 0.875rem;
    opacity: 0.9;
}

/* Chart Container */
.chart-container {
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 1.5rem;
    margin-bottom: 2rem;
}

.chart-title {
    margin: 0 0 1.5rem;
    font-size: 1.1rem;
    color: #212529;
    font-weight: 600;
}

#prestasiChart {
    max-height: 300px;
}

/* Table Styles */
.prestasi-table-container {
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 1.5rem;
    margin-bottom: 2rem;
}

.table-title {
    margin: 0 0 1rem;
    font-size: 1.1rem;
    color: #212529;
    font-weight: 600;
}

.table-responsive {
    overflow-x: auto;
}

.prestasi-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.875rem;
}

.prestasi-table thead {
    background: #f8f9fa;
}

.prestasi-table th {
    padding: 0.75rem;
    text-align: left;
    font-weight: 600;
    color: #495057;
    border-bottom: 2px solid #dee2e6;
    white-space: nowrap;
}

.prestasi-table td {
    padding: 0.75rem;
    border-bottom: 1px solid #dee2e6;
    color: #212529;
}

.prestasi-table tbody tr:hover {
    background: #f8f9fa;
}

.prestasi-table tbody tr:last-child td {
    border-bottom: none;
}

.badge {
    padding: 0.25rem 0.75rem;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 600;
    display: inline-block;
}

.badge-emas {
    background: #FFD700;
    color: #8B6914;
}

.badge-perak {
    background: #C0C0C0;
    color: #505050;
}

.badge-perunggu {
    background: #CD7F32;
    color: white;
}

.empty-state {
    text-align: center;
    padding: 3rem 1rem;
    color: #6c757d;
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
    color: #dee2e6;
}

.empty-state h3 {
    margin-bottom: 0.5rem;
    color: #495057;
}
</style>

@if(isset($statPrestasi) && $statPrestasi->count() > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Prepare data for chart
    const prestasiData = @json($atlet->prestasis);
    
    // Group by year and prestasi type
    const yearData = {};
    
    prestasiData.forEach(item => {
        const year = item.tahun;
        const prestasi = item.prestasi.toLowerCase();
        
        if (!yearData[year]) {
            yearData[year] = {
                emas: 0,
                perak: 0,
                perunggu: 0
            };
        }
        
        if (prestasi === 'emas' || prestasi === 'perak' || prestasi === 'perunggu') {
            yearData[year][prestasi]++;
        }
    });
    
    // Sort years
    const years = Object.keys(yearData).sort();
    
    const emasData = years.map(year => yearData[year].emas);
    const perakData = years.map(year => yearData[year].perak);
    const perungguData = years.map(year => yearData[year].perunggu);
    
    // Create chart
    const ctx = document.getElementById('prestasiChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: years,
                datasets: [
                    {
                        label: 'Emas',
                        data: emasData,
                        backgroundColor: '#FFD700',
                        borderColor: '#FFA500',
                        borderWidth: 1
                    },
                    {
                        label: 'Perak',
                        data: perakData,
                        backgroundColor: '#C0C0C0',
                        borderColor: '#A9A9A9',
                        borderWidth: 1
                    },
                    {
                        label: 'Perunggu',
                        data: perungguData,
                        backgroundColor: '#CD7F32',
                        borderColor: '#B87333',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.parsed.y + ' medali';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        stacked: false,
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        stacked: false,
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        },
                        grid: {
                            color: '#e9ecef'
                        }
                    }
                }
            }
        });
    }
});
</script>
@endif