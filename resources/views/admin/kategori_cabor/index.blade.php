{{-- resources/views/admin/kategori_cabor/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Data Kategori Cabor')
@section('content')

<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
  <div>
    <h3 class="fw-bold mb-3">Manajemen Kategori Cabor</h3>
    <h6 class="op-7 mb-2">Kelola kategori cabang olahraga berdasarkan Cabor Putra & Putri.</h6>
  </div>
</div>

<div class="mb-3">
     @include('admin.cabor._navbar')
</div>

<div class="card shadow-sm border-0">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <ul class="nav nav-tabs nav-line nav-color-secondary" id="kategoriTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active fw-semibold"
                  data-bs-toggle="tab"
                  data-bs-target="#semua"
                  type="button">
            <i class="fa fa-layer-group me-1"></i> Semua Kategori
          </button>
        </li>

        <li class="nav-item" role="presentation">
          <button class="nav-link fw-semibold"
                  data-bs-toggle="tab"
                  data-bs-target="#putra"
                  type="button">
            <i class="fa fa-male me-1"></i> Kategori Putra
          </button>
        </li>

        <li class="nav-item" role="presentation">
          <button class="nav-link fw-semibold"
                  data-bs-toggle="tab"
                  data-bs-target="#putri"
                  type="button">
            <i class="fa fa-female me-1"></i> Kategori Putri
          </button>
        </li>

      </ul>

      <a href="{{ route('admin.kategori-cabor.create') }}" class="btn btn-primary ms-3">
        <i class="fa fa-plus"></i> Tambah Kategori Baru
      </a>

    </div>
    <div class="tab-content" id="kategoriTabsContent">
      <div class="tab-pane fade show active" id="semua">
        @include('admin.kategori_cabor.partials._table', [
            'kategoriCabors' => $kategoriCabors
        ])
      </div>
      <div class="tab-pane fade" id="putra">
        @include('admin.kategori_cabor.partials._table', [
            'kategoriCabors' => $kategoriCabors->filter(fn($c) => $c->cabor->gender === 'putra'),
            'hidePagination' => true
        ])
      </div>
      <div class="tab-pane fade" id="putri">
        @include('admin.kategori_cabor.partials._table', [
            'kategoriCabors' => $kategoriCabors->filter(fn($c) => $c->cabor->gender === 'putri'),
            'hidePagination' => true
        ])
      </div>
    </div>
  </div>
</div>
@endsection
