{{-- resources/views/admin/atlet/dashboard/partials/fisikumum_detail.blade.php --}}
<div class="content-section">
    <div class="section-header">
        <h3 class="section-title">
            <i class="fas fa-running"></i>
            Detail Hasil Tes - {{ \Carbon\Carbon::parse($periode->tanggal_tes)->format('d F Y') }}
        </h3>
        <a href="{{ route('admin.atlet.dashboard.fisikumum') }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if($periode->catatan)
        <div class="alert alert-info">
            <strong>Catatan:</strong> {{ $periode->catatan }}
        </div>
    @endif

    @if($periode->nilai->count() > 0)
        @php
            $nilaiByKategori = $periode->nilai->groupBy('tes_fisik_umum_id');
        @endphp

        @foreach($nilaiByKategori as $kategoriId => $nilaiList)
            <div class="kategori-card">
                <h4>{{ $nilaiList->first()->kategori->nama_kategori ?? 'Kategori' }}</h4>
                
                <div class="nilai-list">
                    @foreach($nilaiList as $nilai)
                        <div class="nilai-row">
                            <span class="item-name">{{ $nilai->item->nama_item ?? '-' }}</span>
                            <span class="item-value">
                                {{ $nilai->nilai }} {{ $nilai->satuan }}
                            </span>
                            @if($nilai->catatan)
                                <span class="item-note">{{ $nilai->catatan }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    @else
        <div class="empty-state">
            <i class="fas fa-clipboard"></i>
            <h3>Belum Ada Hasil Tes</h3>
            <p>Belum ada data hasil tes untuk periode ini.</p>
        </div>
    @endif
</div>

<style>
.kategori-card {
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}

.kategori-card h4 {
    margin: 0 0 1rem 0;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid #007bff;
    color: #212529;
}

.nilai-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.nilai-row {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 1rem;
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 6px;
    align-items: center;
}

.item-name {
    font-weight: 500;
    color: #495057;
}

.item-value {
    font-size: 1.125rem;
    font-weight: 600;
    color: #007bff;
    text-align: right;
}

.item-note {
    grid-column: 1 / -1;
    font-size: 0.875rem;
    color: #6c757d;
    font-style: italic;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}
</style>