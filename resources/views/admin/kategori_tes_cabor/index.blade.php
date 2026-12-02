{{-- resources/views/admin/kategori_tes_cabor/index.blade.php --}}
@extends('layouts.admin')
@section('title','Kategori Tes per Cabor')

@section('content')

<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-3">
    <div>
        <h3 class="fw-bold mb-2">Kategori Tes per Cabor</h3>
        <h6 class="text-muted">
            Kelola hubungan antara Kategori Tes dan Cabang Olahraga.
        </h6>
    </div>
</div>

<div class="mb-3">
    @include('admin.kategori_tests._navbar')
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-semibold mb-0">Manajemen Kategori Tes per Cabor</h4>
    <a href="{{ route('admin.kategori-tes-cabor.create', $selectedCabor ? ['cabor' => $selectedCabor] : []) }}"
       class="btn btn-primary">
        <i class="fa fa-plus"></i> Tambah
    </a>
</div>

<div class="row">

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-primary text-white fw-semibold">
                <i class="fa fa-dumbbell me-2"></i> Cabang Olahraga
            </div>

            <div class="list-group list-group-flush">
                @foreach($cabors as $c)
                    <a href="{{ route('admin.kategori-tes-cabor.index', ['cabor' => $c->id]) }}"
                       class="list-group-item list-group-item-action 
                            {{ $selectedCabor == $c->id ? 'active bg-primary text-white' : '' }}">
                        {{ $c->nama_cabor }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-md-9">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">

                @if(!$selectedCabor)
                    <div class="text-muted text-center py-4">
                        <i class="fa fa-info-circle me-1"></i>
                        Pilih cabang olahraga di sidebar untuk melihat daftar kategori tes.
                    </div>
                @else

                    <h5 class="fw-bold mb-3">
                        <i class="fa fa-layer-group me-2"></i>
                        Kategori Tes – 
                        <span class="text-primary">
                            {{ $cabors->firstWhere('id', $selectedCabor)?->nama_cabor }}
                        </span>
                    </h5>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Kategori</th>
                                    <th width="12%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($items as $it)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="fw-semibold">{{ $it->kategori->nama_kategori }}</td>
                                        <td class="text-center">
                                            <form action="{{ route('admin.kategori-tes-cabor.destroy', $it->id) }}"
                                                  method="POST"
                                                  data-confirm-delete
                                                  data-item-name="{{ $it->kategori->nama_kategori }}">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-danger btn-sm">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">
                                            Belum ada kategori untuk cabor ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

