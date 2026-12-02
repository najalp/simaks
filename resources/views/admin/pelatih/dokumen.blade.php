@extends('layouts.user')

@section('title', 'Dokumen & Sertifikasi')
@section('page-title', 'Dokumen & Sertifikasi')

@section('sidebar-menu')
    <div class="nav-section-title">Menu Utama</div>
    <div class="nav-item">
        <a href="{{ route('admin.pelatih.dashboard') }}" class="nav-link {{ request()->routeIs('admin.pelatih.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
    </div>
    
    <div class="nav-item">
        <a href="{{ route('admin.pelatih.profile') }}" class="nav-link {{ request()->routeIs('admin.pelatih.profile') ? 'active' : '' }}">
            <i class="fas fa-user"></i>
            <span>Profile Lengkap</span>
        </a>
    </div>

    <div class="nav-section-title">Data & Informasi</div>
    
    <div class="nav-item">
        <a href="{{ route('admin.pelatih.dokumen') }}" class="nav-link {{ request()->routeIs('admin.pelatih.dokumen') ? 'active' : '' }}">
            <i class="fas fa-certificate"></i>
            <span>Dokumen & Sertifikasi</span>
        </a>
    </div>
    
    <div class="nav-item">
        <a href="{{ route('admin.pelatih.atlet') }}" class="nav-link {{ request()->routeIs('admin.pelatih.atlet') ? 'active' : '' }}">
            <i class="fas fa-users"></i>
            <span>Atlet Binaan</span>
        </a>
    </div>

    <div class="nav-section-title">Pengaturan</div>
    
    <div class="nav-item">
        <a href="{{ route('admin.pelatih.akun') }}" class="nav-link {{ request()->routeIs('admin.pelatih.akun') ? 'active' : '' }}">
            <i class="fas fa-cog"></i>
            <span>Detail Akun</span>
        </a>
    </div>
@endsection

