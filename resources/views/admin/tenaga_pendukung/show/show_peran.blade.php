{{-- resources/views/admin/tenaga_pendukung/show/show_peran.blade.php --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-light fw-bold">
        Peran & Status Tenaga Pendukung
    </div>

    <div class="card-body">

        <div class="row">
            <div class="col-md-4 mb-3">
                <strong>Peran / Jabatan</strong>
                <p>{{ ucfirst($tenaga->peran) }}</p>
            </div>

            <div class="col-md-4 mb-3">
                <strong>Status</strong>
                <p>
                    <span class="badge bg-{{ $tenaga->status == 'aktif' ? 'success' : 'secondary' }}">
                        {{ ucfirst($tenaga->status) }}
                    </span>
                </p>
            </div>

            <div class="col-md-4 mb-3">
                <strong>Tanggal Terdaftar</strong>
                <p>{{ $tenaga->created_at?->translatedFormat('d F Y H:i') }}</p>
            </div>

        </div>

        <hr>

        <div class="row mt-2">
            <div class="col-12">
                <strong>Cabor yang Diikuti</strong>

                @if ($tenaga->cabors->count() > 0)
                    <div class="mt-2">
                        @foreach ($tenaga->cabors as $c)
                            <span class="badge bg-primary me-1 mb-1 p-2">
                                <i class="fa fa-check-circle me-1"></i>
                                {{ $c->nama_cabor }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">Belum memilih cabor.</p>
                @endif
            </div>
        </div>

    </div>
</div>
