{{-- resources/views/admin/menus/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Manajemen Menu Sidebar')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Manajemen Menu Sidebar</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Manajemen Menu</a></li>
        </ul>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fa fa-check-circle me-2"></i> {!! session('success') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @include('admin.menus._stats')

    <div class="row">
        <div class="col-md-4">
            @include('admin.menus._form')
        </div>

        <div class="col-md-8">
            @include('admin.menus._table')
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleFields(isSection) {
        const fields = document.getElementById('link_fields');
        if (fields) {
            fields.style.display = isSection ? 'none' : 'block';
        }
    }
</script>
@endsection