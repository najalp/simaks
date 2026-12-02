{{-- resources/views/admin/cabor/partials/_detail_card.blade.php --}}

@php
    $gambar = $cabor->gambar
        ? asset('storage/' . $cabor->gambar)
        : asset('admin/assets/img/iconuser.png');

    $jumlahNomor = $cabor->nomors->count();
    $jumlahSpesialis = $cabor->nomors->flatMap->spesialis->count();
@endphp

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body position-relative">

        {{-- Tombol Kembali --}}
        <a href="{{ route('admin.cabor.index') }}"
           class="btn btn-sm btn-secondary position-absolute"
           style="top: 15px; right: 15px;">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>

        <div class="row align-items-center mt-4">

            {{-- Gambar --}}
            <div class="col-md-3 text-center">
                <img src="{{ $gambar }}"
                     class="img-fluid rounded"
                     style="max-height: 180px; object-fit:contain;">
            </div>

            {{-- Detail --}}
            <div class="col-md-9">

                {{-- Nama Cabor --}}
                <h4 class="fw-bold text-uppercase mb-2">
                    {{ $cabor->nama_cabor }}
                </h4>

                {{-- Subinfo seperti di _cards.blade.php --}}
                <div class="cabor-subinfo mb-3" style="font-size: 1rem; color: #4b5563;">
                    {{ $jumlahNomor }} Nomor — {{ $jumlahSpesialis }} Spesialis
                </div>

            </div>
        </div>

    </div>
</div>
