{{-- resources/views/admin/kompetitor/create.blade.php --}}
@extends('layouts.admin')
@section('title', 'Tambah Kompetitor Baru')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Tambah Kompetitor Baru</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.kompetitor.index') }}">Data Kompetitor</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Tambah Baru</a></li>
        </ul>
    </div>

    @include('admin.kompetitor._create_header')

    <div class="row mt-4">
        <div class="col-md-12">
            <form action="{{ route('admin.kompetitor.store') }}" method="POST" enctype="multipart/form-data" id="form-create">
                @csrf
                
                @include('admin.kompetitor._create_identity')

                <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                    <div class="card-body text-end">
                        <a href="{{ route('admin.kompetitor.index') }}" class="btn btn-secondary me-2">
                            <i class="fas fa-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-success px-5 shadow">
                            <i class="fas fa-save me-2"></i>Simpan Data
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@include('admin.kompetitor._create_scripts')

@endsection