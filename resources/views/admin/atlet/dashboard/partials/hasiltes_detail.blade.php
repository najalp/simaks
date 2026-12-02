{{-- resources/views/admin/atlet/dashboard/partials/hasiltes_detail.blade.php --}}
<div class="content-section">
    <div class="section-header mb-4">
        <div>
            <h3 class="section-title mb-1">
                <i class="fas fa-clipboard-check"></i>
                Detail Hasil Tes
            </h3>
            <p class="text-muted mb-0">{{ \Carbon\Carbon::parse($periode->tanggal_tes)->format('d F Y') }}</p>
            @if($periode->catatan)
                <p class="text-muted small">{{ $periode->catatan }}</p>
            @endif
        </div>
    </div>

    @if($kategori->count() > 0)
        @foreach($kategori as $kat)
            @if($kat->jenis->count() > 0)
                <div class="kategori-section mb-4">
                    <div class="kategori-header">
                        <h4 class="kategori-title">
                            <i class="fas fa-folder"></i>
                            {{ $kat->nama_kategori }}
                        </h4>
                    </div>

                    @foreach($kat->jenis as $jenis)
                        @if($jenis->items->count() > 0)
                            <div class="jenis-section">
                                <h5 class="jenis-title">{{ $jenis->nama_jenis }}</h5>
                                
                                <div class="items-grid">
                                    @foreach($jenis->items as $item)
                                        @php
                                            $hasil = $existing[$item->id] ?? null;
                                        @endphp
                                        <div class="item-card {{ $hasil ? 'has-value' : 'no-value' }}">
                                            <div class="item-label">{{ $item->nama_item }}</div>
                                            @if($hasil)
                                                <div class="item-value">
                                                    {{ $hasil->nilai }} {{ $hasil->satuan }}
                                                </div>
                                            @else
                                                <div class="item-empty">Belum ada data</div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        @endforeach
    @else
        <div class="empty-state">
            <i class="fas fa-clipboard-check"></i>
            <h3>Tidak Ada Kategori</h3>
            <p>Kategori tes belum tersedia.</p>
        </div>
    @endif

    @if($dokumen->count() > 0)
        <div class="dokumen-section">
            <div class="kategori-header">
                <h4 class="kategori-title">
                    <i class="fas fa-file-alt"></i>
                    Dokumen Pendukung
                </h4>
            </div>

            <div class="dokumen-list">
                @foreach($dokumen as $dok)
                    <div class="dokumen-card">
                        <div class="dokumen-info">
                            <i class="fas fa-file-pdf"></i>
                            <div>
                                <div class="dokumen-name">{{ $dok->nama_file }}</div>
                                <div class="dokumen-meta">
                                    {{ $dok->kategori->nama_kategori ?? 'Dokumen' }}
                                    @if($dok->keterangan)
                                        - {{ $dok->keterangan }}
                                    @endif
                                </div>
                            </div>
                        </div>
                        <a href="{{ Storage::url($dok->file_path) }}" 
                           target="_blank" 
                           class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-download"></i> Unduh
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<style>
.section-header {
    border-bottom: 1px solid #e0e0e0;
    padding-bottom: 1.25rem;
}

.section-title {
    font-size: 1.5rem;
    color: #2c3e50;
    font-weight: 600;
}

.section-title i {
    color: #6c757d;
    margin-right: 0.5rem;
}

.kategori-section {
    background: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 6px;
    overflow: hidden;
}

.kategori-header {
    background: #f8f9fa;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #e0e0e0;
}

.kategori-title {
    margin: 0;
    font-size: 1rem;
    color: #2c3e50;
    font-weight: 600;
}

.kategori-title i {
    margin-right: 0.5rem;
    color: #6c757d;
}

.jenis-section {
    padding: 1.5rem 1.25rem;
    border-bottom: 1px solid #f0f0f0;
}

.jenis-section:last-child {
    border-bottom: none;
}

.jenis-title {
    margin: 0 0 1.25rem 0;
    font-size: 0.95rem;
    color: #495057;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.items-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 1rem;
}

.item-card {
    padding: 1rem;
    border-radius: 4px;
    border: 1px solid #e0e0e0;
    background: #fff;
    transition: all 0.2s ease;
}

.item-card.has-value {
    border-left: 3px solid #2c3e50;
}

.item-card.no-value {
    opacity: 0.6;
}

.item-card:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.item-label {
    font-size: 0.875rem;
    color: #6c757d;
    margin-bottom: 0.5rem;
    font-weight: 500;
}

.item-value {
    font-size: 1.25rem;
    font-weight: 600;
    color: #2c3e50;
}

.item-empty {
    font-size: 0.875rem;
    color: #adb5bd;
    font-style: italic;
}

.dokumen-section {
    margin-top: 2rem;
    background: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 6px;
    overflow: hidden;
}

.dokumen-list {
    padding: 1.25rem;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.dokumen-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    background: #f8f9fa;
    border: 1px solid #e0e0e0;
    border-radius: 4px;
    transition: all 0.2s ease;
}

.dokumen-card:hover {
    border-color: #adb5bd;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

.dokumen-info {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex: 1;
}

.dokumen-info i {
    font-size: 1.5rem;
    color: #6c757d;
}

.dokumen-name {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.25rem;
}

.dokumen-meta {
    font-size: 0.875rem;
    color: #6c757d;
}

.empty-state {
    text-align: center;
    padding: 4rem 1rem;
    color: #6c757d;
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 1.5rem;
    color: #e0e0e0;
}

.empty-state h3 {
    margin-bottom: 0.5rem;
    color: #495057;
    font-size: 1.5rem;
    font-weight: 600;
}

.empty-state p {
    color: #6c757d;
    font-size: 1rem;
}

@media (max-width: 768px) {
    .items-grid {
        grid-template-columns: 1fr;
    }
    
    .dokumen-card {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .dokumen-info {
        flex-direction: column;
        text-align: center;
    }
}
</style>