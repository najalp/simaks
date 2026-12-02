@extends('layouts.user')

@section('title', 'Detail Akun')
@section('page-title', 'Detail Akun')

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
            <h2 class="welcome-title">Detail Akun</h2>
            <p class="welcome-text">Kelola informasi akun dan keamanan Anda</p>
        </div>
        @if(session('success'))
        <div class="alert-clean alert-success-clean">
            <div class="alert-icon-clean">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="alert-content-clean">
                <div class="alert-title-clean">Berhasil!</div>
                <div class="alert-message-clean">{{ session('success') }}</div>
            </div>
            <button type="button" class="alert-close-clean" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        @endif
        <form action="{{ route('admin.pelatih.akun.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-section-clean">
                <div class="section-header-clean">
                    <div class="section-icon-clean">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="section-info-clean">
                        <h3 class="section-title-clean">Informasi Akun</h3>
                        <p class="section-subtitle-clean">Perbarui nama dan email akun Anda</p>
                    </div>
                </div>

                <div class="form-grid-clean">
                    <div class="form-group-clean">
                        <label class="form-label-clean">
                            Nama Pengguna
                            <span class="required-mark-clean">*</span>
                        </label>
                        <div class="input-wrapper-clean">
                            <div class="input-icon-clean">
                                <i class="fas fa-user"></i>
                            </div>
                            <input type="text" 
                                   name="name" 
                                   class="form-input-clean @error('name') input-error-clean @enderror" 
                                   value="{{ old('name', Auth::user()->name) }}" 
                                   placeholder="Masukkan nama pengguna"
                                   required>
                        </div>
                        @error('name')
                            <div class="error-message-clean">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group-clean">
                        <label class="form-label-clean">
                            Email
                            <span class="required-mark-clean">*</span>
                        </label>
                        <div class="input-wrapper-clean">
                            <div class="input-icon-clean">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <input type="email" 
                                   name="email" 
                                   class="form-input-clean @error('email') input-error-clean @enderror" 
                                   value="{{ old('email', Auth::user()->email) }}" 
                                   placeholder="Masukkan email"
                                   required>
                        </div>
                        @error('email')
                            <div class="error-message-clean">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="form-section-clean">
                <div class="section-header-clean">
                    <div class="section-icon-clean">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="section-info-clean">
                        <h3 class="section-title-clean">Ubah Password</h3>
                        <p class="section-subtitle-clean">Kosongkan jika tidak ingin mengubah password</p>
                    </div>
                </div>

                <div class="form-grid-clean">
                    <div class="form-group-clean">
                        <label class="form-label-clean">Password Baru</label>
                        <div class="input-wrapper-clean">
                            <div class="input-icon-clean">
                                <i class="fas fa-key"></i>
                            </div>
                            <input type="password" 
                                   name="password" 
                                   class="form-input-clean @error('password') input-error-clean @enderror" 
                                   placeholder="Minimal 8 karakter">
                        </div>
                        @error('password')
                            <div class="error-message-clean">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group-clean">
                        <label class="form-label-clean">Konfirmasi Password</label>
                        <div class="input-wrapper-clean">
                            <div class="input-icon-clean">
                                <i class="fas fa-key"></i>
                            </div>
                            <input type="password" 
                                   name="password_confirmation" 
                                   class="form-input-clean" 
                                   placeholder="Ulangi password baru">
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-actions-clean">
                <button type="submit" class="btn-submit-clean">
                    <i class="fas fa-save"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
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
    .alert-clean {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px 20px;
        border-radius: 12px;
        margin-bottom: 24px;
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .alert-success-clean {
        background: #d1fae5;
        border: 1px solid #a7f3d0;
    }

    .alert-icon-clean {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--success-color);
        color: var(--bg-white);
        border-radius: 50%;
        flex-shrink: 0;
        font-size: 18px;
    }

    .alert-content-clean {
        flex: 1;
    }

    .alert-title-clean {
        font-size: 14px;
        font-weight: 700;
        color: #065f46;
        margin-bottom: 2px;
    }

    .alert-message-clean {
        font-size: 14px;
        color: #047857;
    }

    .alert-close-clean {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        border: none;
        color: #059669;
        cursor: pointer;
        border-radius: 6px;
        transition: all 0.2s;
    }

    .alert-close-clean:hover {
        background: rgba(16, 185, 129, 0.1);
    }
    .form-section-clean {
        background: var(--bg-light);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .section-header-clean {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 2px solid var(--border-color);
    }

    .section-icon-clean {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--primary-color);
        color: var(--bg-white);
        border-radius: 10px;
        font-size: 20px;
        flex-shrink: 0;
    }

    .section-info-clean {
        flex: 1;
    }

    .section-title-clean {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 4px 0;
    }

    .section-subtitle-clean {
        font-size: 13px;
        color: var(--text-secondary);
        margin: 0;
    }
    .form-grid-clean {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
    }

    .form-group-clean {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-label-clean {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .required-mark-clean {
        color: var(--danger-color);
        font-size: 16px;
    }

    .input-wrapper-clean {
        position: relative;
    }

    .input-icon-clean {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 14px;
        pointer-events: none;
    }

    .form-input-clean {
        width: 100%;
        padding: 12px 16px 12px 44px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 14px;
        color: var(--text-primary);
        background: var(--bg-white);
        transition: all 0.2s;
    }

    .form-input-clean:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .form-input-clean::placeholder {
        color: var(--text-muted);
    }

    .input-error-clean {
        border-color: var(--danger-color);
    }

    .input-error-clean:focus {
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    .error-message-clean {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: var(--danger-color);
        margin-top: 4px;
    }

    .error-message-clean i {
        font-size: 12px;
    }
    .form-actions-clean {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        padding-top: 24px;
        border-top: 1px solid var(--border-color);
    }

    .btn-submit-clean {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 32px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        color: var(--bg-white);
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
    }

    .btn-submit-clean:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
    }

    .btn-submit-clean:active {
        transform: translateY(0);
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

        .form-section-clean {
            padding: 20px;
        }

        .section-header-clean {
            flex-direction: column;
            align-items: flex-start;
            text-align: left;
        }

        .form-grid-clean {
            grid-template-columns: 1fr;
        }

        .form-actions-clean {
            flex-direction: column;
        }

        .btn-submit-clean {
            width: 100%;
            justify-content: center;
        }
    }
    </style>
@endsection