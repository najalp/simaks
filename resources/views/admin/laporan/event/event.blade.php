{{-- resources/views/admin/laporan/event/event.blade.php --}}
@extends('layouts.admin')
@section('title', 'Laporan Data Event Kejuaraan')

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
        <h4 class="page-title mb-0 fw-bold">Laporan Data Event Kejuaraan</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a>Modul Laporan</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a>Event Kejuaraan</a></li>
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
                        <h1 class="fw-bold">{{ $totalEvent ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Total Event</h5>
                    </div>
                    <div class="pull-right mt-2 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-calendar-alt"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3 mb-4">
            <div class="card card-dark bg-secondary-gradient h-100 shadow-sm border-0">
                <div class="card-body bubble-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $totalSelesai ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Selesai Berlangsung</h5>
                    </div>
                    <div class="pull-right mt-2 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-check-circle"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3 mb-4">
            <div class="card card-warning bg-warning-gradient h-100 shadow-sm border-0">
                <div class="card-body curves-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $totalBerlangsung ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Sedang Berlangsung</h5>
                    </div>
                    <div class="pull-right mt-2 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-hourglass-half"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3 mb-4">
            <div class="card card-info bg-info-gradient h-100 shadow-sm border-0">
                <div class="card-body bubble-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $totalAkanDatang ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Event Akan Datang</h5>
                    </div>
                    <div class="pull-right mt-2 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-calendar-plus"></i></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('admin.laporan.event._table')

</div>
@endsection