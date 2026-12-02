{{-- resources/views/admin/event/cabor/detail_event_card.blade.php --}}

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body position-relative">

        <a href="{{ route('admin.event.index') }}"
           class="btn btn-sm btn-secondary position-absolute"
           style="top: 15px; right: 15px;">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>

        <div class="row align-items-center mt-4">

            <div class="col-md-3 text-center">
                @php
                    $gambar = $event->gambar_event
                        ? asset('storage/' . $event->gambar_event)
                        : asset('admin/assets/img/noimage.png');
                @endphp

                <img src="{{ $gambar }}" class="img-fluid rounded" style="max-height:180px; object-fit:cover;">
            </div>

            <div class="col-md-9">
                <h4 class="fw-bold text-uppercase mb-2">{{ $event->nama_event }}</h4>

                <div class="mb-2 text-muted">
                    Periode: {{ $event->tanggal_mulai }} s/d {{ $event->tanggal_selesai }}
                </div>

                @if ($event->jenis && $event->jenis->kejuaraan)
                    <div class="text-muted">
                        <strong>{{ $event->jenis->kejuaraan->nama_kejuaraan }}</strong><br>
                        {{ $event->jenis->nama_jenis }}
                    </div>
                @endif
            </div>

        </div>

    </div>
</div>
