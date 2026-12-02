{{-- resources/views/admin/pengurus-pb/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edit Pengurus PB')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Edit Pengurus</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.pengurus-pb.index') }}">Manajemen Pengurus</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Edit Data</a></li>
        </ul>
    </div>

    @include('admin.pengurus-pb._edit_header')

    <div class="row mt-4">
        <div class="col-md-12">
            <form action="{{ route('admin.pengurus-pb.update', $pengurusPb->id) }}" method="POST" enctype="multipart/form-data" id="form-edit">
                @csrf
                @method('PUT')
                
                @include('admin.pengurus-pb._edit_identity')

                @include('admin.pengurus-pb._edit_leadership')

                @include('admin.pengurus-pb._edit_legal')

                <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                    <div class="card-body text-end">
                        <a href="{{ route('admin.pengurus-pb.index') }}" class="btn btn-secondary me-2" style="border-radius: 6px;">
                            <i class="fas fa-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-warning text-white px-5 shadow" style="border-radius: 6px;">
                            <i class="fas fa-save me-2"></i>Perbarui Data
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

@include('admin.pengurus-pb._edit_scripts')

@endsection