{{---- resources/views/admin/parameter_test/create.blade.php ----}}
@extends('layouts.admin')
@section('title', 'Tambah Parameter Tes')

@section('content')

<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-3 w-100">
    <div>
        <h3 class="fw-bold mb-1">Tambah Parameter Tes</h3>
        <h6 class="text-muted">Masukkan detail parameter pengujian untuk cabang olahraga.</h6>
    </div>

    <div class="ms-md-auto mt-3 mt-md-0">
        @php
            $indexParams = [];
            if (!empty($selectedCabor)) $indexParams['cabor'] = $selectedCabor;
            if (!empty($selectedKategori)) $indexParams['kategori'] = $selectedKategori;
        @endphp
    </div>
</div>

<div class="mb-3">
    @include('admin.kategori_tests._navbar')
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Input Data Parameter Tes</h5>
            <a href="{{ route('admin.parameter-tests.index', $indexParams) }}"
               class="btn btn-secondary">
                <i class="fa fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <form action="{{ route('admin.parameter-tests.store') }}" method="POST">
            @csrf
            @if(isset($caborModel))
                <div class="mb-3">
                    <label class="form-label fw-semibold">Cabang Olahraga</label>
                    <input type="text" class="form-control bg-light fw-semibold"
                           value="{{ $caborModel->nama_cabor }}" readonly>
                    <input type="hidden" name="cabor_id" value="{{ $caborModel->id }}">
                </div>
            @else
                <div class="mb-3">
                    <label class="form-label fw-semibold">Cabang Olahraga</label>
                    <select name="cabor_id"
                            class="form-select @error('cabor_id') is-invalid @enderror">
                        <option value="">-- Pilih Cabor --</option>
                        @foreach($cabors as $cabor)
                            <option value="{{ $cabor->id }}"
                                {{ old('cabor_id', $selectedCabor) == $cabor->id ? 'selected' : '' }}>
                                {{ $cabor->nama_cabor }}
                            </option>
                        @endforeach
                    </select>
                    @error('cabor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            @endif
            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori Tes</label>

                @if(isset($selectedCabor) && $selectedCabor && $kategoriTes->isEmpty())
                    <div class="alert alert-warning py-2">
                        <i class="fa fa-exclamation-triangle me-1"></i>
                        Belum ada kategori tes untuk cabor ini.
                        <a href="{{ route('admin.kategori-tes-cabor.create', ['cabor' => $selectedCabor]) }}"
                           class="btn btn-link btn-sm">Tambah Kategori Tes</a>
                    </div>
                    <input type="hidden" name="kategori_tes_id">
                @else
                    <select name="kategori_tes_id"
                            class="form-select @error('kategori_tes_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori Tes --</option>
                        @foreach($kategoriTes as $kt)
                            <option value="{{ $kt->id }}"
                                {{ old('kategori_tes_id', $selectedKategori) == $kt->id ? 'selected' : '' }}>
                                {{ $kt->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_tes_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                @endif
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Parameter</label>
                <input type="text"
                       name="nama_parameter"
                       class="form-control @error('nama_parameter') is-invalid @enderror"
                       placeholder="Contoh: VO₂ Max"
                       value="{{ old('nama_parameter') }}">
                @error('nama_parameter') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Satuan</label>
                    <input type="text" name="satuan" class="form-control"
                           placeholder="kg, %, cm" value="{{ old('satuan') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tipe Input</label>
                    <select name="tipe_input" class="form-select">
                        @foreach(['text','number','select','date','textarea'] as $tipe)
                            <option value="{{ $tipe }}"
                                {{ old('tipe_input', 'text') == $tipe ? 'selected' : '' }}>
                                {{ ucfirst($tipe) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Urutan</label>
                    <input type="number" name="urutan" min="1"
                           class="form-control"
                           value="{{ old('urutan', $nextOrder) }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Opsi (untuk tipe Select)</label>
                <input type="text" name="opsi" class="form-control"
                       placeholder="Pisahkan dengan koma. Contoh: Baik,Cukup,Kurang"
                       value="{{ old('opsi') }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan') }}</textarea>
            </div>
            <div class="text-end mt-4">
                <button type="submit" class="btn btn-success px-4 me-2">
                    <i class="fa fa-save me-1"></i> Simpan
                </button>
                <a href="{{ route('admin.parameter-tests.index', $indexParams) }}"
                   class="btn btn-danger px-4">
                    <i class="fa fa-times me-1"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection


