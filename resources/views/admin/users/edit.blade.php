{{-- resources/views/admin/users/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edit Pengguna')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Edit Pengguna</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.users.index') }}">Manajemen User</a></li>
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
                        <h4 class="card-title">Perbarui Data: {{ $user->name }}</h4>
                        {{-- Perbaikan Link Kembali: Membawa parameter role jika ada --}}
                        <a href="{{ route('admin.users.index', ['role' => request('role')]) }}" class="btn btn-secondary btn-sm ms-auto">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                        @csrf
                        @method('PUT')
                        
                        <input type="hidden" name="redirect_role" value="{{ request('role') }}">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Alamat Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Role (Hak Akses)</label>
                                    <select name="role_name" id="roleEditSelect" class="form-select form-control" required>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->name }}" {{ $user->getRoleNames()->first() == $role->name ? 'selected' : '' }}>
                                                {{ strtoupper($role->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row" id="kodeAdminEditField" style="display: {{ $user->hasRole('admin') ? 'block' : 'none' }}">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Kode Admin</label>
                                    <input type="text" name="kode_admin" class="form-control" value="{{ old('kode_admin', $user->kode_admin) }}" placeholder="Angka saja" pattern="[0-9]*">
                                </div>
                            </div>
                        </div>

                        <div class="row" id="kodePemprovEditField" style="display: {{ $user->hasRole('pemprov') ? 'block' : 'none' }}">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Kode Pemprov</label>
                                    <input type="text" name="kode_pemprov" class="form-control" value="{{ old('kode_pemprov', $user->kode_pemprov) }}" placeholder="Angka saja" pattern="[0-9]*">
                                </div>
                            </div>
                        </div>

                        <div class="separator-solid"></div>
                        <h5 class="fw-bold mt-3"><i class="fas fa-key me-2"></i> Ganti Password</h5>
                        <small class="text-muted d-block mb-3">Kosongkan jika tidak ingin mengubah password.</small>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Password Baru</label>
                                    <div class="input-group">
                                        <input type="password" id="edit_password" name="password" class="form-control">
                                        <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#edit_password">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Konfirmasi Password</label>
                                    <div class="input-group">
                                        <input type="password" id="edit_password_confirmation" name="password_confirmation" class="form-control">
                                        <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#edit_password_confirmation">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-action text-end mt-4">
                            <button type="submit" class="btn btn-warning btn-sm text-white">
                                <i class="fa fa-save me-1"></i> Perbarui Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = document.querySelector(this.dataset.target);
            const icon = this.querySelector('i');
            input.type = input.type === "password" ? "text" : "password";
            icon.classList.toggle("fa-eye");
            icon.classList.toggle("fa-eye-slash");
        });
    });

    document.getElementById('roleEditSelect').addEventListener('change', function() {
        const val = this.value;
        
        const adminField = document.getElementById('kodeAdminEditField');
        const disporaField = document.getElementById('kodePemprovEditField');

        adminField.style.display = 'none';
        disporaField.style.display = 'none';

        if (val === 'admin') adminField.style.display = 'block';
        if (val === 'dispora') disporaField.style.display = 'block'; 
    });
</script>
@endpush