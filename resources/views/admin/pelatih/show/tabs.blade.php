{{-- resources/views/admin/pelatih/show/tabs.blade.php --}}
@php
    $baseRoute = route('admin.pelatih.show', $pelatih);
    $activeTab = request()->query('tab', 'profil');
@endphp

<ul class="nav nav-tabs nav-line nav-color-secondary mt-2" id="pelatihTabs" role="tablist">
    <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'profil' ? 'active' : '' }}"
            href="{{ $baseRoute }}?tab=profil">
            <i class="fa fa-user me-1"></i> Profil Lengkap
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'dokumen' ? 'active' : '' }}"
            href="{{ $baseRoute }}?tab=dokumen">
            <i class="fa fa-file-contract me-1"></i> Dokumen & Sertifikasi
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'akun' ? 'active' : '' }}"
            href="{{ $baseRoute }}?tab=akun">
            <i class="fa fa-lock me-1"></i> Detail Akun
        </a>
    </li>

</ul>