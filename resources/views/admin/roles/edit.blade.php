{{-- resources/views/admin/roles/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edit Role: ' . $role->name)

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Edit Role</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home">
                <a href="{{ route('dashboard') }}"><i class="icon-home"></i></a>
            </li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item">
                <a href="{{ route('admin.roles.index') }}">Manajemen Role</a>
            </li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Edit Data</a></li>
        </ul>
    </div>

    @include('admin.users._stats')

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">Perbarui Role: {{ strtoupper($role->name) }}</h4>
                        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary btn-sm ms-auto">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.roles.update', $role->id) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name">Nama Role <span class="text-danger">*</span></label>
                                    <input id="name" type="text" name="name" 
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name', $role->name) }}"
                                           placeholder="Contoh: editor, moderator, super-admin"
                                           required autofocus
                                           {{ $role->name === 'admin' ? 'disabled' : '' }}>
                                    
                                    @if ($role->name === 'admin')
                                        <small class="text-danger fw-bold mt-1 d-block">
                                            <i class="fas fa-lock me-1"></i> Role 'admin' adalah role sistem inti dan tidak dapat diubah namanya.
                                        </small>
                                    @else
                                        <small class="form-text text-muted">Gunakan huruf kecil dan tanda hubung (-) jika lebih dari satu kata.</small>
                                    @endif

                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="card-action text-end mt-4">
                            <button type="submit" class="btn btn-warning btn-sm text-white" {{ $role->name === 'admin' ? 'disabled' : '' }}>
                                <i class="fa fa-save me-1"></i> Perbarui Role
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection