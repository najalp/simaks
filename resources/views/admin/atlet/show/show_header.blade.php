{{-- resources/views/admin/atlet/show/show_header.blade.php --}}
@php
    $fromCabor = request()->query('fromCabor');

    if ($fromCabor) {
        $backUrl = route('admin.cabor.show', $fromCabor);
    } 
    else {
        $backUrl = route('admin.atlet.index');
    }
@endphp

<div class="mb-3">
    <a href="{{ $backUrl }}" class="btn btn-secondary btn-sm">
        <i class="fa fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">

        <div class="row align-items-center">
            <div class="col-md-3 text-center">
                <img src="{{ $atlet->foto ? asset('storage/'.$atlet->foto) : asset('admin/assets/img/iconuser.png') }}"
                    class="rounded border"
                    style="width:160px;height:160px;object-fit:cover;">
            </div>

            <div class="col-md-9">

                <h3 class="fw-bold text-uppercase mb-1">{{ $atlet->nama_lengkap }}</h3>

                <p class="mb-2">
                    <strong>Kode Atlet:</strong>
                    <span class="text-primary fw-bold">
                        {{ $atlet->user?->kode_atlet ?? 'Belum tersedia' }}
                    </span>
                </p>

                <p class="text-muted mb-2">
                    <strong>Gender:</strong> {{ ucfirst($atlet->gender) }}  
                    <span class="mx-2">|</span>
                    <strong>Lahir:</strong> {{ $atlet->tempat_lahir }}, {{ $atlet->tanggal_lahir }}
                </p>

                <p class="mb-1"><strong>Cabor:</strong> {{ $atlet->cabor?->nama_cabor ?? '-' }}</p>
                <p class="mb-1"><strong>Nomor:</strong> {{ $atlet->nomor?->no_cabor ?? '-' }}</p>
                <p class="mb-0"><strong>Spesialis:</strong> {{ $atlet->spesialis?->spesialis ?? '-' }}</p>

            </div>
        </div>

    </div>
</div>
