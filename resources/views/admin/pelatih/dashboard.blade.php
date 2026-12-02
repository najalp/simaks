@extends('layouts.user')

@section('title', 'Dashboard Pelatih')
@section('page-title', 'Dashboard Pelatih')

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
            <h2 class="welcome-title">Dashboard Pelatih</h2>
            <p class="welcome-text">Selamat datang, {{ Auth::user()->name }}</p>
        </div>
        <div class="stats-grid-clean">
            <div class="stat-card-clean">
                <div class="stat-icon-clean">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info-clean">
                    <div class="stat-value-clean">{{ $jumlahAtlet }}</div>
                    <div class="stat-label-clean">Atlet Binaan</div>
                </div>
            </div>

            <div class="stat-card-clean">
                <div class="stat-icon-clean">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-info-clean">
                    <div class="stat-value-clean">{{ $jumlahDokumen }}</div>
                    <div class="stat-label-clean">Total Dokumen</div>
                </div>
            </div>

            <div class="stat-card-clean">
                <div class="stat-icon-clean">
                    <i class="fas fa-certificate"></i>
                </div>
                <div class="stat-info-clean">
                    <div class="stat-value-clean">{{ $sertifikasiAktif }}</div>
                    <div class="stat-label-clean">Sertifikasi Aktif</div>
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
        <div class="section-header-clean">
            <h3 class="section-title-clean">Aksi Cepat</h3>
        </div>

        <div class="quick-actions-clean">
            <a href="{{ route('admin.pelatih.atlet') }}" class="action-card-clean">
                <div class="action-icon-clean">
                    <i class="fas fa-users"></i>
                </div>
                <div class="action-content-clean">
                    <h4 class="action-title-clean">Lihat Atlet Binaan</h4>
                    <p class="action-desc-clean">Kelola data atlet yang Anda latih</p>
                </div>
                <div class="action-arrow-clean">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </a>

            <a href="{{ route('admin.pelatih.dokumen') }}" class="action-card-clean">
                <div class="action-icon-clean">
                    <i class="fas fa-certificate"></i>
                </div>
                <div class="action-content-clean">
                    <h4 class="action-title-clean">Dokumen & Sertifikasi</h4>
                    <p class="action-desc-clean">Kelola sertifikat dan dokumen Anda</p>
                </div>
                <div class="action-arrow-clean">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </a>

            <a href="{{ route('admin.pelatih.profile') }}" class="action-card-clean">
                <div class="action-icon-clean">
                    <i class="fas fa-user-edit"></i>
                </div>
                <div class="action-content-clean">
                    <h4 class="action-title-clean">Update Profile</h4>
                    <p class="action-desc-clean">Perbarui informasi pribadi Anda</p>
                </div>
                <div class="action-arrow-clean">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </a>
        </div>
    </div>

    <style>
    :root {
        --primary-color: #2563eb;
        --primary-light: #3b82f6;
        --primary-dark: #1e40af;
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
    .section-header-clean {
        margin-bottom: 20px;
    }

    .section-title-clean {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }
    .quick-actions-clean {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 16px;
    }

    .action-card-clean {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px;
        background: var(--bg-white);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        text-decoration: none;
        transition: all 0.2s;
        cursor: pointer;
    }

    .action-card-clean:hover {
        background: var(--bg-light);
        border-color: var(--primary-color);
        box-shadow: var(--shadow-md);
    }

    .action-icon-clean {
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
        transition: all 0.2s;
    }

    .action-card-clean:hover .action-icon-clean {
        background: var(--primary-color);
        color: var(--bg-white);
    }

    .action-content-clean {
        flex: 1;
        min-width: 0;
    }

    .action-title-clean {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 4px 0;
    }

    .action-desc-clean {
        font-size: 13px;
        color: var(--text-secondary);
        margin: 0;
    }

    .action-arrow-clean {
        color: var(--text-muted);
        font-size: 14px;
        flex-shrink: 0;
        transition: all 0.2s;
    }

    .action-card-clean:hover .action-arrow-clean {
        color: var(--primary-color);
        transform: translateX(4px);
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

        .quick-actions-clean {
            grid-template-columns: 1fr;
        }
    }
    </style>
@endsection