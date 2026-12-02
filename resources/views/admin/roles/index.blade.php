{{-- resources/views/admin/roles/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Manajemen Role')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Manajemen Role</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home">
                <a href="{{ route('dashboard') }}"><i class="icon-home"></i></a>
            </li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item">
                <a href="{{ route('admin.users.index') }}">Manajemen User</a>
            </li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Data Role</a></li>
        </ul>
    </div>

    @include('admin.users._stats')

    <div class="row">
        <div class="col-md-12">
            @include('admin.users._sidebar-users')
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @include('admin.roles._tabel-roles')
        </div>
    </div>
</div>
@endsection