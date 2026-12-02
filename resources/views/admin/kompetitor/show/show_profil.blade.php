{{-- resources/views/admin/kompetitor/show/show_profil.blade.php --}}

@php
    $backUrl = isset($fromCabor)
        ? route('admin.cabor.show', ['cabor' => $fromCabor, 'tab' => 'kompetitor'])
        : route('admin.kompetitor.index');
@endphp

<div class="card shadow-sm border-0">
    <div class="card-body position-relative">

        @php
            $backUrl = $fromCabor
                ? route('admin.cabor.show', ['cabor' => $fromCabor, 'tab' => 'kompetitor'])
                : route('admin.kompetitor.index');
        @endphp

        <a href="{{ $backUrl }}"
        class="btn btn-primary btn-sm position-absolute"
        style="top: 15px; right: 15px;">
            <i class="fa fa-arrow-left me-1"></i> Kembali
        </a>

        <div class="row align-items-center mt-4">

            <div class="col-md-3 text-center">
                <img src="{{ $kompetitor->foto 
                    ? asset('storage/' . $kompetitor->foto)
                    : asset('admin/assets/img/iconuser.png') }}"
                    class="rounded border"
                    style="width:160px;height:160px;object-fit:cover;">
            </div>

            <div class="col-md-9">
                <h3 class="fw-bold text-uppercase mb-2">{{ $kompetitor->nama_lengkap }}</h3>

                <p class="mb-1">
                    <strong>Gender:</strong> {{ ucfirst($kompetitor->gender) }}
                    <span class="mx-2">•</span>
                    <strong>Lahir:</strong> {{ $kompetitor->tempat_lahir }}, {{ $kompetitor->tanggal_lahir }}
                </p>

                <p class="mb-1">
                    <strong>Cabor:</strong> {{ $kompetitor->cabor?->nama_cabor ?? '-' }}
                </p>

                <p class="mb-1">
                    <strong>Nomor:</strong> {{ $kompetitor->nomor?->no_cabor ?? '-' }}
                </p>

                <p class="mb-0">
                    <strong>Spesialis:</strong> {{ $kompetitor->spesialis?->spesialis ?? '-' }}
                </p>
            </div>

        </div>
    </div>
</div>
