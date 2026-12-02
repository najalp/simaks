{{-- resources/views/admin/event/show.blade.php --}}
@extends('layouts.admin')
@section('title', 'Detail Event')

@section('content')
<div class="page-inner">
    @include('admin.event._show_header')
    @include('admin.event._show_alert')
    @include('admin.event._show_hero')
    @include('admin.event._show_nav_tabs')
    <div class="tab-content">
        @include('admin.event._show_tab_cabor')
        @include('admin.event._show_tab_peserta')
    </div>
</div>

@include('admin.event._show_scripts')

@endsection