@extends('layouts.user')

@section('title', 'Atlet Binaan')
@section('page-title', 'Atlet Binaan')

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
    {{-- Profile Header (SAMA SEPERTI DASHBOARD) --}}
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

    {{-- Content Area --}}
    <div class="dashboard-content-clean">
        <div class="welcome-section-clean">
            <h2 class="welcome-title">Atlet Binaan</h2>
            <p class="welcome-text">Daftar atlet yang Anda latih di cabang olahraga {{ $pelatih->cabor_label }}</p>
        </div>

        {{-- Stats Section --}}
        <div class="stats-grid-clean" style="margin-bottom: 32px;">
            <div class="stat-card-clean">
                <div class="stat-icon-clean">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info-clean">
                    <div class="stat-value-clean">{{ $atlet->total() }}</div>
                    <div class="stat-label-clean">Total Atlet Binaan</div>
                </div>
            </div>

            <div class="stat-card-clean">
                <div class="stat-icon-clean">
                    <i class="fas fa-mars"></i>
                </div>
                <div class="stat-info-clean">
                    <div class="stat-value-clean">{{ $atlet->where('gender', 'Laki-laki')->count() }}</div>
                    <div class="stat-label-clean">Atlet Laki-laki</div>
                </div>
            </div>

            <div class="stat-card-clean">
                <div class="stat-icon-clean">
                    <i class="fas fa-venus"></i>
                </div>
                <div class="stat-info-clean">
                    <div class="stat-value-clean">{{ $atlet->where('gender', 'Perempuan')->count() }}</div>
                    <div class="stat-label-clean">Atlet Perempuan</div>
                </div>
            </div>

            <div class="stat-card-clean">
                <div class="stat-icon-clean">
                    <i class="fas fa-running"></i>
                </div>
                <div class="stat-info-clean">
                    <div class="stat-value-text-clean">{{ $pelatih->cabor_label }}</div>
                    <div class="stat-label-clean">Cabang Olahraga</div>
                </div>
            </div>
        </div>

        {{-- Atlet List --}}
        <div class="section-header-clean">
            <h3 class="section-title-clean">Daftar Atlet</h3>
        </div>

        <div class="atlet-grid-clean">
            @forelse($atlet as $index => $item)
            <div class="atlet-card-clean">
                <div class="atlet-header-clean">
                    <div class="atlet-avatar-clean">
                        @php
                            $fotoPath = $item->foto 
                                ? asset('storage/' . $item->foto) 
                                : asset('admin/assets/img/default-avatar.png');
                        @endphp
                        <img src="{{ $fotoPath }}" 
                             alt="{{ $item->nama_lengkap }}"
                             onerror="this.src='{{ asset('admin/assets/img/default-avatar.png') }}'; console.error('Failed to load: {{ $fotoPath }}');">
                        {{-- Debug: {{ $item->foto }} --}}
                    </div>
                    <div class="atlet-badge-clean">
                        <span class="badge-number-clean">{{ $atlet->firstItem() + $index }}</span>
                    </div>
                </div>
                <div class="atlet-body-clean">
                    <h4 class="atlet-name-clean">{{ $item->nama_lengkap }}</h4>
                    <div class="atlet-code-clean">
                        <i class="fas fa-id-card"></i>
                        <span>{{ $item->kode_atlet }}</span>
                    </div>
                    <div class="atlet-info-clean">
                        <div class="info-item-clean">
                            <i class="fas fa-{{ $item->gender === 'Laki-laki' ? 'mars' : 'venus' }}"></i>
                            <span>{{ $item->gender }}</span>
                        </div>
                        <div class="info-divider-clean">•</div>
                        <div class="info-item-clean">
                            <i class="fas fa-calendar"></i>
                            <span>{{ $item->usia ?? '-' }} Tahun</span>
                        </div>
                    </div>
                    <div class="atlet-cabor-clean">
                        <i class="fas fa-running"></i>
                        <span>{{ $item->cabor->nama_cabor ?? '-' }}</span>
                    </div>
                </div>
            </div>
            @empty
            <div class="empty-state-full-clean">
                <div class="empty-icon-clean">
                    <i class="fas fa-users"></i>
                </div>
                <h4 class="empty-title-clean">Belum Ada Atlet Binaan</h4>
                <p class="empty-text-clean">Anda belum memiliki atlet binaan di cabang olahraga {{ $pelatih->cabor_label }}</p>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($atlet->hasPages())
        <div class="pagination-wrapper-clean">
            {{ $atlet->links() }}
        </div>
        @endif
    </div>

    <style>
    /* ===== VARIABLES (SAMA SEPERTI DASHBOARD) ===== */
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

    /* ===== PROFILE HEADER (SAMA SEPERTI DASHBOARD) ===== */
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

    /* ===== CONTENT AREA (SAMA SEPERTI DASHBOARD) ===== */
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

    /* ===== STATS GRID (SAMA SEPERTI DASHBOARD) ===== */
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

    .stat-value-text-clean {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 4px;
    }

    .stat-label-clean {
        font-size: 13px;
        color: var(--text-secondary);
        font-weight: 500;
    }

    /* ===== SECTION HEADER ===== */
    .section-header-clean {
        margin-bottom: 20px;
    }

    .section-title-clean {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    /* ===== ATLET GRID (CUSTOM UNTUK HALAMAN INI) ===== */
    .atlet-grid-clean {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }

    .atlet-card-clean {
        background: var(--bg-white);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s;
        display: flex;
        flex-direction: column;
    }

    .atlet-card-clean:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-4px);
        border-color: var(--primary-light);
    }

    .atlet-header-clean {
        position: relative;
        height: 200px;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .atlet-avatar-clean {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid var(--bg-white);
        overflow: hidden;
        box-shadow: var(--shadow-md);
    }

    .atlet-avatar-clean img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .atlet-badge-clean {
        position: absolute;
        top: 16px;
        right: 16px;
    }

    .badge-number-clean {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: var(--bg-white);
        color: var(--primary-color);
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        box-shadow: var(--shadow-sm);
    }

    .atlet-body-clean {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .atlet-name-clean {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        text-align: center;
    }

    .atlet-code-clean {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 12px;
        background: var(--bg-light);
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--primary-color);
    }

    .atlet-code-clean i {
        font-size: 12px;
    }

    .atlet-info-clean {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 8px 0;
        border-top: 1px solid var(--border-color);
        border-bottom: 1px solid var(--border-color);
    }

    .info-item-clean {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: var(--text-secondary);
    }

    .info-item-clean i {
        color: var(--text-muted);
        font-size: 12px;
    }

    .info-divider-clean {
        color: var(--border-color);
        font-size: 12px;
    }

    .atlet-cabor-clean {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 13px;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .atlet-cabor-clean i {
        color: var(--primary-color);
    }

    /* ===== EMPTY STATE ===== */
    .empty-state-full-clean {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        background: var(--bg-light);
        border-radius: 12px;
        border: 2px dashed var(--border-color);
    }

    .empty-icon-clean {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--bg-white);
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

    /* ===== PAGINATION ===== */
    .pagination-wrapper-clean {
        margin-top: 32px;
        padding-top: 24px;
        border-top: 1px solid var(--border-color);
    }

    /* ===== RESPONSIVE ===== */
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

        .atlet-grid-clean {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 480px) {
        .atlet-header-clean {
            height: 160px;
        }

        .atlet-avatar-clean {
            width: 100px;
            height: 100px;
        }
    }
    </style>
@endsection