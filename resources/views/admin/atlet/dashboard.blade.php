{{-- resources/views/admin/atlet/dashboard.blade.php --}}

@extends('layouts.admin')

@section('title', 'Dashboard Atlet')

@section('content')
<div class="page-inner">

    <h3 class="fw-bold mb-3">Dashboard Atlet</h3>
    <p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>

    <div class="row mt-4">

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h4 class="fw-bold">Profil</h4>
                    <p class="text-muted small">Lihat dan kelola profil atlet Anda</p>
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm">Buka</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h4 class="fw-bold">Data Tes</h4>
                    <p class="text-muted small">Informasi hasil tes fisik</p>
                    <a href="#" class="btn btn-info btn-sm">Masuk</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection