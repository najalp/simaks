{{-- resources/views/admin/cabor/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Manajemen Cabor')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Manajemen Cabang Olahraga</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Manajemen Cabor</a></li>
        </ul>
    </div>

    <div class="row">
        <div class="col-12 col-md-4 mb-4">
            <div class="card card-secondary h-100">
                <div class="card-body skew-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $totalCabor ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Total Cabang Olahraga</h5>
                    </div>
                    <div class="pull-right mt-3 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fa fa-bars" aria-hidden="true"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 mb-4">
            <div class="card card-success bg-success-gradient h-100">
                <div class="card-body bubble-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $totalNomor ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Total Nomor Cabor</h5>
                    </div>
                    <div class="pull-right mt-3 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-list-ol"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 mb-4">
            <div class="card card-danger bg-danger-gradient h-100">
                <div class="card-body curves-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $totalSpesialis ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Total Spesialisasi</h5>
                    </div>
                    <div class="pull-right mt-3 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-bullseye"></i></h3>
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

    <div class="row">
        <div class="col-md-12">
            @include('admin.cabor._table')
        </div>
    </div>
</div>
@endsection