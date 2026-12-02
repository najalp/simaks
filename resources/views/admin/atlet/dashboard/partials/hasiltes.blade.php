{{-- resources/views/admin/atlet/dashboard/partials/hasiltes.blade.php --}}
<div class="content-section">
    <div class="section-header">
        <h3 class="section-title">
            <i class="fas fa-clipboard-check"></i>
            Hasil Tes
        </h3>
    </div>

    @if(isset($periodes) && $periodes->count() > 0)
        <div class="periode-list">
            @foreach($periodes as $periode)
                <div class="periode-card">
                    <div class="periode-header">
                        <div>
                            <h4>{{ \Carbon\Carbon::parse($periode->tanggal_tes)->format('d F Y') }}</h4>
                            @if($periode->catatan)
                                <p class="text-muted">{{ $periode->catatan }}</p>
                            @endif
                        </div>
                        {{-- PERUBAHAN: route menggunakan admin.atlet.dashboard.hasiltes dengan parameter periode --}}
                        <a href="{{ route('admin.atlet.dashboard.hasiltes', ['periode' => $periode->id]) }}" 
                           class="btn btn-sm btn-outline-primary">
                            Detail
                        </a>
                    </div>
                    
                    @if($periode->hasil->count() > 0)
                        <div class="hasil-summary">
                            <div class="summary-item">
                                <i class="fas fa-tasks"></i>
                                <span>{{ $periode->hasil->count() }} Item Tes</span>
                            </div>
                            @if($periode->dokumen->count() > 0)
                                <div class="summary-item">
                                    <i class="fas fa-file-alt"></i>
                                    <span>{{ $periode->dokumen->count() }} Dokumen</span>
                                </div>
                            @endif
                        </div>
                        
                        <div class="hasil-preview">
                            @foreach($periode->hasil->take(3) as $hasil)
                                <div class="hasil-item">
                                    <span class="label">{{ $hasil->item->nama_item ?? 'Item' }}</span>
                                    <span class="value">{{ $hasil->nilai }} {{ $hasil->satuan }}</span>
                                </div>
                            @endforeach
                        </div>
                        
                        @if($periode->hasil->count() > 3)
                            <div class="more-info">
                                +{{ $periode->hasil->count() - 3 }} hasil lainnya
                            </div>
                        @endif
                    @else
                        <p class="text-muted">Belum ada data hasil tes</p>
                    @endif
                </div>
            @endforeach
        </div>
        
        {{-- Tampilkan pagination jika ada banyak data --}}
        @if($periodes->hasPages())
            <div class="mt-4">
                {{ $periodes->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <i class="fas fa-clipboard-check"></i>
            <h3>Belum Ada Hasil Tes</h3>
            <p>Data hasil tes belum tersedia untuk atlet ini.</p>
        </div>
    @endif
</div>

<style>
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.periode-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.periode-card {
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 1.25rem;
}

.periode-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e9ecef;
}

.periode-header h4 {
    margin: 0;
    font-size: 1.1rem;
    color: #212529;
}

.hasil-summary {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
    flex-wrap: wrap;
}

.summary-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: #e7f3ff;
    border-radius: 6px;
    color: #007bff;
    font-size: 0.875rem;
    font-weight: 500;
}

.summary-item i {
    font-size: 1rem;
}

.hasil-preview {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.hasil-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 6px;
}

.hasil-item .label {
    font-size: 0.875rem;
    color: #6c757d;
}

.hasil-item .value {
    font-size: 1rem;
    font-weight: 600;
    color: #28a745;
}

.more-info {
    margin-top: 0.75rem;
    padding-top: 0.75rem;
    border-top: 1px solid #e9ecef;
    color: #6c757d;
    font-size: 0.875rem;
    text-align: center;
}

.empty-state {
    text-align: center;
    padding: 3rem 1rem;
    color: #6c757d;
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
    color: #dee2e6;
}

.empty-state h3 {
    margin-bottom: 0.5rem;
    color: #495057;
}
</style>