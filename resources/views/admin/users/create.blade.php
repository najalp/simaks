{{-- resources/views/admin/users/create.blade.php --}}
@extends('layouts.admin')
@section('title', 'Tambah Pengguna Baru')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Tambah Pengguna</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.users.index') }}">Manajemen User</a></li>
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
                        <h4 class="card-title">Formulir Data Pengguna</h4>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm ms-auto">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('admin.users.store') }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Alamat Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Role (Hak Akses) <span class="text-danger">*</span></label>
                                    <select name="role_name" id="roleSelect" class="form-select form-control" required>
                                        <option disabled selected>-- Pilih Role --</option>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->name }}">{{ strtoupper($role->name) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row" id="kodeAdminField" style="display:none;">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Kode Admin <span class="text-danger">*</span></label>
                                    <input type="text" name="kode_admin" class="form-control" placeholder="Masukkan angka saja" pattern="[0-9]*">
                                    <small class="form-text text-muted">Wajib diisi untuk role Admin.</small>
                                </div>
                            </div>
                        </div>

                        <div class="row" id="kodePemprovField" style="display:none;">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Kode Pemprov <span class="text-danger">*</span></label>
                                    <input type="text" name="kode_pemprov" class="form-control" placeholder="Masukkan angka saja" pattern="[0-9]*">
                                    <small class="form-text text-muted">Wajib diisi untuk role Pemprov.</small>
                                </div>
                            </div>
                        </div>

                        <div class="separator-solid"></div>
                        <h5 class="fw-bold mt-3"><i class="fas fa-lock me-2"></i> Keamanan Akun</h5>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" id="password" name="password" class="form-control" required>
                                        <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#password">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Konfirmasi Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                                        <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#password_confirmation">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-action text-end mt-4">
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="fa fa-save me-1"></i> Simpan Data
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

    document.getElementById('roleSelect').addEventListener('change', function() {
        const val = this.value;
        
        const adminField = document.getElementById('kodeAdminField');
        const disporaField = document.getElementById('kodePemprovField'); 

        adminField.style.display = 'none';
        disporaField.style.display = 'none';

        if (val === 'admin') adminField.style.display = 'block';
        if (val === 'dispora') disporaField.style.display = 'block'; 
    });
</script>
@endpush