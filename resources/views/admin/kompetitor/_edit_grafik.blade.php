{{-- resources/views/admin/kompetitor/_edit_grafik.blade.php --}}

<div class="card shadow-sm border-0 mb-4" style="border-radius: 8px; border-left: 5px solid #6861ce;">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-heartbeat me-2"></i>Analisa Tes Fisik Umum</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8 mb-4 mb-md-0">
                <h6 class="text-center fw-bold small text-muted mb-3">Tren Perkembangan (History)</h6>
                <div style="position: relative; height:300px; width:100%">
                    <canvas id="chartLineFisik"></canvas>
                </div>
            </div>
            <div class="col-md-4">
                <h6 class="text-center fw-bold small text-muted mb-3">Komparasi: Terakhir vs Sebelumnya</h6>
                <div style="position: relative; height:300px; width:100%">
                    <canvas id="chartRadarFisik"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4" style="border-radius: 8px; border-left: 5px solid #1572e8;">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0 text-info"><i class="fas fa-basketball-ball me-2"></i>Analisa Tes Kecabangan</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8 mb-4 mb-md-0">
                <h6 class="text-center fw-bold small text-muted mb-3">Tren Perkembangan (History)</h6>
                <div style="position: relative; height:300px; width:100%">
                    <canvas id="chartLineCabor"></canvas>
                </div>
            </div>
            <div class="col-md-4">
                <h6 class="text-center fw-bold small text-muted mb-3">Komparasi: Terakhir vs Sebelumnya</h6>
                <div style="position: relative; height:300px; width:100%">
                    <canvas id="chartRadarCabor"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        const fisikData = @json($grafikFisik ?? null) || {labels: [], line_series: [], radar_labels: [], radar_latest: [], radar_prev: []};
        const caborData = @json($grafikCabor ?? null) || {labels: [], line_series: [], radar_labels: [], radar_latest: [], radar_prev: []};

        function createLineDataset(label, data, color) {
            return {
                label: label,
                data: data,
                borderColor: color,
                backgroundColor: color, 
                fill: false,
                tension: 0.1,
                pointRadius: 3,         
                pointHoverRadius: 5,
                pointStyle: 'circle'    
            };
        }

        function createRadarDataset(label, data, colorBg, colorBorder) {
            return {
                label: label,
                data: data,
                fill: true,
                backgroundColor: colorBg,
                borderColor: colorBorder,
                pointBackgroundColor: colorBorder,
                pointBorderColor: '#fff',
                pointStyle: 'circle' 
            };
        }

        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            legend: {
                display: true,
                position: 'left', 
                labels: {
                    usePointStyle: true, 
                    boxWidth: 8,         
                    fontSize: 10,        
                    padding: 10,         
                    fontColor: '#666'
                }
            },
            plugins: {
                legend: {
                    position: 'left', 
                    align: 'start',   
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        boxWidth: 8,
                        font: { size: 10 }
                    }
                }
            },
            tooltips: {
                mode: 'index',
                intersect: false,
            },
            elements: {
                point: {
                    radius: 0, 
                    hitRadius: 10,
                    hoverRadius: 4
                }
            }
        };

        if (document.getElementById('chartLineFisik')) {
            const hasFisikData = fisikData.labels && fisikData.labels.length > 0;

            if(hasFisikData) {
                const lineDatasetsFisik = fisikData.line_series.map(ds => {
                    return createLineDataset(ds.label, ds.data, ds.borderColor);
                });

                new Chart(document.getElementById('chartLineFisik'), {
                    type: 'line',
                    data: {
                        labels: fisikData.labels, 
                        datasets: lineDatasetsFisik
                    },
                    options: {
                        ...commonOptions,
                        scales: {
                            xAxes: [{ gridLines: { display: false } }], 
                            x: { grid: { display: false } }             
                        }
                    }
                });

                new Chart(document.getElementById('chartRadarFisik'), {
                    type: 'radar',
                    data: {
                        labels: fisikData.radar_labels, 
                        datasets: [
                            createRadarDataset('Tes Terakhir', fisikData.radar_latest, 'rgba(54, 162, 235, 0.2)', 'rgb(54, 162, 235)'),
                            createRadarDataset('Tes Sebelumnya', fisikData.radar_prev, 'rgba(255, 99, 132, 0.2)', 'rgb(255, 99, 132)')
                        ]
                    },
                    options: {
                        ...commonOptions,
                        scale: { ticks: { beginAtZero: true } }, 
                        scales: { r: { beginAtZero: true } }     
                    }
                });
            } else {
               document.getElementById('chartLineFisik').parentNode.innerHTML = '<p class="text-center text-muted mt-5">Belum ada data grafik fisik.</p>';
               document.getElementById('chartRadarFisik').parentNode.innerHTML = '<p class="text-center text-muted mt-5">Belum ada data komparasi.</p>';
            }
        }

        if (document.getElementById('chartLineCabor')) {
            const hasCaborData = caborData.labels && caborData.labels.length > 0;

            if(hasCaborData) {
                const lineDatasetsCabor = caborData.line_series.map(ds => {
                    return createLineDataset(ds.label, ds.data, ds.borderColor);
                });

                new Chart(document.getElementById('chartLineCabor'), {
                    type: 'line',
                    data: {
                        labels: caborData.labels,
                        datasets: lineDatasetsCabor
                    },
                    options: {
                        ...commonOptions,
                        scales: {
                            xAxes: [{ gridLines: { display: false } }], 
                            x: { grid: { display: false } }             
                        }
                    }
                });

                new Chart(document.getElementById('chartRadarCabor'), {
                    type: 'radar',
                    data: {
                        labels: caborData.radar_labels,
                        datasets: [
                            createRadarDataset('Tes Terakhir', caborData.radar_latest, 'rgba(75, 192, 192, 0.2)', 'rgb(75, 192, 192)'),
                            createRadarDataset('Tes Sebelumnya', caborData.radar_prev, 'rgba(255, 205, 86, 0.2)', 'rgb(255, 205, 86)')
                        ]
                    },
                    options: {
                        ...commonOptions,
                        scale: { ticks: { beginAtZero: true } }, 
                        scales: { r: { beginAtZero: true } }     
                    }
                });
            } else {
               document.getElementById('chartLineCabor').parentNode.innerHTML = '<p class="text-center text-muted mt-5">Belum ada data grafik kecabangan.</p>';
               document.getElementById('chartRadarCabor').parentNode.innerHTML = '<p class="text-center text-muted mt-5">Belum ada data komparasi.</p>';
            }
        }
    });
</script>