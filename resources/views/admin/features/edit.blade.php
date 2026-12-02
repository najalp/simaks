@extends('layouts.admin')

@section('title', 'Edit Feature')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Edit Feature</h3>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Form Edit</h4>
                <a href="{{ route('admin.features.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.features.update', $feature) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       name="title" value="{{ old('title', $feature->title) }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="3">{{ old('description', $feature->description) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">List Items (Opsional - satu per baris)</label>
                                <textarea class="form-control" name="items" rows="4">{{ old('items', is_array($feature->items) ? implode("\n", $feature->items) : '') }}</textarea>
                                <small class="text-muted">Setiap baris akan menjadi list item dengan icon checkmark</small>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Image Position</label>
                                    <select class="form-control" name="image_position" required>
                                        <option value="left" {{ old('image_position', $feature->image_position) == 'left' ? 'selected' : '' }}>Left</option>
                                        <option value="right" {{ old('image_position', $feature->image_position) == 'right' ? 'selected' : '' }}>Right</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" class="form-control" name="sort_order" value="{{ old('sort_order', $feature->sort_order) }}">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Feature Image</label>
                                @if($feature->image)
                                    <div class="mb-2">
                                        <img src="{{ asset('web/assets/img/' . $feature->image) }}" 
                                             alt="{{ $feature->title }}" class="img-fluid rounded">
                                    </div>
                                @endif
                                <input type="file" class="form-control" name="image" accept="image/*">
                                <small class="text-muted">Format: JPG, PNG (Max: 2MB)</small>
                            </div>
                        </div>
                    </div>

                    <div class="card-action d-flex justify-content-end">
                        <button type="submit" class="btn btn-success me-2">
                            <i class="fa fa-save"></i> Update
                        </button>
                        <a href="{{ route('admin.features.index') }}" class="btn btn-danger">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection