{{-- resources/views/admin/atlet/dashboard/partials/grafik.blade.php --}}
<div class="content-section">
    <div class="section-header">
        <h3 class="section-title">
            <i class="fas fa-chart-line"></i>
            Grafik Perkembangan
        </h3>
    </div>

    @if(isset($chartData) && count($chartData['labels']) > 0)
        <div class="chart-info mb-3">
            <div class="period-badges">
                @if($periodeLatest)
                    <span class="badge badge-primary">
                        <i class="fas fa-calendar"></i> 
                        Terbaru: {{ \Carbon\Carbon::parse($periodeLatest->tanggal_tes)->format('d M Y') }}
                    </span>
                @endif
                @if($periodePrev)
                    <span class="badge badge-secondary">
                        <i class="fas fa-calendar"></i> 
                        Sebelumnya: {{ \Carbon\Carbon::parse($periodePrev->tanggal_tes)->format('d M Y') }}
                    </span>
                @endif
            </div>
        </div>
        <div class="chart-wrapper mb-4">
            <div class="chart-header">
                <h4 class="chart-subtitle">
                    <i class="fas fa-chart-line"></i>
                    Grafik Perbandingan Periode
                </h4>
            </div>
            <div class="chart-container">
                <canvas id="performanceChart"></canvas>
            </div>
        </div>
        <div class="chart-wrapper">
            <div class="chart-header">
                <h4 class="chart-subtitle">
                    <i class="fas fa-radar"></i>
                    Grafik Radar Tes Fisik Umum
                </h4>
            </div>
            <div class="chart-container chart-container-radar">
                <canvas id="radarChart"></canvas>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('performanceChart').getContext('2d');
            
            const chartData = {
                labels: @json($chartData['labels']),
                datasets: [
                    {
                        label: 'Periode Terbaru',
                        data: @json($chartData['dataLatest']),
                        borderColor: '#007bff',
                        backgroundColor: 'rgba(0, 123, 255, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    },
                    @if($periodePrev)
                    {
                        label: 'Periode Sebelumnya',
                        data: @json($chartData['dataPrev']),
                        borderColor: '#6c757d',
                        backgroundColor: 'rgba(108, 117, 125, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }
                    @endif
                ]
            };

            new Chart(ctx, {
                type: 'line',
                data: chartData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
            const ctxRadar = document.getElementById('radarChart').getContext('2d');
            
            const radarData = {
                labels: @json($chartData['labels']),
                datasets: [
                    {
                        label: 'Periode Terbaru',
                        data: @json($chartData['dataLatest']),
                        borderColor: '#007bff',
                        backgroundColor: 'rgba(0, 123, 255, 0.2)',
                        borderWidth: 2,
                        pointBackgroundColor: '#007bff',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    @if($periodePrev)
                    {
                        label: 'Periode Sebelumnya',
                        data: @json($chartData['dataPrev']),
                        borderColor: '#6c757d',
                        backgroundColor: 'rgba(108, 117, 125, 0.2)',
                        borderWidth: 2,
                        pointBackgroundColor: '#6c757d',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                    @endif
                ]
            };

            new Chart(ctxRadar, {
                type: 'radar',
                data: radarData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                        },
                        tooltip: {
                            enabled: true,
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' + context.parsed.r;
                                }
                            }
                        }
                    },
                    scales: {
                        r: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            },
                            angleLines: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            },
                            pointLabels: {
                                font: {
                                    size: 11
                                },
                                color: '#495057'
                            },
                            ticks: {
                                backdropColor: 'transparent',
                                color: '#6c757d',
                                font: {
                                    size: 10
                                }
                            }
                        }
                    }
                }
            });
        });
        </script>
    @else
        <div class="empty-state">
            <i class="fas fa-chart-line"></i>
            <h3>Belum Ada Data Grafik</h3>
            <p>Data tes fisik diperlukan untuk menampilkan grafik perkembangan performa.</p>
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

.chart-info {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
}

.period-badges {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.badge {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
    font-weight: 500;
    border-radius: 6px;
}

.badge-primary {
    background: #007bff;
    color: white;
}

.badge-secondary {
    background: #6c757d;
    color: white;
}

.chart-wrapper {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    border: 1px solid #dee2e6;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.chart-header {
    margin-bottom: 1rem;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid #f8f9fa;
}

.chart-subtitle {
    font-size: 1rem;
    font-weight: 600;
    color: #495057;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.chart-subtitle i {
    color: #007bff;
}

.chart-container {
    background: white;
    padding: 1rem;
    border-radius: 8px;
    height: 300px;
}

.chart-container-radar {
    height: 400px;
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

.mb-4 {
    margin-bottom: 1.5rem;
}
</style>