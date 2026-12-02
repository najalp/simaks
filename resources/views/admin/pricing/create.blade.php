@extends('layouts.admin')

@section('title', 'Tambah Pricing Plan')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Tambah Pricing Plan</h3>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Form Tambah</h4>
                <a href="{{ route('admin.pricing.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pricing.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Plan Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       name="name" value="{{ old('name') }}" 
                                       placeholder="Free Plan, Business Plan, etc" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Currency</label>
                                    <input type="text" class="form-control" name="currency" 
                                           value="{{ old('currency', '$') }}" placeholder="$">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Price</label>
                                    <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" 
                                           name="price" value="{{ old('price', 0) }}" required>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Period</label>
                                    <input type="text" class="form-control" name="period" 
                                           value="{{ old('period', '/ month') }}" placeholder="/ month">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Button Text</label>
                                    <input type="text" class="form-control" name="button_text" 
                                           value="{{ old('button_text', 'Buy Now') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Button Link</label>
                                    <input type="text" class="form-control" name="button_link" 
                                           value="{{ old('button_link', '#') }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" class="form-control" name="sort_order" 
                                           value="{{ old('sort_order', 0) }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check mt-4">
                                        <input type="checkbox" class="form-check-input" name="is_featured" value="1" 
                                               {{ old('is_featured') ? 'checked' : '' }}>
                                        <label class="form-check-label">Featured Plan</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Features List (satu per baris)</label>
                                <textarea class="form-control" name="features" rows="12" 
                                          placeholder="Quam adipiscing vitae proin&#10;Nec feugiat nisl pretium&#10;-Feature disabled (gunakan tanda - untuk feature yang dinonaktifkan)">{{ old('features') }}</textarea>
                                <small class="text-muted">
                                    Gunakan tanda <code>-</code> di awal untuk feature yang dinonaktifkan<br>
                                    Contoh: <code>-Pharetra massa massa ultricies</code>
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="card-action d-flex justify-content-end">
                        <button type="submit" class="btn btn-success me-2">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                        <a href="{{ route('admin.pricing.index') }}" class="btn btn-danger">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection