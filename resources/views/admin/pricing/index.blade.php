@extends('layouts.admin')

@section('title', 'Pricing Plans')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Pricing Plans</h3>
        <h6 class="op-7 mb-2">Kelola paket harga di homepage</h6>
    </div>
    <div class="ms-md-auto py-2 py-md-0">
        <a href="{{ route('admin.pricing.create') }}" class="btn btn-primary btn-round">
            <i class="fa fa-plus"></i> Tambah Plan
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Daftar Pricing Plans</h4>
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
                                <th>Plan Name</th>
                                <th width="150">Price</th>
                                <th>Features</th>
                                <th width="80">Featured</th>
                                <th width="150" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($plans as $plan)
                                <tr>
                                    <td>{{ $plan->sort_order }}</td>
                                    <td><strong>{{ $plan->name }}</strong></td>
                                    <td>
                                        <span class="badge badge-success" style="font-size: 14px;">
                                            {{ $plan->currency }}{{ number_format($plan->price, 2) }}{{ $plan->period }}
                                        </span>
                                    </td>
                                    <td>{{ count($plan->features ?? []) }} features</td>
                                    <td>
                                        @if($plan->is_featured)
                                            <span class="badge badge-warning">Featured</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.pricing.edit', $plan) }}" class="btn btn-sm btn-warning">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.pricing.destroy', $plan) }}" method="POST" class="d-inline">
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