{{-- resources/views/admin/pengurus-pb/index.blade.php--}}
@extends('layouts.admin')
@section('title', 'Manajemen Pengurus')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Manajemen Pengurus</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Administrasi</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Data Pengurus PB</a></li>
        </ul>
    </div>

    @include('admin.pengurus-pb._stats')

    <div class="row">
        <div class="col-md-12">
            @include('admin.pengurus-pb._table')
        </div>
    </div>
</div>
@endsection