{{-- resources/views/admin/tes/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Manajemen Tes')

@section('content')

@php
    $activeTab = request('tab', 'keterampilan'); 
    $show      = request('show');

    // Pengaturan default 'show' berdasarkan tab yang aktif
    if ($activeTab === 'umum') {
        $show = $show ?? 'kategori';
    } elseif ($activeTab === 'fisik_cabor') {
        $show = $show ?? 'fisik_cabor';
    } elseif ($activeTab === 'fisik_umum') {
        $show = $show ?? 'fisik_umum';
    } elseif ($activeTab === 'kesehatan') {
        $show = $show ?? 'kesehatan';
    } elseif ($activeTab === 'psikologi') {
        $show = $show ?? 'psikologi'; 
    }

    $umumPartials = [
        'kategori' => 'admin.tes.partials.kategori_index',
        'jenis'    => 'admin.tes.partials.jenis_index',
        'item'     => 'admin.tes.partials.item_index',
    ];

    $views = [
        'keterampilan'    => 'admin.tes.partials.keterampilan_index',
        'fisik_cabor'     => 'admin.tes.partials.fisik_cabor_index',
        'fisik_umum'      => 'admin.tes.partials.fisik_umum_index',
        'fisik_umum_item' => 'admin.tes.partials.item_fisik_umum_index',
        'kesehatan'       => 'admin.tes.partials.kesehatan_index',
        'kesehatan_item'  => 'admin.tes.partials.item_kesehatan_index',
        'psikologi'       => 'admin.tes.partials.psikologi_index',      
        'psikologi_item'  => 'admin.tes.partials.item_psikologi_index', 
        'rekam'           => 'admin.tes.partials.rekam_jejak_index',
        'kategori_atlet'  => 'admin.tes.partials.kategori_atlet_index',
    ];
@endphp

<div class="page-inner">
    <h3 class="fw-bold mb-3">Manajemen Sport Science</h3>

    <ul class="nav nav-tabs nav-line nav-color-secondary">
        
        {{-- SEMENTARA DITUTUP (HIDE)
        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'umum' ? 'active' : '' }}"
               href="{{ route('admin.tes.index', ['tab' => 'umum']) }}">
                <i class="fa fa-layer-group me-1"></i> Tes Umum
            </a>
        </li>
        --}}

        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'keterampilan' ? 'active' : '' }}"
               href="{{ route('admin.tes.index', ['tab' => 'keterampilan']) }}">
                <i class="fa fa-chart-line me-1"></i> Tes Keterampilan
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'fisik_cabor' ? 'active' : '' }}"
               href="{{ route('admin.tes.index', ['tab' => 'fisik_cabor']) }}">
                <i class="fa fa-dumbbell me-1"></i> Tes Fisik Cabor
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'fisik_umum' ? 'active' : '' }}"
               href="{{ route('admin.tes.index', ['tab' => 'fisik_umum']) }}">
                <i class="fa fa-list-alt me-1"></i> Tes Fisik Umum
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'kesehatan' ? 'active' : '' }}"
               href="{{ route('admin.tes.index', ['tab' => 'kesehatan']) }}">
                <i class="fa fa-heartbeat me-1 text-danger"></i> Tes Kesehatan
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'psikologi' ? 'active' : '' }}"
               href="{{ route('admin.tes.index', ['tab' => 'psikologi']) }}">
                <i class="fa fa-brain me-1 text-info"></i> Tes Psikologi
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'rekam' ? 'active' : '' }}"
               href="{{ route('admin.tes.index', ['tab' => 'rekam']) }}">
                <i class="fa fa-history me-1"></i> Rekam Jejak
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'kategori_atlet' ? 'active' : '' }}"
            href="{{ route('admin.tes.index', ['tab' => 'kategori_atlet']) }}">
                <i class="fa fa-users me-1"></i> Kategori Atlet
            </a>
        </li>
    </ul>

    <div class="mt-3">
        @if($activeTab === 'umum')
            @include($umumPartials[$show] ?? $umumPartials['kategori'])

        @elseif($activeTab === 'keterampilan')
            @include($views['keterampilan'])

        @elseif($activeTab === 'fisik_cabor')
            @include($views['fisik_cabor'])

        @elseif($activeTab === 'fisik_umum')
            @if($show === 'fisik_umum_item')
                @include($views['fisik_umum_item'])
            @else
                @include($views['fisik_umum'])
            @endif

        @elseif($activeTab === 'kesehatan')
            @if($show === 'kesehatan_item')
                @include($views['kesehatan_item'])
            @else
                @include($views['kesehatan'])
            @endif

        @elseif($activeTab === 'psikologi')
            @if($show === 'psikologi_item')
                @include($views['psikologi_item'])
            @else
                @include($views['psikologi'])
            @endif

        @elseif($activeTab === 'rekam')
            @include($views['rekam'])

        @elseif($activeTab === 'kategori_atlet')
            @include($views['kategori_atlet'])
        @endif
    </div>
</div>

@endsection