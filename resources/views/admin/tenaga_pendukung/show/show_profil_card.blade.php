{{-- resources/views/admin/tenaga_pendukung/show/show_profil_card.blade.php --}}
<div class="card shadow-sm border-0 mb-0">
    <div class="card-body position-relative">

        <div class="d-flex justify-content-end gap-2 position-absolute" style="top:15px;right:15px;">
            <a href="{{ route('admin.tenaga-pendukung.index') }}" class="btn btn-primary btn-sm">
                <i class="fa fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="row align-items-start">
            <div class="col-md-2 col-3 text-center me-3">
                <img src="{{ $tenaga->foto_url }}"
                    class="rounded border"
                    style="width:120px;height:120px;object-fit:cover;">
            </div>

            <div class="col-md-9 col-8">
                <h3 class="fw-bold text-uppercase mb-1">{{ $tenaga->nama_lengkap }}</h3>

                <p class="text-muted mb-2">
                    <strong>Gender:</strong> {{ ucfirst($tenaga->gender) }}
                    <span class="mx-2">•</span>
                    <strong>Lahir:</strong> {{ $tenaga->tempat_lahir }},
                    {{ $tenaga->tanggal_lahir?->translatedFormat('d F Y') }}
                    <span class="mx-2">•</span>
                    <strong>Usia:</strong> {{ $tenaga->usia }}
                </p>

                <p class="mb-1"><strong>Peran:</strong> {{ ucfirst($tenaga->peran) }}</p>
                <p class="mb-0"><strong>Pendidikan:</strong> {{ $tenaga->pendidikan_terakhir ?? '-' }}</p>
            </div>
        </div>

    </div>
</div>
