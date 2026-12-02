{{-- resources/views/admin/wasit/show/tabs.blade.php --}}

@php
    $baseRoute = route('admin.wasit.show', $wasit);
    $activeTab = request()->query('tab', 'profil');
@endphp

<ul class="nav nav-tabs nav-line nav-color-secondary mt-2">

    <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'profil' ? 'active' : '' }}"
            href="{{ $baseRoute }}?tab=profil">
            <i class="fa fa-user me-1"></i> Profil Lengkap
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'alamat' ? 'active' : '' }}"
            href="{{ $baseRoute }}?tab=alamat">
            <i class="fa fa-map-marker-alt me-1"></i> Alamat
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'dokumen' ? 'active' : '' }}"
            href="{{ $baseRoute }}?tab=dokumen">
            <i class="fa fa-file-contract me-1"></i> Dokumen & Sertifikasi
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'peran' ? 'active' : '' }}"
            href="{{ $baseRoute }}?tab=peran">
            <i class="fa fa-user-tag me-1"></i> Peran Wasit
        </a>
    </li>

</ul>
