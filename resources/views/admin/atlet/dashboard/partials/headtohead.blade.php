{{-- resources/views/admin/atlet/dashboard/partials/headtohead.blade.php --}}

<div class="content-section">
    <div class="section-header">
        <h3 class="section-title">Head to Head</h3>
        <p class="section-subtitle">Perbandingan Performa Komprehensif</p>
    </div>

    <div class="card-modern mb-4">
        <div class="card-body-modern">
            <h5 class="card-title-modern">Pilih Kompetitor Pembanding</h5>

            <form method="GET" action="{{ route('admin.atlet.dashboard.headtohead') }}">
                <div class="form-row-container">
                    <div class="form-group-flex">
                        <label class="form-label-modern">Kompetitor</label>
                        <select name="compare" class="form-select-modern" onchange="this.form.submit()">
                            <option value="" disabled selected>Pilih Kompetitor</option>
                            @foreach($kompetitors as $k)
                                <option value="{{ $k->id }}" {{ request('compare') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_lengkap }} - {{ $k->cabor?->nama_cabor ?? '-' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    @if(request('compare'))
                    <div class="form-group-flex form-group-button">
                        <button type="button" onclick="window.location.href='{{ route('admin.atlet.dashboard.headtohead') }}'" class="btn-reset">
                            Reset Pilihan
                        </button>
                    </div>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if(request('compare') && isset($kompetitorSelected))
        <div class="card-modern mb-4">
            <div class="card-body-modern">
                <div class="row align-items-start">
                    <div class="col-md-2 text-center">
                        @if($kompetitorSelected->foto)
                            <img src="{{ Storage::url($kompetitorSelected->foto) }}" 
                                 alt="{{ $kompetitorSelected->nama_lengkap }}"
                                 class="profile-image">
                        @else
                            <div class="profile-placeholder">
                                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    <div class="col-md-10">
                        <h2 class="profile-name">{{ $kompetitorSelected->nama_lengkap }}</h2>

                        <div class="info-grid-modern">
                            <div class="info-row">
                                <span class="info-key">Gender</span>
                                <span class="info-value">{{ ucfirst($kompetitorSelected->gender) }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">Tanggal Lahir</span>
                                <span class="info-value">
                                    {{ $kompetitorSelected->tempat_lahir }}, 
                                    {{ \Carbon\Carbon::parse($kompetitorSelected->tanggal_lahir)->format('d M Y') }}
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">Cabang Olahraga</span>
                                <span class="info-value">{{ $kompetitorSelected->cabor?->nama_cabor ?? '-' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">Nomor</span>
                                <span class="info-value">{{ $kompetitorSelected->nomor?->no_cabor ?? '-' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">Spesialis</span>
                                <span class="info-value">{{ $kompetitorSelected->spesialis?->spesialis ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(isset($chartCompare))
            <div class="card-modern mb-4">
                <div class="card-body-modern">
                    <h5 class="card-title-modern mb-4">
                        {{ $atlet->nama_lengkap }} vs {{ $kompetitorSelected->nama_lengkap }}
                    </h5>

                    <div class="periode-badge-container">
                        <div class="periode-badge">
                            <span class="periode-label">Periode Anda</span>
                            <span class="periode-date">{{ \Carbon\Carbon::parse($periodeLatestAtlet->tanggal_tes)->format('d M Y') }}</span>
                        </div>
                        <div class="periode-badge">
                            <span class="periode-label">Periode Kompetitor</span>
                            <span class="periode-date">{{ \Carbon\Carbon::parse($periodeLatestKompetitor->tanggal_tes)->format('d M Y') }}</span>
                        </div>
                    </div>

                    <div class="chart-wrapper">
                        <h6 class="chart-title">Perbandingan Multi Dimensi</h6>
                        <div class="chart-canvas-wrapper">
                            <canvas id="radar-h2h"
                                    data-labels="{{ json_encode($chartCompare['labels']) }}"
                                    data-atlet="{{ json_encode($chartCompare['dataAtlet']) }}"
                                    data-komp="{{ json_encode($chartCompare['dataKompetitor']) }}">
                            </canvas>
                        </div>
                    </div>

                    <div class="chart-divider"></div>

                    <div class="chart-wrapper">
                        <h6 class="chart-title">Perbandingan Detail</h6>
                        <div class="chart-canvas-wrapper-bar">
                            <canvas id="bar-h2h"
                                    data-labels="{{ json_encode($chartCompare['labels']) }}"
                                    data-atlet="{{ json_encode($chartCompare['dataAtlet']) }}"
                                    data-komp="{{ json_encode($chartCompare['dataKompetitor']) }}">
                            </canvas>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="alert-modern warning">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
                <span>Data perbandingan tidak tersedia. Pastikan Anda dan kompetitor memiliki data tes fisik.</span>
            </div>
        @endif

    @elseif(!request('compare'))
        <div class="empty-state-modern">
            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            <h3>Pilih Kompetitor untuk Membandingkan</h3>
            <p>Silakan pilih kompetitor dari dropdown di atas untuk melihat perbandingan performa secara mendetail.</p>
        </div>
    @endif
</div>

<style>
:root {
    --primary: #2563eb;
    --primary-light: #60a5fa;
    --secondary: #7c3aed;
    --secondary-light: #a78bfa;
    --accent: #06b6d4;
    --border: #e5e5e5;
    --bg-light: #fafafa;
    --text-primary: #1a1a1a;
    --text-secondary: #6a6a6a;
    --text-muted: #9a9a9a;
}

.content-section {
    max-width: 1400px;
    margin: 0 auto;
}

.section-header {
    margin-bottom: 2.5rem;
}

.section-title {
    font-size: 1.75rem;
    font-weight: 600;
    color: var(--text-primary);
    letter-spacing: -0.02em;
    margin-bottom: 0.5rem;
}

.section-subtitle {
    font-size: 0.95rem;
    color: var(--text-secondary);
    font-weight: 400;
    margin: 0;
}

.card-modern {
    background: white;
    border: 1px solid var(--border);
    border-radius: 12px;
    transition: all 0.2s ease;
}

.card-modern:hover {
    border-color: #d5d5d5;
}

.card-body-modern {
    padding: 2rem;
}

.card-title-modern {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 1.5rem;
    letter-spacing: -0.01em;
}

.form-row-container {
    display: flex;
    gap: 1rem;
    align-items: flex-end;
    flex-wrap: wrap;
}

.form-group-flex {
    flex: 1;
    min-width: 280px;
}

.form-group-button {
    flex: 0 0 auto;
    min-width: 180px;
}

.form-label-modern {
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--text-secondary);
    margin-bottom: 0.5rem;
    display: block;
}

.form-select-modern {
    width: 100%;
    padding: 0.75rem 1rem;
    font-size: 0.95rem;
    color: var(--text-primary);
    background: white;
    border: 1px solid var(--border);
    border-radius: 8px;
    transition: all 0.2s ease;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1.5L6 6.5L11 1.5' stroke='%234a4a4a' stroke-width='1.5' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 1rem center;
    padding-right: 2.5rem;
}

.form-select-modern:focus {
    outline: none;
    border-color: var(--primary);
}

.btn-reset {
    width: 100%;
    padding: 0.75rem 1rem;
    font-size: 0.95rem;
    font-weight: 500;
    color: var(--text-primary);
    background: var(--bg-light);
    border: 1px solid var(--border);
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-reset:hover {
    background: #f0f0f0;
    border-color: #d5d5d5;
}

.profile-image {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 12px;
    border: 1px solid var(--border);
}

.profile-placeholder {
    width: 120px;
    height: 120px;
    border-radius: 12px;
    background: var(--bg-light);
    border: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    color: var(--text-muted);
}

.profile-name {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 1.5rem;
    letter-spacing: -0.02em;
}

.info-grid-modern {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.info-row {
    display: flex;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--border);
}

.info-row:last-child {
    border-bottom: none;
}

.info-key {
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--text-secondary);
    min-width: 140px;
}

.info-value {
    font-size: 0.95rem;
    color: var(--text-primary);
}

.periode-badge-container {
    display: flex;
    gap: 1rem;
    margin-bottom: 3rem;
    flex-wrap: wrap;
}

.periode-badge {
    flex: 1;
    min-width: 200px;
    padding: 1rem 1.25rem;
    background: var(--bg-light);
    border: 1px solid var(--border);
    border-radius: 8px;
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.periode-label {
    font-size: 0.8rem;
    font-weight: 500;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 0.03em;
}

.periode-date {
    font-size: 1rem;
    font-weight: 600;
    color: var(--text-primary);
}

.chart-wrapper {
    padding: 2rem 0;
}

.chart-title {
    font-size: 1rem;
    font-weight: 600;
    color: var(--text-primary);
    text-align: center;
    margin-bottom: 2rem;
    letter-spacing: -0.01em;
}

.chart-canvas-wrapper {
    display: flex;
    justify-content: center;
    max-width: 650px;
    margin: 0 auto;
}

.chart-canvas-wrapper canvas {
    max-height: 650px;
}

.chart-canvas-wrapper-bar {
    display: flex;
    justify-content: center;
    max-width: 900px;
    margin: 0 auto;
}

.chart-canvas-wrapper-bar canvas {
    max-height: 520px;
}

.chart-divider {
    height: 1px;
    background: var(--border);
    margin: 3rem 0;
}

.alert-modern {
    padding: 1.25rem 1.5rem;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 1rem;
    font-size: 0.95rem;
}

.alert-modern.warning {
    background: #fffbf0;
    border: 1px solid #f5e6c3;
    color: #8b7736;
}

.alert-modern svg {
    flex-shrink: 0;
}

.empty-state-modern {
    text-align: center;
    padding: 5rem 2rem;
    color: var(--text-muted);
}

.empty-state-modern svg {
    margin-bottom: 1.5rem;
    opacity: 0.5;
}

.empty-state-modern h3 {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.75rem;
    letter-spacing: -0.01em;
}

.empty-state-modern p {
    font-size: 0.95rem;
    color: var(--text-secondary);
    max-width: 480px;
    margin: 0 auto;
    line-height: 1.6;
}

@media (max-width: 768px) {
    .card-body-modern {
        padding: 1.5rem;
    }
    
    .section-title {
        font-size: 1.5rem;
    }
    
    .profile-name {
        font-size: 1.25rem;
    }
    
    .chart-canvas-wrapper,
    .chart-canvas-wrapper-bar {
        max-width: 100%;
    }
    
    .chart-canvas-wrapper canvas {
        max-height: 400px;
    }
    
    .chart-canvas-wrapper-bar canvas {
        max-height: 350px;
    }
    
    .info-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.25rem;
    }
    
    .info-key {
        min-width: auto;
    }
    
    .periode-badge-container {
        flex-direction: column;
    }
}
</style>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    function parseJson(el, key) {
        try { 
            return JSON.parse(el.getAttribute(key)); 
        } catch { 
            return []; 
        }
    }

    const radH2H = document.getElementById('radar-h2h');
    if (radH2H) {
        const labels = parseJson(radH2H, 'data-labels');
        const atlet = parseJson(radH2H, 'data-atlet');
        const komp = parseJson(radH2H, 'data-komp');

        new Chart(radH2H.getContext('2d'), {
            type: 'radar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: "{{ $atlet->nama_lengkap }}",
                        data: atlet,
                        fill: true,
                        backgroundColor: 'rgba(37, 99, 235, 0.1)',
                        borderColor: 'rgba(37, 99, 235, 1)',
                        pointBackgroundColor: 'rgba(37, 99, 235, 1)',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: 'rgba(37, 99, 235, 1)',
                        borderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: "{{ $kompetitorSelected->nama_lengkap ?? '' }}",
                        data: komp,
                        fill: true,
                        backgroundColor: 'rgba(124, 58, 237, 0.1)',
                        borderColor: 'rgba(124, 58, 237, 1)',
                        pointBackgroundColor: 'rgba(124, 58, 237, 1)',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: 'rgba(124, 58, 237, 1)',
                        borderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: { 
                    r: { 
                        beginAtZero: true,
                        ticks: {
                            backdropColor: 'transparent',
                            color: '#9a9a9a',
                            font: {
                                size: 11
                            }
                        },
                        grid: {
                            color: '#e5e5e5'
                        },
                        angleLines: {
                            color: '#e5e5e5'
                        },
                        pointLabels: {
                            color: '#4a4a4a',
                            font: {
                                size: 12,
                                weight: '500'
                            }
                        }
                    }
                },
                plugins: { 
                    legend: { 
                        position: 'top',
                        labels: {
                            padding: 20,
                            color: '#1a1a1a',
                            font: {
                                size: 13,
                                weight: '500'
                            },
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(26, 26, 26, 0.95)',
                        padding: 12,
                        titleFont: {
                            size: 13,
                            weight: '600'
                        },
                        bodyFont: {
                            size: 12
                        },
                        borderColor: 'rgba(255, 255, 255, 0.1)',
                        borderWidth: 1
                    }
                }
            }
        });
    }

    const barH2H = document.getElementById('bar-h2h');
    if (barH2H) {
        const labels = parseJson(barH2H, 'data-labels');
        const atlet = parseJson(barH2H, 'data-atlet');
        const komp = parseJson(barH2H, 'data-komp');

        new Chart(barH2H.getContext('2d'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: "{{ $atlet->nama_lengkap }}",
                        data: atlet,
                        backgroundColor: 'rgba(37, 99, 235, 0.85)',
                        borderColor: 'rgba(37, 99, 235, 1)',
                        borderWidth: 0,
                        borderRadius: 6
                    },
                    {
                        label: "{{ $kompetitorSelected->nama_lengkap ?? '' }}",
                        data: komp,
                        backgroundColor: 'rgba(124, 58, 237, 0.85)',
                        borderColor: 'rgba(124, 58, 237, 1)',
                        borderWidth: 0,
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: { 
                    y: { 
                        beginAtZero: true,
                        ticks: {
                            color: '#9a9a9a',
                            font: {
                                size: 11
                            }
                        },
                        grid: {
                            color: '#f0f0f0',
                            drawBorder: false
                        },
                        border: {
                            display: false
                        }
                    },
                    x: {
                        ticks: {
                            color: '#4a4a4a',
                            font: {
                                size: 11,
                                weight: '500'
                            }
                        },
                        grid: {
                            display: false
                        },
                        border: {
                            display: false
                        }
                    }
                },
                plugins: { 
                    legend: { 
                        position: 'top',
                        labels: {
                            padding: 20,
                            color: '#1a1a1a',
                            font: {
                                size: 13,
                                weight: '500'
                            },
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(26, 26, 26, 0.95)',
                        padding: 12,
                        titleFont: {
                            size: 13,
                            weight: '600'
                        },
                        bodyFont: {
                            size: 12
                        },
                        borderColor: 'rgba(255, 255, 255, 0.1)',
                        borderWidth: 1
                    }
                }
            }
        });
    }

});
</script>
@endpush