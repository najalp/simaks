{{-- resources/views/admin/wasit/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Manajemen Data Wasit & Juri')

@section('content')
@php
    $activeTab = request('tab', 'data');
@endphp

<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Manajemen Data Wasit & Juri</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Data Wasit</a></li>
        </ul>
    </div>

    <div class="row fade-in-animation">
        <div class="col-12 col-sm-6 col-md-3 mb-4">
            <div class="card card-secondary h-100 shadow-sm border-0">
                <div class="card-body skew-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $totalWasit ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Total Wasit Terdaftar</h5>
                    </div>
                    <div class="pull-right mt-2 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-users"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3 mb-4">
            <div class="card card-success bg-success-gradient h-100 shadow-sm border-0">
                <div class="card-body bubble-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $totalVerified ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Wasit Terverifikasi</h5>
                    </div>
                    <div class="pull-right mt-2 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-check-circle"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3 mb-4">
            <div class="card card-danger bg-danger-gradient h-100 shadow-sm border-0">
                <div class="card-body curves-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $totalPending ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Menunggu Verifikasi</h5>
                    </div>
                    <div class="pull-right mt-2 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-clock"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3 mb-4">
            <div class="card card-primary bg-primary-gradient h-100 shadow-sm border-0">
                <div class="card-body bubble-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ count($masterLisensis ?? []) }}</h1>
                        <h5 class="op-8 mb-0">Level Lisensi Terdata</h5>
                    </div>
                    <div class="pull-right mt-2 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-certificate"></i></h3>
                    </div>
                </div>
            </div>
        </div>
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

    @include('admin.wasit._menu')

    <div class="row mt-3">
        <div class="col-md-12">
            @if($activeTab == 'data')
                <div class="fade-in-animation">
                    @include('admin.wasit._table')
                </div>
            @elseif($activeTab == 'lisensi')
                <div class="fade-in-animation">
                    @include('admin.wasit._lisensi')
                </div>
            @endif
        </div>
    </div>
</div>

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
@endsection