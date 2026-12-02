{{-- resources/views/admin/pelatih/show/show_header.blade.php --}}

<div class="mb-3">
    <a href="{{ route('admin.pelatih.index') }}" class="btn btn-secondary btn-sm">
        <i class="fa fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">

        <div class="row align-items-center">
            <div class="col-md-3 text-center">
                <img src="{{ $pelatih->foto_url }}"
                    class="rounded border"
                    style="width:160px;height:160px;object-fit:cover;">
            </div>

            <div class="col-md-9">
                <h3 class="fw-bold text-uppercase mb-1">{{ $pelatih->nama_lengkap }}</h3>
                <p class="text-muted mb-2">
                    <strong>Gender:</strong> {{ ucfirst($pelatih->gender) }}
                    <span class="mx-2">|</span>
                    <strong>Lahir:</strong> {{ $pelatih->tempat_lahir }}, {{ $pelatih->tanggal_lahir->translatedFormat('d F Y') }}
                </p>
                <p class="mb-1"><strong>Cabor:</strong> {{ $pelatih->cabor_label }}</p>
                <p class="mb-0"><strong>Role:</strong> {{ $pelatih->user?->getRoleNames()->first() ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>