@section('content')
    <div class="profile-header-clean">
        <div class="profile-cover-clean"></div>
        <div class="profile-info-clean">
            <div class="profile-avatar-clean">
                <img src="{{ $pelatih->foto_url }}" alt="{{ $pelatih->nama_lengkap }}">
            </div>
            <div class="profile-details-clean">
                <h3 class="profile-name-clean">{{ $pelatih->nama_lengkap }}</h3>
                <div class="profile-meta-clean">
                    <span class="meta-item">
                        <i class="fas fa-id-card"></i> {{ $pelatih->kode_pelatih }}
                    </span>
                    <span class="meta-divider">•</span>
                    <span class="meta-item">
                        <i class="fas fa-running"></i> {{ $pelatih->cabor_label }}
                    </span>
                </div>
            </div>
            <div class="profile-actions-clean">
                <a href="{{ route('admin.pelatih.profile') }}" class="btn-edit-profile">
                    <i class="fas fa-edit"></i> Edit Profile
                </a>
            </div>
        </div>
    </div>
    <div class="dashboard-content-clean">
        <div class="welcome-section-clean">
            <h2 class="welcome-title">Dokumen & Sertifikasi</h2>
            <p class="welcome-text">Kelola dan lihat dokumen serta sertifikasi Anda</p>
        </div>
        <div class="stats-grid-clean" style="margin-bottom: 32px;">
            <div class="stat-card-clean">
                <div class="stat-icon-clean">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-info-clean">
                    <div class="stat-value-clean">{{ $dokumen->count() }}</div>
                    <div class="stat-label-clean">Total Dokumen</div>
                </div>
            </div>

            <div class="stat-card-clean">
                <div class="stat-icon-clean">
                    <i class="fas fa-certificate"></i>
                </div>
                <div class="stat-info-clean">
                    <div class="stat-value-clean">{{ $dokumen->where('tipe_dokumen', 'sertifikat')->count() }}</div>
                    <div class="stat-label-clean">Sertifikat</div>
                </div>
            </div>

            <div class="stat-card-clean">
                <div class="stat-icon-clean">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info-clean">
                    <div class="stat-value-clean">
                        {{ $dokumen->filter(fn($d) => $d->tanggal_berakhir && $d->tanggal_berakhir->isFuture())->count() }}
                    </div>
                    <div class="stat-label-clean">Dokumen Aktif</div>
                </div>
            </div>

            <div class="stat-card-clean">
                <div class="stat-icon-clean">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="stat-info-clean">
                    <div class="stat-value-clean">
                        {{ $dokumen->filter(fn($d) => $d->tanggal_berakhir && $d->tanggal_berakhir->isPast())->count() }}
                    </div>
                    <div class="stat-label-clean">Kadaluarsa</div>
                </div>
            </div>
        </div>
        <div class="section-header-clean">
            <h3 class="section-title-clean">Daftar Dokumen</h3>
        </div>

        <div class="dokumen-list-clean">
            @forelse($dokumen as $index => $dok)
            <div class="dokumen-card-clean">
                <div class="dokumen-main-clean">
                    <div class="dokumen-icon-wrapper-clean">
                        <i class="fas fa-{{ $dok->tipe_dokumen === 'sertifikat' ? 'certificate' : 'file-alt' }}"></i>
                    </div>
                    <div class="dokumen-content-clean">
                        <h4 class="dokumen-title-clean">{{ $dok->nama_dokumen }}</h4>
                        <div class="dokumen-meta-clean">
                            <span class="badge-clean badge-{{ $dok->tipe_dokumen }}">
                                {{ ucfirst($dok->tipe_dokumen) }}
                            </span>
                            @if($dok->level)
                            <span class="meta-separator">•</span>
                            <span class="meta-text">Level: {{ $dok->level }}</span>
                            @endif
                            @if($dok->penyelenggara)
                            <span class="meta-separator">•</span>
                            <span class="meta-text">{{ $dok->penyelenggara }}</span>
                            @endif
                        </div>
                        <div class="dokumen-details-clean">
                            @if($dok->nomor_dokumen)
                            <div class="detail-item-clean">
                                <i class="fas fa-hashtag"></i>
                                <span>{{ $dok->nomor_dokumen }}</span>
                            </div>
                            @endif
                            @if($dok->tanggal_terbit)
                            <div class="detail-item-clean">
                                <i class="fas fa-calendar"></i>
                                <span>{{ $dok->tanggal_terbit->format('d M Y') }}</span>
                            </div>
                            @endif
                            @if($dok->tanggal_berakhir)
                            <div class="detail-item-clean">
                                <i class="fas fa-calendar-check"></i>
                                <span>Berlaku s/d {{ $dok->tanggal_berakhir->format('d M Y') }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="dokumen-actions-clean">
                    @if($dok->tanggal_berakhir)
                        @if($dok->tanggal_berakhir->isFuture())
                            <span class="status-badge-clean status-active">
                                <i class="fas fa-check-circle"></i> Aktif
                            </span>
                        @else
                            <span class="status-badge-clean status-expired">
                                <i class="fas fa-times-circle"></i> Kadaluarsa
                            </span>
                        @endif
                    @else
                        <span class="status-badge-clean status-neutral">
                            <i class="fas fa-minus-circle"></i> -
                        </span>
                    @endif
                    @if($dok->file_path)
                        <a href="{{ asset('storage/' . $dok->file_path) }}" 
                           target="_blank" 
                           class="btn-download-clean"
                           title="Download Dokumen">
                            <i class="fas fa-download"></i>
                        </a>
                    @endif
                </div>
            </div>
            @empty
            <div class="empty-state-clean">
                <div class="empty-icon-clean">
                    <i class="fas fa-inbox"></i>
                </div>
                <h4 class="empty-title-clean">Belum Ada Dokumen</h4>
                <p class="empty-text-clean">Anda belum memiliki dokumen atau sertifikasi yang terdaftar</p>
            </div>
            @endforelse
        </div>
    </div>

    <style>
    :root {
        --primary-color: #2563eb;
        --primary-light: #3b82f6;
        --primary-dark: #1e40af;
        --success-color: #10b981;
        --danger-color: #ef4444;
        --warning-color: #f59e0b;
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
        --text-muted: #9ca3af;
        --border-color: #e5e7eb;
        --bg-light: #f9fafb;
        --bg-white: #ffffff;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
    .profile-header-clean {
        background: var(--bg-white);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        margin-bottom: 24px;
        border: 1px solid var(--border-color);
    }

    .profile-cover-clean {
        height: 120px;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    }

    .profile-info-clean {
        padding: 0 32px 24px;
        display: flex;
        align-items: flex-end;
        gap: 24px;
        margin-top: -50px;
    }

    .profile-avatar-clean {
        width: 100px;
        height: 100px;
        border-radius: 12px;
        border: 4px solid var(--bg-white);
        overflow: hidden;
        box-shadow: var(--shadow-md);
        flex-shrink: 0;
    }

    .profile-avatar-clean img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-details-clean {
        flex: 1;
        padding-top: 50px;
    }

    .profile-name-clean {
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 8px 0;
        color: var(--text-primary);
    }

    .profile-meta-clean {
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--text-secondary);
        font-size: 14px;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .meta-item i {
        color: var(--text-muted);
    }

    .meta-divider {
        color: var(--border-color);
    }

    .profile-actions-clean {
        padding-top: 50px;
    }

    .btn-edit-profile {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: var(--bg-white);
        color: var(--primary-color);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-edit-profile:hover {
        background: var(--bg-light);
        border-color: var(--primary-color);
        color: var(--primary-dark);
    }
    .dashboard-content-clean {
        background: var(--bg-white);
        border-radius: 12px;
        padding: 32px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
    }

    .welcome-section-clean {
        margin-bottom: 32px;
        padding-bottom: 24px;
        border-bottom: 1px solid var(--border-color);
    }

    .welcome-title {
        font-size: 28px;
        font-weight: 700;
        margin: 0 0 8px 0;
        color: var(--text-primary);
    }

    .welcome-text {
        font-size: 15px;
        color: var(--text-secondary);
        margin: 0;
    }
    .stats-grid-clean {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .stat-card-clean {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 24px;
        background: var(--bg-light);
        border-radius: 12px;
        border: 1px solid var(--border-color);
        transition: all 0.2s;
    }

    .stat-card-clean:hover {
        background: var(--bg-white);
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .stat-icon-clean {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--bg-white);
        border-radius: 10px;
        color: var(--primary-color);
        font-size: 24px;
        flex-shrink: 0;
    }

    .stat-info-clean {
        flex: 1;
        min-width: 0;
    }

    .stat-value-clean {
        font-size: 32px;
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1;
        margin-bottom: 4px;
    }

    .stat-label-clean {
        font-size: 13px;
        color: var(--text-secondary);
        font-weight: 500;
    }
    .section-header-clean {
        margin-bottom: 20px;
    }

    .section-title-clean {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }
    .dokumen-list-clean {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .dokumen-card-clean {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px;
        background: var(--bg-white);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        transition: all 0.2s;
    }

    .dokumen-card-clean:hover {
        background: var(--bg-light);
        box-shadow: var(--shadow-md);
        border-color: var(--primary-light);
    }

    .dokumen-main-clean {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        flex: 1;
    }

    .dokumen-icon-wrapper-clean {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--bg-light);
        border-radius: 10px;
        color: var(--primary-color);
        font-size: 24px;
        flex-shrink: 0;
    }

    .dokumen-content-clean {
        flex: 1;
        min-width: 0;
    }

    .dokumen-title-clean {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 8px 0;
    }

    .dokumen-meta-clean {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        flex-wrap: wrap;
    }

    .badge-clean {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-sertifikat {
        background: #dbeafe;
        color: var(--primary-dark);
    }

    .badge-dokumen {
        background: #e0e7ff;
        color: #4f46e5;
    }

    .meta-separator {
        color: var(--border-color);
        font-size: 12px;
    }

    .meta-text {
        font-size: 13px;
        color: var(--text-secondary);
    }

    .dokumen-details-clean {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .detail-item-clean {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: var(--text-secondary);
    }

    .detail-item-clean i {
        color: var(--text-muted);
        font-size: 12px;
    }

    .dokumen-actions-clean {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-shrink: 0;
    }

    .status-badge-clean {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-active {
        background: #d1fae5;
        color: #065f46;
    }

    .status-expired {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-neutral {
        background: var(--bg-light);
        color: var(--text-muted);
    }

    .btn-download-clean {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background: var(--primary-color);
        color: var(--bg-white);
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-download-clean:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }
    .empty-state-clean {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-icon-clean {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--bg-light);
        border-radius: 50%;
        color: var(--text-muted);
        font-size: 36px;
    }

    .empty-title-clean {
        font-size: 20px;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 8px 0;
    }

    .empty-text-clean {
        font-size: 14px;
        color: var(--text-secondary);
        margin: 0;
    }
    @media (max-width: 768px) {
        .profile-info-clean {
            flex-direction: column;
            align-items: flex-start;
            padding: 0 20px 20px;
        }

        .profile-details-clean,
        .profile-actions-clean {
            padding-top: 0;
        }

        .profile-actions-clean {
            width: 100%;
        }

        .btn-edit-profile {
            width: 100%;
            justify-content: center;
        }

        .dashboard-content-clean {
            padding: 20px;
        }

        .stats-grid-clean {
            grid-template-columns: 1fr;
        }

        .dokumen-card-clean {
            flex-direction: column;
            align-items: flex-start;
        }

        .dokumen-main-clean {
            width: 100%;
        }

        .dokumen-actions-clean {
            width: 100%;
            justify-content: space-between;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--border-color);
        }
    }
    </style>
@endsection