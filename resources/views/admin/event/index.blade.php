{{-- resources/views/admin/event/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Manajemen Event Kejuaraan')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Manajemen Event Kejuaraan</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a>Data Event</a></li>
        </ul>
    </div>

    <div class="row g-3 mb-4">
        
        <div class="col-12 col-sm-6 col-md-4 col-lg">
            <div class="card card-secondary h-100">
                <div class="card-body skew-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h2 class="fw-bold mb-1">{{ $totalEvent ?? 0 }}</h2>
                        <h6 class="op-8 mb-0">Total Event</h6>
                    </div>
                    <div class="text-end mt-2">
                        <h3 class="fw-bold op-5 mb-0"><i class="fas fa-calendar-alt"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg">
            <div class="card card-dark bg-secondary-gradient h-100">
                <div class="card-body bubble-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h2 class="fw-bold mb-1">{{ $totalSelesai ?? 0 }}</h2>
                        <h6 class="op-8 mb-0">Selesai</h6>
                    </div>
                    <div class="text-end mt-2">
                        <h3 class="fw-bold op-5 mb-0"><i class="fas fa-check-circle"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg">
            <div class="card card-warning bg-warning-gradient h-100">
                <div class="card-body curves-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h2 class="fw-bold mb-1">{{ $totalBerlangsung ?? 0 }}</h2>
                        <h6 class="op-8 mb-0">Berlangsung</h6>
                    </div>
                    <div class="text-end mt-2">
                        <h3 class="fw-bold op-5 mb-0"><i class="fas fa-hourglass-half"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg">
            <div class="card card-info bg-info-gradient h-100">
                <div class="card-body bubble-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h2 class="fw-bold mb-1">{{ $totalAkanDatang ?? 0 }}</h2>
                        <h6 class="op-8 mb-0">Akan Datang</h6>
                    </div>
                    <div class="text-end mt-2">
                        <h3 class="fw-bold op-5 mb-0"><i class="fas fa-calendar-plus"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-12 col-md-8 col-lg-3">
            <div class="card card-success bg-success-gradient h-100">
                <div class="card-body bubble-shadow p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h2 class="fw-bold mb-0">{{ $totalMedali ?? 0 }}</h2>
                            <h6 class="op-8">Total Medali</h6>
                        </div>
                        <h3 class="fw-bold op-5"><i class="fas fa-medal"></i></h3>
                    </div>
                    
                    <div class="d-flex justify-content-between text-center bg-white bg-opacity-25 rounded p-2 mt-2">
                        <div class="px-2 border-end border-white border-opacity-25">
                            <small class="d-block text-warning fw-bold text-shadow-sm">🥇 Emas</small>
                            <span class="fw-bold">{{ $totalEmas ?? 0 }}</span>
                        </div>
                        <div class="px-2 border-end border-white border-opacity-25">
                            <small class="d-block text-white fw-bold">🥈 Perak</small>
                            <span class="fw-bold">{{ $totalPerak ?? 0 }}</span>
                        </div>
                        <div class="px-2">
                            <small class="d-block text-dark fw-bold text-white-50">🥉 Prng</small>
                            <span class="fw-bold">{{ $totalPerunggu ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @include('admin.event.grafik')

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fa fa-check-circle me-2"></i> {!! session('success') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i> {!! session('error') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-12">
            @include('admin.event._table')
        </div>
    </div>
</div>

<style>
    .text-shadow-sm { text-shadow: 0px 1px 2px rgba(0,0,0,0.3); }
</style>
@endsection