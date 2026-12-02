{{-- resources/views/admin/kategori_tests/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Kategori Tes')

@section('content')

<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
  <div>
    <h3 class="fw-bold mb-1">Manajemen Kategori Tes</h3>
    <h6 class="text-muted">Kelola daftar kategori tes yang digunakan dalam Sport Science.</h6>
  </div>
</div>

<div class="mb-3">
    @include('admin.kategori_tests._navbar')
</div>

<div class="card shadow-sm border-0">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="fw-bold mb-0">
        <i class="fa fa-layer-group me-2"></i>Daftar Kategori Tes
      </h5>
      <a href="{{ route('admin.kategori-tes.create') }}" class="btn btn-primary">
        <i class="fa fa-plus"></i> Tambah Kategori
      </a>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark text-center">
          <tr>
            <th width="5%">No</th>
            <th>Nama Kategori</th>
            <th width="10%">Urutan</th>
            <th width="15%">Aksi</th>
          </tr>
        </thead>

        <tbody>
          @forelse ($kategori as $item)
            <tr class="text-center">
              <td>{{ $loop->iteration }}</td>
              <td class="text-start fw-semibold">
                {{ $item->nama_kategori }}
              </td>
              <td>{{ $item->urutan }}</td>
              <td>
                <div class="btn-group" role="group">
                  {{-- Edit --}}
                  <a href="{{ route('admin.kategori-tes.edit', $item->id) }}" 
                     class="btn btn-warning btn-sm">
                    <i class="fa fa-edit"></i>
                  </a>
                  <form action="{{ route('admin.kategori-tes.destroy', $item->id) }}" 
                        method="POST"
                        data-confirm-delete
                        data-item-name="{{ $item->nama_kategori }}"
                        class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                      <i class="fa fa-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center text-muted py-3">
                <i class="fa fa-info-circle me-1"></i>
                Belum ada kategori tes.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

  </div>
</div>

@endsection
