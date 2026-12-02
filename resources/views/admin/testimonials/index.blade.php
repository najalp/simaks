@extends('layouts.admin')

@section('title', 'Testimonials')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Testimonials</h3>
        <h6 class="op-7 mb-2">Kelola testimoni pelanggan di homepage</h6>
    </div>
    <div class="ms-md-auto py-2 py-md-0">
        <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary btn-round">
            <i class="fa fa-plus"></i> Tambah Testimonial
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Daftar Testimonials</h4>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="50">Order</th>
                                <th width="80">Photo</th>
                                <th>Name</th>
                                <th>Position</th>
                                <th>Content</th>
                                <th width="100">Rating</th>
                                <th width="80">Status</th>
                                <th width="150" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($testimonials as $testimonial)
                                <tr>
                                    <td>{{ $testimonial->sort_order }}</td>
                                    <td>
                                        @if($testimonial->image)
                                            <img src="{{ asset('web/assets/img/testimonials/' . $testimonial->image) }}" 
                                                 alt="{{ $testimonial->name }}" 
                                                 class="rounded-circle" 
                                                 style="width: 50px; height: 50px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" 
                                                 style="width: 50px; height: 50px;">
                                                <span class="text-white">{{ substr($testimonial->name, 0, 1) }}</span>
                                            </div>
                                        @endif
                                    </td>
                                    <td><strong>{{ $testimonial->name }}</strong></td>
                                    <td>{{ $testimonial->position }}</td>
                                    <td>{{ Str::limit($testimonial->content, 50) }}</td>
                                    <td>
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star-fill" style="color: {{ $i <= $testimonial->rating ? '#ffc107' : '#ddd' }};"></i>
                                        @endfor
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $testimonial->is_active ? 'success' : 'secondary' }}">
                                            {{ $testimonial->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="btn btn-sm btn-warning">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">Belum ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection