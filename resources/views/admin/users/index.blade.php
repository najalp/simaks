{{-- resources/views/admin/users/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Manajemen Pengguna')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Manajemen Pengguna</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Manajemen User</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item">
                <a href="#">{{ isset($viewType) && $viewType == 'roles' ? 'Data Role' : 'Data User' }}</a>
            </li>
        </ul>
    </div>

    @include('admin.users._stats')

    <div class="row">
        <div class="col-md-12">
            @include('admin.users._sidebar-users')
        </div>
    </div>

    <div class="row">
        @if(isset($viewType) && $viewType == 'roles')
            <div class="col-md-12">
                @include('admin.roles._tabel-roles')
            </div>
        @else
            <div class="col-md-3">
                @include('admin.users._sidebar-filter') 
            </div>
            <div class="col-md-9">
                @include('admin.users._tabel-users')
            </div>
        @endif
    </div>
</div>
@endsection