{{-- resources/views/admin/pemprov/dashboard.blade.php --}}

@extends('layouts.admin')

@section('title', 'Dashboard Pemprov')

@section('content')
<div class="page-inner">
    
    <h3 class="fw-bold mb-3">Dashboard Pemprov</h3>
    <p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>

    <div class="row mt-4">

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h4 class="fw-bold">Statistik Atlet</h4>
                    <p class="text-muted small">Analisis perkembangan atlet provinsi</p>
                    <a href="#" class="btn btn-warning btn-sm">Lihat</a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
