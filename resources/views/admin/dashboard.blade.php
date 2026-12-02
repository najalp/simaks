{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')
@section('title', 'Laporan Eksekutif Olahraga')

@section('content')
<style>
    .text-shadow-sm { text-shadow: 0px 1px 2px rgba(0,0,0,0.3); }
    .section-title { position: relative; padding-bottom: 10px; margin-bottom: 20px; font-weight: 700; color: #333; }
    .section-title::after { content: ''; position: absolute; left: 0; bottom: 0; width: 50px; height: 3px; background: #1572e8; border-radius: 3px; }
    .insight-card { border-left: 4px solid #1572e8; }
</style>

<div class="page-inner">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4 justify-content-between">
        <div>
            <h2 class="text-dark pb-2 fw-bold">Executive Summary</h2>
            <h5 class="text-muted op-7 mb-2">Ringkasan menyeluruh ekosistem olahraga & performa event.</h5>
        </div>
        <div class="d-flex gap-2 mt-3 mt-md-0">
            <a href="{{ route('dashboard', ['export' => 'excel']) }}" class="btn btn-success shadow-sm">
                <i class="fas fa-file-excel me-1"></i> Export Excel
            </a>
            <a href="{{ route('dashboard', ['export' => 'pdf']) }}" class="btn btn-danger shadow-sm">
                <i class="fas fa-file-pdf me-1"></i> Export PDF
            </a>
        </div>
    </div>

    <div class="row g-3 mb-5">
        <div class="col-6 col-md-3">
            <div class="card card-dark bg-secondary-gradient h-100 shadow-sm border-0">
                <div class="card-body skew-shadow">
                    <h1 class="fw-bold mb-1">{{ $totalSDM ?? 0 }}</h1>
                    <h6 class="op-8 mb-0">Total SDM Olahraga</h6>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-primary bg-primary-gradient h-100 shadow-sm border-0">
                <div class="card-body bubble-shadow">
                    <h1 class="fw-bold mb-1">{{ $totalCabor ?? 0 }}</h1>
                    <h6 class="op-8 mb-0">Cabang Olahraga Binaan</h6>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-warning bg-warning-gradient h-100 shadow-sm border-0">
                <div class="card-body curves-shadow">
                    <h1 class="fw-bold mb-1">{{ $totalEvent ?? 0 }}</h1>
                    <h6 class="op-8 mb-0">Event Terselenggara</h6>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-success bg-success-gradient h-100 shadow-sm border-0">
                <div class="card-body bubble-shadow">
                    <h1 class="fw-bold mb-1">{{ $totalMedali ?? 0 }}</h1>
                    <h6 class="op-8 mb-0">Total Medali Tercetak</h6>
                </div>
            </div>
        </div>
    </div>

    @include('admin.dashboard_sdm')
    @include('admin.dashboard_organisasi')
    @include('admin.dashboard_produktivitas')
    @include('admin.dashboard_cross')

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        const ctxGender = document.getElementById('genderChart');
        if(ctxGender) {
            new Chart(ctxGender.getContext('2d'), {
                type: 'pie',
                data: {
                    labels: ['Putra', 'Putri'],
                    datasets: [{
                        data: [{{ $sdmPutra ?? 60 }}, {{ $sdmPutri ?? 40 }}],
                        backgroundColor: ['#1572e8', '#f3545d'],
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        const ctxLicense = document.getElementById('licenseChart');
        if(ctxLicense) {
            new Chart(ctxLicense.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Internasional', 'Nasional', 'Daerah', 'Belum Berlisensi'],
                    datasets: [{
                        data: [{{ $licInter ?? 0 }}, {{ $licNas ?? 0 }}, {{ $licDaerah ?? 0 }}, {{ $licNone ?? 0 }}],
                        backgroundColor: ['#ffc107', '#31ce36', '#1572e8', '#6c757d'],
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right' } } }
            });
        }

        const ctxSk = document.getElementById('skChart');
        if(ctxSk) {
            new Chart(ctxSk.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['SK Aktif', 'SK Expired'],
                    datasets: [{
                        data: [{{ $skAktif ?? 0 }}, {{ $skExpired ?? 0 }}],
                        backgroundColor: ['#31ce36', '#f3545d'],
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, cutout: '70%' }
            });
        }

        const ctxTopCabor = document.getElementById('topCaborChart');
        if(ctxTopCabor) {
            new Chart(ctxTopCabor.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode($labelTopCabor ?? []) !!},
                    datasets: [{
                        label: 'Jumlah Atlet',
                        data: {!! json_encode($dataTopCabor ?? []) !!},
                        backgroundColor: 'rgba(21, 114, 232, 0.8)',
                        borderRadius: 4
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
            });
        }

        const ctxMedali = document.getElementById('medaliEventChart');
        if (ctxMedali) {
            new Chart(ctxMedali.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode($chartLabels ?? []) !!},
                    datasets: [
                        {
                            label: 'Emas',
                            backgroundColor: '#fdaf4b', 
                            data: {!! json_encode($chartEmas ?? []) !!},
                            borderRadius: 4
                        },
                        {
                            label: 'Perak',
                            backgroundColor: '#8d9498', 
                            data: {!! json_encode($chartPerak ?? []) !!},
                            borderRadius: 4
                        },
                        {
                            label: 'Perunggu',
                            backgroundColor: '#cd7f32', 
                            data: {!! json_encode($chartPerunggu ?? []) !!},
                            borderRadius: 4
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
                                boxWidth: 8
                            }
                        }
                    },
                    scales: {
                        yAxes: [{ 
                            ticks: {
                                beginAtZero: true,
                                stepSize: 1
                            }
                        }],
                        y: { 
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }

    });
</script>
@endsection