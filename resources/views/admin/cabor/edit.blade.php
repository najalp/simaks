{{-- resources/views/admin/cabor/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edit Cabor')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Edit Cabang Olahraga</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.cabor.index') }}">Manajemen Cabor</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Edit Data</a></li>
        </ul>
    </div>

    @include('admin.cabor._edit_header')

    <div class="row mt-4">
        <div class="col-md-12">
            <form action="{{ route('admin.cabor.update', $cabor->id) }}" method="POST" enctype="multipart/form-data" id="form-edit">
                @csrf @method('PUT')
                
                @include('admin.cabor._edit_identity')

                <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                    <div class="card-body text-end">
                        <a href="{{ route('admin.cabor.index') }}" class="btn btn-secondary me-2">
                            <i class="fas fa-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-warning text-white px-5 shadow">
                            <i class="fas fa-save me-2"></i>Perbarui Data
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@include('admin.cabor._scripts')
@endsection