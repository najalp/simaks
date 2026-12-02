{{-- resources/views/admin/menus/create.blade.php --}}
@extends('layouts.admin')
@section('title', 'Tambah Menu Baru')

@section('content')
<div class="page-inner">
    <div class="page-header mb-3">
        <h4 class="page-title">Tambah Menu Baru</h4>
        <ul class="breadcrumbs">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.menus.index') }}">Manajemen Menu</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Tambah</a></li>
        </ul>
    </div>

    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-sm border-0" style="border-radius: 10px;">
                <div class="card-header bg-white">
                    <h5 class="card-title fw-bold">Formulir Menu</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.menus.store') }}" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <label class="fw-bold">Tipe Menu</label>
                            <div class="d-flex gap-4 mt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="is_section" id="type_menu" value="0" checked onclick="toggleFields(false)">
                                    <label class="form-check-label" for="type_menu">Menu Link Biasa</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="is_section" id="type_section" value="1" onclick="toggleFields(true)">
                                    <label class="form-check-label" for="type_section">Judul Section (Pemisah)</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="fw-bold">Nama Menu <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Contoh: Data Cabor" required>
                        </div>

                        <div id="link_fields">
                            <div class="form-group mb-3">
                                <label class="fw-bold">Icon Class (FontAwesome)</label>
                                <input type="text" name="icon" class="form-control" placeholder="Contoh: fas fa-dumbbell">
                                <small class="text-muted">Cari icon di <a href="https://fontawesome.com/v5/search" target="_blank">FontAwesome</a></small>
                            </div>

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group mb-3">
                                        <label class="fw-bold">Route Name Laravel</label>
                                        <input type="text" name="route" class="form-control" placeholder="Contoh: admin.pemprov.dashboard">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group mb-3">
                                        <label class="fw-bold">Route Param (Opsional)</label>
                                        <input type="text" name="route_param" class="form-control" placeholder="Contoh: cabor">
                                        <small class="text-muted">Untuk ?tab=cabor</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="fw-bold">Urutan (Order)</label>
                                    <input type="number" name="order" class="form-control" value="0" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="fw-bold">Kategori Menu</label>
                                    <select name="category" class="form-select">
                                        <option value="pemprov" selected>Pemprov Sidebar</option>
                                        <option value="admin">Admin Sidebar</option>
                                        <option value="cabor">Cabor Sidebar</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group text-end mt-4">
                            <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary me-2">Batal</a>
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save me-1"></i> Simpan Menu</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    function toggleFields(isSection) {
        const fields = document.getElementById('link_fields');
        if (isSection) {
            fields.style.display = 'none';
        } else {
            fields.style.display = 'block';
        }
    }
</script>
@endsection

@endsection