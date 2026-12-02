{{-- resources/views/admin/laporan/tp/tp.blade.php --}}
@extends('layouts.admin')
@section('title', 'Laporan Data Tenaga Pendukung')

@section('content')

<style>
    .fade-in-animation { animation: fadeIn ease 0.4s; }
    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(10px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    @media (min-width: 992px) {
        .card-body h5 { font-size: 0.85rem; }
        .card-body h1 { font-size: 1.8rem; }
    }
</style>

<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <h4 class="page-title mb-0 fw-bold">Laporan Tenaga Pendukung</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a>Modul Laporan</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a>Tenaga Pendukung</a></li>
        </ul>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fa fa-check-circle me-2"></i> {!! session('success') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="fa fa-exclamation-triangle me-2"></i> {!! session('error') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row fade-in-animation">
        <div class="col-12 col-sm-6 col-md-3 mb-4">
            <div class="card card-secondary h-100 shadow-sm border-0">
                <div class="card-body skew-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $tenagaPendukungs->total() ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Total Staf</h5>
                    </div>
                    <div class="pull-right mt-2 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-users-cog"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3 mb-4">
            <div class="card card-success bg-success-gradient h-100 shadow-sm border-0">
                <div class="card-body bubble-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $totalPutra ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Staf Putra</h5>
                    </div>
                    <div class="pull-right mt-2 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-male"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3 mb-4">
            <div class="card card-danger bg-danger-gradient h-100 shadow-sm border-0">
                <div class="card-body curves-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $totalPutri ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Staf Putri</h5>
                    </div>
                    <div class="pull-right mt-2 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-female"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3 mb-4">
            <div class="card card-primary bg-primary-gradient h-100 shadow-sm border-0">
                <div class="card-body bubble-shadow d-flex flex-column justify-content-between">
                    <div>
                        @php
                            $uniqueRolesCount = isset($totalPeranUnik) ? $totalPeranUnik : count($masterPerans ?? []);
                        @endphp
                        <h1 class="fw-bold">{{ $uniqueRolesCount }}</h1>
                        <h5 class="op-8 mb-0">Jenis Peran (Aktif)</h5>
                    </div>
                    <div class="pull-right mt-2 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-sitemap"></i></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('admin.laporan.tp._tabel')

</div>
@endsection