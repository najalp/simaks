{{-- resources/views/admin/faqs/create.blade.php --}}
@extends('layouts.admin')
@section('title', 'Tambah FAQ')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Tambah FAQ</h3>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Form Tambah</h4>
                <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.faqs.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Question (Pertanyaan)</label>
                        <input type="text" class="form-control @error('question') is-invalid @enderror" 
                               name="question" value="{{ old('question') }}" 
                               placeholder="Contoh: Bagaimana cara melakukan pembayaran?" required>
                        @error('question')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Answer (Jawaban)</label>
                        <textarea class="form-control" name="answer" rows="6" 
                                  placeholder="Tulis jawaban lengkap di sini...">{{ old('answer') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sort Order</label>
                            <input type="number" class="form-control" name="sort_order" 
                                   value="{{ old('sort_order', 0) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-check mt-4">
                                <input type="checkbox" class="form-check-input" name="is_active" value="1" checked>
                                <label class="form-check-label">Active (Tampilkan di website)</label>
                            </div>
                        </div>
                    </div>

                    <div class="card-action d-flex justify-content-end">
                        <button type="submit" class="btn btn-success me-2">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                        <a href="{{ route('admin.faqs.index') }}" class="btn btn-danger">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection