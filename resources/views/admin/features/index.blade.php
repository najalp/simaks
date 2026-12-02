@extends('layouts.admin')

@section('title', 'Features Section')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Features Section</h3>
        <h6 class="op-7 mb-2">Kelola features di homepage (4 items)</h6>
    </div>
    <div class="ms-md-auto py-2 py-md-0">
        <a href="{{ route('admin.features.create') }}" class="btn btn-primary btn-round">
            <i class="fa fa-plus"></i> Tambah Feature
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Daftar Features</h4>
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
                                <th width="100">Image</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th width="100">Position</th>
                                <th width="150" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($features as $feature)
                                <tr>
                                    <td>{{ $feature->sort_order }}</td>
                                    <td>
                                        @if($feature->image)
                                            <img src="{{ asset('web/assets/img/' . $feature->image) }}" 
                                                 alt="{{ $feature->title }}" 
                                                 style="width: 60px; height: 40px; object-fit: cover;" 
                                                 class="rounded">
                                        @endif
                                    </td>
                                    <td><strong>{{ $feature->title }}</strong></td>
                                    <td>{{ Str::limit($feature->description, 60) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $feature->image_position == 'left' ? 'primary' : 'info' }}">
                                            {{ ucfirst($feature->image_position) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.features.edit', $feature) }}" class="btn btn-sm btn-warning">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.features.destroy', $feature) }}" method="POST" class="d-inline">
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
                                    <td colspan="6" class="text-center">Belum ada data</td>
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