{{-- resources/views/admin/wasit/show/show_peran.blade.php --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-light fw-bold">
        Peran & Status Wasit
    </div>

    <div class="card-body">
        <div class="row">

            {{-- PERAN --}}
            <div class="col-md-4 mb-3">
                <strong>Peran Wasit</strong>
                <p>{{ $wasit->tingkat ?? '-' }}</p>
            </div>

            {{-- STATUS --}}
            <div class="col-md-4 mb-3">
                <strong>Status</strong>
                <p>
                    <span class="badge bg-{{ $wasit->status_aktif == 'aktif' ? 'success' : 'secondary' }}">
                        {{ ucfirst($wasit->status_aktif) }}
                    </span>
                </p>
            </div>

            {{-- TANGGAL --}}
            <div class="col-md-4 mb-3">
                <strong>Tanggal Terdaftar</strong>
                <p>{{ $wasit->created_at?->translatedFormat('d F Y H:i') }}</p>
            </div>

        </div>

        <div class="row mt-3">

            {{-- DAFTAR CABOR --}}
            <div class="col-12 mb-3">
                <strong>Cabang Olahraga yang Diikuti</strong>
                <div>
                    @forelse ($wasit->cabors as $cabor)
                        <span class="badge bg-primary me-1 mb-1">
                            <i class="fa fa-futbol me-1"></i> {{ $cabor->nama_cabor }}
                        </span>
                    @empty
                        <span class="text-muted">Belum memilih cabang olahraga.</span>
                    @endforelse
                </div>
            </div>

        </div>

    </div>
</div>
