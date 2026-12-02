{{-- resources/views/admin/kategori_tes_cabor/create.blade.php --}}
@extends('layouts.admin')
@section('title','Tambah Kategori Tes Cabor')

@section('content')

<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-3 w-100">
    <div>
        <h3 class="fw-bold mb-1">Tambah Kategori Tes untuk Cabor</h3>
        <h6 class="text-muted">
            Pilih cabang olahraga, lalu centang kategori tes yang ingin ditambahkan.
        </h6>
    </div>
</div>

<div class="mb-3">
    @include('admin.kategori_tests._navbar')
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Input Data Kategori Tes Cabang Olahraga</h5>

            <a href="{{ route('admin.kategori-tes-cabor.index') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>

        <form action="{{ route('admin.kategori-tes-cabor.store') }}" method="POST">
            @csrf
            @if($selectedCabor)
                @php
                    $selected = $cabors->firstWhere('id', $selectedCabor);
                @endphp
                <div class="mb-3">
                    <label class="form-label fw-semibold">Cabang Olahraga</label>
                    <input type="text" class="form-control bg-light fw-semibold"
                           value="{{ $selected->nama_cabor }}" readonly>
                    <input type="hidden" name="cabor_id" value="{{ $selected->id }}">
                </div>
            @else
                <div class="mb-3">
                    <label class="form-label fw-semibold">Cabang Olahraga</label>
                    <select name="cabor_id" class="form-select @error('cabor_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Cabor --</option>
                        @foreach($cabors as $c)
                            <option value="{{ $c->id }}">{{ $c->nama_cabor }}</option>
                        @endforeach
                    </select>
                    @error('cabor_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            @endif

            <h5 class="fw-bold mt-4 mb-2">Pilih Kategori Tes</h5>
            <div class="mb-3">
                <label class="form-label fw-semibold d-block">Kategori Tes (master)</label>
                <div class="border rounded p-3 bg-light">
                    @foreach($kategori as $kt)
                        @php
                            $already = in_array($kt->id, $existingKategori ?? []);
                        @endphp
                        <div class="form-check mb-2">
                            <input type="checkbox"
                                   class="form-check-input"
                                   id="kategori_{{ $kt->id }}"
                                   name="{{ $already ? '' : 'kategori_tes_id[]' }}"
                                   value="{{ $kt->id }}"
                                   {{ $already ? 'checked disabled' : '' }}>

                            <label class="form-check-label" for="kategori_{{ $kt->id }}">
                                {{ $kt->nama_kategori }}
                                @if($already)
                                    <span class="text-muted small">(sudah ada)</span>
                                @endif
                            </label>
                        </div>
                    @endforeach
                </div>
                @error('kategori_tes_id')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="text-end mt-4">
                <button class="btn btn-success px-4">
                    <i class="fa fa-save me-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection



