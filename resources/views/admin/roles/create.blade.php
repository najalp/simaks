{{-- resources/views/admin/roles/create.blade.php --}}
@extends('layouts.admin')
@section('title', 'Tambah Role Baru')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Tambah Role</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home">
                <a href="{{ route('dashboard') }}"><i class="icon-home"></i></a>
            </li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item">
                <a href="{{ route('admin.roles.index') }}">Manajemen Role</a>
            </li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Tambah Baru</a></li>
        </ul>
    </div>

    @include('admin.users._stats')

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">Formulir Role Baru</h4>
                        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary btn-sm ms-auto">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.roles.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name">Nama Role <span class="text-danger">*</span></label>
                                    <input id="name" type="text" name="name" 
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name') }}"
                                           placeholder="Contoh: editor, moderator, super-admin"
                                           required autofocus>
                                    <small class="form-text text-muted">Gunakan huruf kecil dan tanda hubung (-) jika lebih dari satu kata.</small>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="card-action text-end mt-4">
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="fa fa-save me-1"></i> Simpan Role
                            </button>
                            <button type="reset" class="btn btn-danger btn-sm">
                                <i class="fa fa-undo me-1"></i> Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection