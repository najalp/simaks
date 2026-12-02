{{-- resources/views/admin/atlet/show/show_profil.blade.php --}}

@php
    $backUrl = isset($fromCabor)
        ? route('admin.cabor.show', ['cabor' => $fromCabor, 'tab' => 'atlet'])
        : route('admin.atlet.index');
@endphp

<div class="card shadow-sm border-0">
    <div class="card-body position-relative">

        <a href="{{ $backUrl }}"
           class="btn btn-primary btn-sm position-absolute"
           style="top: 15px; right: 15px;">
            <i class="fa fa-arrow-left me-1"></i> Kembali
        </a>

        <div class="row align-items-center mt-4">

            {{-- FOTO --}}
            <div class="col-md-3 text-center">
                <img src="{{ $atlet->foto 
                    ? asset('storage/' . $atlet->foto)
                    : asset('admin/assets/img/iconuser.png') }}"
                    class="rounded border"
                    style="width:160px;height:160px;object-fit:cover;">
            </div>

            <div class="col-md-9">
                <h3 class="fw-bold text-uppercase mb-2">{{ $atlet->nama_lengkap }}</h3>

                <p class="mb-2">
                    <strong>Id Atlet:</strong>
                    <span class="text-primary fw-bold">
                        {{ $atlet->user?->kode_atlet ?? 'Belum tersedia' }}
                    </span>
                </p>

                <p class="mb-1">
                    <strong>Gender:</strong> {{ ucfirst($atlet->gender) }}
                    <span class="mx-2">•</span>
                    <strong>Lahir:</strong> {{ $atlet->tempat_lahir }}, {{ $atlet->tanggal_lahir }}
                </p>

                <p class="mb-1">
                    <strong>Cabor:</strong> {{ $atlet->cabor?->nama_cabor ?? '-' }}
                </p>

                <p class="mb-1">
                    <strong>Nomor:</strong> {{ $atlet->nomor?->no_cabor ?? '-' }}
                </p>

                <p class="mb-0">
                    <strong>Spesialis:</strong> {{ $atlet->spesialis?->spesialis ?? '-' }}
                </p>
            </div>

        </div>
    </div>
</div>
