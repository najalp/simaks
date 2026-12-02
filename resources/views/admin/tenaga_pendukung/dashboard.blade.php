@extends('layouts.admin')

@section('title', 'Dashboard Tenaga Pendukung')

@section('content')
<div class="page-inner">
    
    <h3 class="fw-bold mb-3">Dashboard Tenaga Pendukung</h3>
    <p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>

    <div class="row mt-4">

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h4 class="fw-bold">Dokumen</h4>
                    <p class="text-muted small">Upload dokumen tugas</p>
                    <a href="#" class="btn btn-success btn-sm">Masuk</a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
