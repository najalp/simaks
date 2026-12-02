{{-- resources/views/admin/pelatih/partials/navbar.blade.php --}}

<ul class="nav nav-tabs nav-line nav-color-primary mb-4" role="tablist">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('pelatih.dashboard') ? 'active' : '' }}" 
           href="{{ route('pelatih.dashboard') }}">
            <i class="fas fa-home me-2"></i>Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('pelatih.profile') ? 'active' : '' }}" 
           href="{{ route('pelatih.profile') }}">
            <i class="fas fa-user me-2"></i>Profile Lengkap
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('pelatih.dokumen') ? 'active' : '' }}" 
           href="{{ route('pelatih.dokumen') }}">
            <i class="fas fa-certificate me-2"></i>Dokumen & Sertifikasi
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('pelatih.atlet') ? 'active' : '' }}" 
           href="{{ route('pelatih.atlet') }}">
            <i class="fas fa-users me-2"></i>Atlet Binaan
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('pelatih.akun') ? 'active' : '' }}" 
           href="{{ route('pelatih.akun') }}">
            <i class="fas fa-cog me-2"></i>Detail Akun
        </a>
    </li>
</ul>