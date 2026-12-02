{{-- resources/views/admin/kompetitor/fisik_umum/index_tab.blade.php --}}

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5>Periode Tes Fisik Umum: {{ $kompetitor->nama_lengkap }}</h5>

    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createPeriodeFisikUmumModal">
        Tambah Periode Tes
    </button>
</div>

<div class="card">
    <div class="card-body">

        @forelse($periodes as $p)
            <div class="d-flex justify-content-between align-items-center border-bottom py-2">

                <div>
                    <strong>{{ \Carbon\Carbon::parse($p->tanggal_tes)->format('d M Y') }}</strong>
                    <div class="text-muted small">
                        {{ \Illuminate\Support\Str::limit($p->catatan, 80) }}
                    </div>
                </div>

                <a href="{{ route('admin.kompetitor.show', [
                        'kompetitor' => $kompetitor->id,
                        'tab'        => 'fisikumum',
                        'periode'    => $p->id
                    ]) }}"
                   class="btn btn-sm btn-info">
                    Lihat / Input
                </a>

            </div>
        @empty

            <div class="text-center text-muted py-4">
                Belum ada periode Tes Fisik Umum.
            </div>

        @endforelse

        <div class="mt-3 d-flex justify-content-end">
            {{ $periodes->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>

@include('admin.kompetitor.fisik_umum.modal_create_periode')
