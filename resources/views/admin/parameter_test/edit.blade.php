{{-- resources/views/admin/parameter_test/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edit Parameter Tes')

@section('content')

<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-3 w-100">
    <div>
        <h3 class="fw-bold mb-1">Edit Parameter Tes</h3>
        <h6 class="text-muted">Perbarui detail parameter pengujian cabang olahraga.</h6>
    </div>
</div>

<div class="mb-3">
    @include('admin.kategori_tests._navbar')
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Input Data Parameter Tes</h5>

            <a href="{{ route('admin.parameter-tests.index', [
                    'cabor'    => $parameterTest->cabor_id,
                    'kategori' => $parameterTest->kategori_tes_id
                ]) }}"
               class="btn btn-secondary">
                <i class="fa fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <form action="{{ route('admin.parameter-tests.update', $parameterTest->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Cabang Olahraga</label>
                <select name="cabor_id" class="form-select @error('cabor_id') is-invalid @enderror">
                    <option value="">-- Pilih Cabor --</option>
                    @foreach($cabors as $cabor)
                        <option value="{{ $cabor->id }}"
                            {{ old('cabor_id', $parameterTest->cabor_id) == $cabor->id ? 'selected' : '' }}>
                            {{ $cabor->nama_cabor }}
                        </option>
                    @endforeach
                </select>
                @error('cabor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori Tes</label>
                <select name="kategori_tes_id" class="form-select @error('kategori_tes_id') is-invalid @enderror">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoriTes as $kt)
                        <option value="{{ $kt->id }}"
                            {{ old('kategori_tes_id', $parameterTest->kategori_tes_id) == $kt->id ? 'selected' : '' }}>
                            {{ $kt->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_tes_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Parameter</label>
                <input type="text" name="nama_parameter"
                       class="form-control @error('nama_parameter') is-invalid @enderror"
                       value="{{ old('nama_parameter', $parameterTest->nama_parameter) }}">
                @error('nama_parameter') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Satuan</label>
                    <input type="text" name="satuan" class="form-control"
                           value="{{ old('satuan', $parameterTest->satuan) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Tipe Input</label>
                    <select name="tipe_input" class="form-select">
                        @foreach(['text','number','select','date','textarea'] as $tipe)
                            <option value="{{ $tipe }}"
                                {{ old('tipe_input', $parameterTest->tipe_input) == $tipe ? 'selected' : '' }}>
                                {{ ucfirst($tipe) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Urutan</label>
                    <input type="number" name="urutan" class="form-control"
                           value="{{ old('urutan', $parameterTest->urutan) }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Opsi (untuk Select)</label>
                <input type="text" name="opsi" class="form-control"
                       value="{{ old('opsi', is_array($parameterTest->opsi) ? implode(',', $parameterTest->opsi) : $parameterTest->opsi) }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $parameterTest->keterangan) }}</textarea>
            </div>
            <div class="text-end mt-4">
                <button type="submit" class="btn btn-success px-4 me-2">
                    <i class="fa fa-save me-1"></i> Update
                </button>
                <a href="{{ route('admin.parameter-tests.index', [
                        'cabor'    => $parameterTest->cabor_id,
                        'kategori' => $parameterTest->kategori_tes_id
                    ]) }}"
                   class="btn btn-danger px-4">
                    <i class="fa fa-times me-1"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection

