{{-- resources/views/admin/kategori_tests/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edit Kategori Tes')

@section('content')

<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-3">
    <div>
        <h3 class="fw-bold mb-2">Edit Kategori Tes</h3>
        <h6 class="text-muted">
            Perbarui informasi kategori tes berikut.
        </h6>
    </div>
</div>

<div class="mb-3">
    @include('admin.kategori_tests._navbar')
</div>

<div class="card shadow-sm border-0">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="card-title mb-0">
            <i class="fa fa-edit me-2"></i> Formulir Edit Kategori Tes
        </h4>
        <a href="{{ route('admin.kategori-tes.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.kategori-tes.update', $kategoriTes->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Kategori</label>
                <input type="text" 
                       name="nama_kategori" 
                       class="form-control @error('nama_kategori') is-invalid @enderror"
                       value="{{ old('nama_kategori', $kategoriTes->nama_kategori) }}"
                       required>
                @error('nama_kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Keterangan</label>
                <textarea name="keterangan"
                          class="form-control @error('keterangan') is-invalid @enderror"
                          rows="3">{{ old('keterangan', $kategoriTes->keterangan) }}</textarea>

                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Urutan</label>
                <input type="number"
                       name="urutan"
                       class="form-control @error('urutan') is-invalid @enderror"
                       value="{{ old('urutan', $kategoriTes->urutan) }}">
                @error('urutan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="text-end">
                <button class="btn btn-warning">
                    <i class="fa fa-save"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
