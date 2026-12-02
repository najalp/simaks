{{-- resources/views/admin/event/grafik.blade.php --}}

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <div class="card-title fw-bold text-primary">
                    <i class="fas fa-chart-bar me-2"></i> Grafik Perolehan Medali per Event
                </div>
                <small class="text-muted">Menampilkan perbandingan perolehan medali pada 10 event terakhir.</small>
            </div>
            <div class="card-body">
                <div class="chart-container" style="position: relative; height:350px; width:100%">
                    <canvas id="medaliChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var ctx = document.getElementById('medaliChart').getContext('2d');
        
        var medaliChart = new Chart(ctx, {
            type: 'bar', 
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [
                    {
                        label: '🥇 Emas',
                        data: {!! json_encode($chartEmas) !!},
                        backgroundColor: 'rgba(255, 193, 7, 0.8)', 
                        borderColor: '#ffc107',
                        borderWidth: 1,
                        borderRadius: 4, 
                        barPercentage: 0.7,
                        categoryPercentage: 0.8
                    },
                    {
                        label: '🥈 Perak',
                        data: {!! json_encode($chartPerak) !!},
                        backgroundColor: 'rgba(108, 117, 125, 0.8)', 
                        borderColor: '#6c757d',
                        borderWidth: 1,
                        borderRadius: 4,
                        barPercentage: 0.7,
                        categoryPercentage: 0.8
                    },
                    {
                        label: '🥉 Perunggu',
                        data: {!! json_encode($chartPerunggu) !!},
                        backgroundColor: 'rgba(253, 126, 20, 0.8)', 
                        borderColor: '#fd7e14',
                        borderWidth: 1,
                        borderRadius: 4,
                        barPercentage: 0.7,
                        categoryPercentage: 0.8
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { size: 12 }
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: '#ddd',
                        borderWidth: 0,
                        cornerRadius: 4
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah Medali'
                        },
                        ticks: {
                            stepSize: 1, 
                            precision: 0
                        },
                        grid: {
                            borderDash: [2, 2],
                            color: '#f0f0f0'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            autoSkip: false,
                            maxRotation: 45,
                            minRotation: 0
                        }
                    }
                },
                interaction: {
                    mode: 'nearest',
                    axis: 'x',
                    intersect: false
                }
            }
        });
    });
</script>