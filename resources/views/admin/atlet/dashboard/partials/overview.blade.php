{{-- resources/views/admin/atlet/dashboard/partials/overview.blade.php --}}
<style>
    .overview-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-box {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        padding: 20px;
        color: white;
        display: flex;
        align-items: center;
        gap: 15px;
        transition: transform 0.3s ease;
    }

    .stat-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .stat-box.blue {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }

    .stat-box.green {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .stat-box.orange {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .stat-box.purple {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .stat-info h3 {
        font-size: 28px;
        font-weight: 700;
        margin: 0;
    }

    .stat-info p {
        font-size: 14px;
        opacity: 0.9;
        margin: 0;
    }

    .content-section {
        background: white;
        border-radius: 12px;
        padding: 25px;
        border: 1px solid var(--border-color);
        margin-bottom: 20px;
    }

    .section-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--light-bg);
    }

    .section-title i {
        color: var(--accent-color);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .btn-link {
        color: var(--accent-color);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.3s ease;
    }

    .btn-link:hover {
        color: var(--primary-color);
        gap: 8px;
    }

    .overview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .info-item {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .info-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-value {
        font-size: 0.95rem;
        color: var(--text-primary);
        font-weight: 500;
    }

    .btn-edit-profile {
        background: var(--accent-color);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-edit-profile:hover {
        background: var(--primary-color);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .empty-state-small {
        text-align: center;
        padding: 2rem 1rem;
        color: #6c757d;
    }

    .empty-state-small i {
        font-size: 2rem;
        margin-bottom: 0.5rem;
        color: #dee2e6;
    }
</style>
<div class="overview-stats">
    <div class="stat-box blue">
        <div class="stat-icon">
            <i class="fas fa-running"></i>
        </div>
        <div class="stat-info">
            <h3>{{ isset($periodes) ? $periodes->count() : 0 }}</h3>
            <p>Tes Fisik Umum</p>
        </div>
    </div>

    <div class="stat-box green">
        <div class="stat-icon">
            <i class="fas fa-clipboard-check"></i>
        </div>
        <div class="stat-info">
            <h3>{{ isset($periodesHasil) ? $periodesHasil->count() : 0 }}</h3>
            <p>Hasil Tes</p>
        </div>
    </div>

    <div class="stat-box orange">
        <div class="stat-icon">
            <i class="fas fa-trophy"></i>
        </div>
        <div class="stat-info">
            <h3>{{ isset($statPrestasi) ? $statPrestasi->sum('total') : 0 }}</h3>
            <p>Total Prestasi</p>
        </div>
    </div>

    <div class="stat-box purple">
        <div class="stat-icon">
            <i class="fas fa-basketball-ball"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $atlet->cabor ? 1 : 0 }}</h3>
            <p>Cabang Olahraga</p>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <div class="content-section">
            <h3 class="section-title">
                <i class="fas fa-user"></i>
                Informasi Pribadi
            </h3>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Nama Lengkap</span>
                    <span class="info-value">{{ $atlet->nama_lengkap }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">NIK</span>
                    <span class="info-value">{{ $atlet->nik ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tempat, Tanggal Lahir</span>
                    <span class="info-value">
                        {{ $atlet->tempat_lahir ?? '-' }}, 
                        {{ $atlet->tanggal_lahir ? \Carbon\Carbon::parse($atlet->tanggal_lahir)->format('d M Y') : '-' }}
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Jenis Kelamin</span>
                    <span class="info-value">{{ ucfirst($atlet->gender) }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Agama</span>
                    <span class="info-value">{{ $atlet->agama ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">No. HP</span>
                    <span class="info-value">{{ $atlet->no_hp ?? '-' }}</span>
                </div>
            </div>
            <div class="mt-4">
                <button class="btn-edit-profile" onclick="openEditModal()">
                    <i class="fas fa-edit"></i>
                    Edit Biodata
                </button>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-3">
        <div class="content-section">
            <h3 class="section-title">
                <i class="fas fa-running"></i>
                Informasi Olahraga
            </h3>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Cabang Olahraga</span>
                    <span class="info-value">{{ $atlet->cabor->nama_cabor ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Nomor</span>
                    <span class="info-value">{{ $atlet->nomor->no_cabor ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Spesialis</span>
                    <span class="info-value">{{ $atlet->spesialis->spesialis ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Kategori</span>
                    <span class="info-value">{{ $atlet->kategori->nama_kategori ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tinggi Badan</span>
                    <span class="info-value">{{ $atlet->tinggi_badan ? $atlet->tinggi_badan . ' cm' : '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Berat Badan</span>
                    <span class="info-value">{{ $atlet->berat_badan ? $atlet->berat_badan . ' kg' : '-' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="overview-grid">
    <div class="content-section">
        <div class="section-header">
            <h3 class="section-title" style="margin-bottom: 0; border: none; padding-bottom: 0;">
                <i class="fas fa-chart-line"></i>
                Perkembangan Performa
            </h3>
            <a href="{{ route('admin.atlet.dashboard', ['section' => 'grafik']) }}" class="btn-link">
                Lihat Detail <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
        @if(isset($chartData) && count($chartData['labels']) > 0)
            <div style="padding-top: 15px;">
                <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                    @if($periodeLatest)
                        <span style="display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; background: #e7f3ff; color: #007bff; border-radius: 6px; font-size: 0.85rem;">
                            <i class="fas fa-calendar"></i> 
                            {{ \Carbon\Carbon::parse($periodeLatest->tanggal_tes)->format('d M Y') }}
                        </span>
                    @endif
                </div>
                <p style="color: #6c757d; font-size: 0.9rem; margin-bottom: 0;">
                    Menampilkan {{ count($chartData['labels']) }} parameter tes terbaru
                </p>
            </div>
        @else
            <div class="empty-state-small">
                <i class="fas fa-chart-line"></i>
                <p>Belum ada data grafik</p>
            </div>
        @endif
    </div>
    <div class="content-section">
        <div class="section-header">
            <h3 class="section-title" style="margin-bottom: 0; border: none; padding-bottom: 0;">
                <i class="fas fa-trophy"></i>
                Prestasi Terbaru
            </h3>
            <a href="{{ route('admin.atlet.dashboard', ['section' => 'prestasi']) }}" class="btn-link">
                Lihat Semua <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
        @if(isset($statPrestasi) && $statPrestasi->count() > 0)
            <div style="padding-top: 15px;">
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    @foreach($statPrestasi as $stat)
                        <div style="flex: 1; min-width: 80px; text-align: center; padding: 12px; border-radius: 8px; 
                            @if(strtolower($stat->prestasi) === 'emas') background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
                            @elseif(strtolower($stat->prestasi) === 'perak') background: linear-gradient(135deg, #C0C0C0 0%, #A9A9A9 100%);
                            @elseif(strtolower($stat->prestasi) === 'perunggu') background: linear-gradient(135deg, #CD7F32 0%, #B87333 100%);
                            @else background: #6c757d; @endif
                            color: white;">
                            <div style="font-size: 24px; font-weight: 700;">{{ $stat->total }}</div>
                            <div style="font-size: 12px; opacity: 0.9;">{{ ucfirst($stat->prestasi) }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="empty-state-small">
                <i class="fas fa-trophy"></i>
                <p>Belum ada prestasi</p>
            </div>
        @endif
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="content-section">
            <div class="section-header">
                <h3 class="section-title" style="margin-bottom: 0; border: none; padding-bottom: 0;">
                    <i class="fas fa-running"></i>
                    Tes Fisik Umum Terbaru
                </h3>
                <a href="{{ route('admin.atlet.dashboard', ['section' => 'fisikumum']) }}" class="btn-link">
                    Lihat Semua <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            @if(isset($periodes) && $periodes->count() > 0)
                <div style="padding-top: 15px;">
                    @foreach($periodes->take(2) as $periode)
                        <div style="padding: 12px; background: #f8f9fa; border-radius: 8px; margin-bottom: 10px;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <div style="font-weight: 600; color: #212529;">
                                        {{ \Carbon\Carbon::parse($periode->tanggal_tes)->format('d F Y') }}
                                    </div>
                                    <div style="font-size: 0.85rem; color: #6c757d; margin-top: 4px;">
                                        {{ $periode->nilai->count() }} item tes
                                    </div>
                                </div>
                                <a href="{{ route('admin.atlet.dashboard', ['section' => 'fisikumum']) }}"
                                   style="padding: 6px 12px; background: white; border: 1px solid #dee2e6; border-radius: 6px; color: #007bff; text-decoration: none; font-size: 0.85rem;">
                                    Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state-small">
                    <i class="fas fa-running"></i>
                    <p>Belum ada data tes fisik</p>
                </div>
            @endif
        </div>
    </div>

    <div class="col-md-6">
        <div class="content-section">
            <div class="section-header">
                <h3 class="section-title" style="margin-bottom: 0; border: none; padding-bottom: 0;">
                    <i class="fas fa-clipboard-check"></i>
                    Hasil Tes Terbaru
                </h3>
                <a href="{{ route('admin.atlet.dashboard', ['section' => 'hasiltes']) }}" class="btn-link">
                    Lihat Semua <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            @if(isset($periodesHasil) && $periodesHasil->count() > 0)
                <div style="padding-top: 15px;">
                    @foreach($periodesHasil->take(2) as $periode)
                        <div style="padding: 12px; background: #f8f9fa; border-radius: 8px; margin-bottom: 10px;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <div style="font-weight: 600; color: #212529;">
                                        {{ \Carbon\Carbon::parse($periode->tanggal_tes)->format('d F Y') }}
                                    </div>
                                    <div style="font-size: 0.85rem; color: #6c757d; margin-top: 4px;">
                                        {{ $periode->hasil->count() }} hasil tes
                                    </div>
                                </div>
                                <a href="{{ route('admin.atlet.dashboard', ['section' => 'hasiltes_detail', 'periode' => $periode->id]) }}"
                                   style="padding: 6px 12px; background: white; border: 1px solid #dee2e6; border-radius: 6px; color: #007bff; text-decoration: none; font-size: 0.85rem;">
                                    Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state-small">
                    <i class="fas fa-clipboard-check"></i>
                    <p>Belum ada hasil tes</p>
                </div>
            @endif
        </div>
    </div>
</div>