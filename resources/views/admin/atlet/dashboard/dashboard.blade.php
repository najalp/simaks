@extends('layouts.user')

@section('title', 'Dashboard Atlet')
@section('page-title', 'Dashboard Saya')

@section('sidebar-menu')
    <div class="nav-section-title">Menu Utama</div>
    <div class="nav-item">
        <a href="{{ route('admin.atlet.dashboard') }}" class="nav-link {{ request()->routeIs('admin.atlet.dashboard') && !request()->has('section') ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
    </div>
    
    <div class="nav-item">
        <a href="{{ route('admin.atlet.dashboard.profile') }}" class="nav-link {{ request()->routeIs('admin.atlet.dashboard.profile') ? 'active' : '' }}">
            <i class="fas fa-user"></i>
            <span>Profil Saya</span>
        </a>
    </div>

    <div class="nav-section-title">Data & Performa</div>
    
    <div class="nav-item">
        <a href="{{ route('admin.atlet.dashboard.grafik') }}" class="nav-link {{ request()->routeIs('admin.atlet.dashboard.grafik') ? 'active' : '' }}">
            <i class="fas fa-chart-line"></i>
            <span>Grafik Perkembangan</span>
        </a>
    </div>
    
    <div class="nav-item">
        <a href="{{ route('admin.atlet.dashboard.hasiltes') }}" class="nav-link {{ request()->routeIs('admin.atlet.dashboard.hasiltes') ? 'active' : '' }}">
            <i class="fas fa-clipboard-check"></i>
            <span>Hasil Tes</span>
        </a>
    </div>
    
    <div class="nav-item">
        <a href="{{ route('admin.atlet.dashboard.fisikumum') }}" class="nav-link {{ request()->routeIs('admin.atlet.dashboard.fisikumum') ? 'active' : '' }}">
            <i class="fas fa-running"></i>
            <span>Tes Fisik Umum</span>
        </a>
    </div>
    
    <div class="nav-item">
        <a href="{{ route('admin.atlet.dashboard.headtohead') }}" class="nav-link {{ request()->routeIs('admin.atlet.dashboard.headtohead') ? 'active' : '' }}">
            <i class="fas fa-users"></i>
            <span>Head to Head</span>
        </a>
    </div>

    <div class="nav-section-title">Informasi</div>
    
    <div class="nav-item">
        <a href="{{ route('admin.atlet.dashboard.prestasi') }}" class="nav-link {{ request()->routeIs('admin.atlet.dashboard.prestasi') ? 'active' : '' }}">
            <i class="fas fa-trophy"></i>
            <span>Prestasi</span>
        </a>
    </div>
    
    <div class="nav-item">
        <a href="{{ route('admin.atlet.dashboard.alamat') }}" class="nav-link {{ request()->routeIs('admin.atlet.dashboard.alamat') ? 'active' : '' }}">
            <i class="fas fa-map-marker-alt"></i>
            <span>Alamat</span>
        </a>
    </div>
    
    <div class="nav-item">
        <a href="{{ route('admin.atlet.dashboard.dokumen') }}" class="nav-link {{ request()->routeIs('admin.atlet.dashboard.dokumen') ? 'active' : '' }}">
            <i class="fas fa-file-alt"></i>
            <span>Dokumen</span>
        </a>
    </div>
    
    <div class="nav-item">
        <a href="{{ route('admin.atlet.dashboard.pelatih') }}" class="nav-link {{ request()->routeIs('admin.atlet.dashboard.pelatih') ? 'active' : '' }}">
            <i class="fas fa-chalkboard-teacher"></i>
            <span>Pelatih Saya</span>
        </a>
    </div>
@endsection

@section('content')
    @include('admin.atlet.dashboard.partials.profile-header')
    
    @if($section === 'overview')
        @include('admin.atlet.dashboard.partials.overview')
    @elseif($section === 'profile')
        @include('admin.atlet.dashboard.partials.profile')
    @elseif($section === 'pelatih')
        @include('admin.atlet.dashboard.partials.pelatih')
    @elseif($section === 'grafik')
        @include('admin.atlet.dashboard.partials.grafik')
    @elseif($section === 'hasiltes')
        @include('admin.atlet.dashboard.partials.hasiltes')
    @elseif($section === 'hasiltes_detail')
        @include('admin.atlet.dashboard.partials.hasiltes_detail', compact('periode', 'kategori', 'existing', 'dokumen'))
    @elseif($section === 'fisikumum')
        @include('admin.atlet.dashboard.partials.fisikumum')
    @elseif($section === 'headtohead')
        @include('admin.atlet.dashboard.partials.headtohead')
    @elseif($section === 'prestasi')
        @include('admin.atlet.dashboard.partials.prestasi')
    @elseif($section === 'alamat')
        @include('admin.atlet.dashboard.partials.alamat')
    @elseif($section === 'dokumen')
        @include('admin.atlet.dashboard.partials.dokumen')
        @elseif($section === 'fisikumum')
    @include('admin.atlet.dashboard.partials.fisikumum')
@elseif($section === 'fisikumum_detail')
    @include('admin.atlet.dashboard.partials.fisikumum_detail', compact('periode'))
@elseif($section === 'headtohead')
    @else
    
        <div class="content-section">
            <div class="empty-state">
                <i class="fas fa-info-circle"></i>
                <h3>Section: {{ ucfirst($section) }}</h3>
                <p>Konten untuk section ini sedang dalam pengembangan.</p>
            </div>
        </div>
    @endif

    @include('admin.atlet.dashboard.partials.edit-modal')
@endsection