{{-- resources/views/admin/kompetitor/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Manajemen Data Kompetitor')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Manajemen Data Kompetitor</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Data Kompetitor</a></li>
        </ul>
    </div>

    <div class="row">
        <div class="col-12 col-md-4 mb-4">
            <div class="card card-secondary h-100">
                <div class="card-body skew-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $totalKompetitor ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Total Kompetitor Terdaftar</h5>
                    </div>
                    <div class="pull-right mt-3 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-users"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 mb-4">
            <div class="card card-success bg-success-gradient h-100">
                <div class="card-body bubble-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $totalPutra ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Kompetitor Putra</h5>
                    </div>
                    <div class="pull-right mt-3 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-male"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 mb-4">
            <div class="card card-danger bg-danger-gradient h-100">
                <div class="card-body curves-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $totalPutri ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Kompetitor Putri</h5>
                    </div>
                    <div class="pull-right mt-3 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-female"></i></h3>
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
            @include('admin.kompetitor._table')
        </div>
    </div>
</div>
@endsection