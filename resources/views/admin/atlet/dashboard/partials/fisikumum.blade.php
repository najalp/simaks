{{-- resources/views/admin/atlet/dashboard/partials/fisikumum.blade.php --}}
<div class="content-section">
    <div class="section-header">
        <h3 class="section-title">
            <i class="fas fa-running"></i>
            Tes Fisik Umum
        </h3>

    </div>

    @if(isset($periodes) && $periodes->count() > 0)
        <div class="periode-list">
            @foreach($periodes->take(3) as $periode)
                <div class="periode-card">
<div class="periode-header">
    <div>
        <h4>{{ \Carbon\Carbon::parse($periode->tanggal_tes)->format('d F Y') }}</h4>
        @if($periode->catatan)
            <p class="text-muted">{{ $periode->catatan }}</p>
        @endif
    </div>
    <a href="{{ route('admin.atlet.dashboard.fisikumum.detail', ['periode' => $periode->id]) }}" 
       class="btn btn-sm btn-outline-primary">
        Detail Hasil
    </a>
</div>
                    
                    @if($periode->nilai->count() > 0)
                        <div class="nilai-grid">
                            @foreach($periode->nilai->take(4) as $nilai)
                                <div class="nilai-item">
                                    <span class="label">{{ $nilai->item->nama_item ?? '-' }}</span>
                                    <span class="value">{{ $nilai->nilai }} {{ $nilai->satuan }}</span>
                                </div>
                            @endforeach
                        </div>
                        
                        @if($periode->nilai->count() > 4)
                            <div class="more-info">
                                +{{ $periode->nilai->count() - 4 }} item lainnya
                            </div>
                        @endif
                    @else
                        <p class="text-muted">Belum ada data nilai</p>
                    @endif
                </div>
            @endforeach
        </div>
        
        @if($periodes->count() > 3)
            <div class="text-center mt-3">
                <a href="{{ route('admin.atlet.show', ['atlet' => $atlet->id, 'tab' => 'fisikumum']) }}" class="btn btn-link">
                    Lihat Semua Periode ({{ $periodes->total() }})
                </a>
            </div>
        @endif
    @else
        <div class="empty-state">
            <i class="fas fa-running"></i>
            <h3>Belum Ada Data Tes Fisik Umum</h3>
            <p>Data tes fisik umum belum tersedia untuk atlet ini.</p>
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

.nilai-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 0.75rem;
    margin-top: 1rem;
}

.nilai-item {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 6px;
}

.nilai-item .label {
    font-size: 0.875rem;
    color: #6c757d;
}

.nilai-item .value {
    font-size: 1.125rem;
    font-weight: 600;
    color: #007bff;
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