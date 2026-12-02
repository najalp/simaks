@extends('layouts.admin')

@section('title', 'Edit Testimonial')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Edit Testimonial</h3>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Form Edit</h4>
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           name="name" value="{{ old('name', $testimonial->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Position / Job Title</label>
                                    <input type="text" class="form-control" name="position" 
                                           value="{{ old('position', $testimonial->position) }}">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Company (Optional)</label>
                                <input type="text" class="form-control" name="company" 
                                       value="{{ old('company', $testimonial->company) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Testimonial Content</label>
                                <textarea class="form-control" name="content" rows="5">{{ old('content', $testimonial->content) }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Rating (1-5)</label>
                                    <select class="form-control" name="rating">
                                        <option value="5" {{ old('rating', $testimonial->rating) == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ (5)</option>
                                        <option value="4" {{ old('rating', $testimonial->rating) == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ (4)</option>
                                        <option value="3" {{ old('rating', $testimonial->rating) == 3 ? 'selected' : '' }}>⭐⭐⭐ (3)</option>
                                        <option value="2" {{ old('rating', $testimonial->rating) == 2 ? 'selected' : '' }}>⭐⭐ (2)</option>
                                        <option value="1" {{ old('rating', $testimonial->rating) == 1 ? 'selected' : '' }}>⭐ (1)</option>
                                    </select>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" class="form-control" name="sort_order" 
                                           value="{{ old('sort_order', $testimonial->sort_order) }}">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <div class="form-check mt-4">
                                        <input type="checkbox" class="form-check-input" name="is_active" value="1" 
                                               {{ old('is_active', $testimonial->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label">Active</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Photo</label>
                                @if($testimonial->image)
                                    <div class="mb-2 text-center">
                                        <img src="{{ asset('web/assets/img/testimonials/' . $testimonial->image) }}" 
                                             alt="{{ $testimonial->name }}" 
                                             class="rounded-circle" 
                                             style="width: 150px; height: 150px; object-fit: cover;">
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
                        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-danger">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection