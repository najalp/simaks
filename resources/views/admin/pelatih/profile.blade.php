@extends('layouts.user')

@section('title', 'Profile Lengkap')
@section('page-title', 'Profile Lengkap')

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
        </div>
    </div>
    <div class="profile-content-clean">
        @if(session('success'))
            <div class="alert-success-clean">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert-error-clean">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif
        <form action="{{ route('admin.pelatih.profile.update') }}" method="POST" enctype="multipart/form-data" class="profile-form-clean">
            @csrf
            @method('PUT')
            <div class="form-section-clean">
                <div class="section-header-clean">
                    <h3 class="section-title-clean">Foto Profile</h3>
                    <p class="section-subtitle-clean">Upload foto profile Anda dengan format JPG, PNG (Max: 2MB)</p>
                </div>
                
                <div class="photo-upload-wrapper">
                    <div class="current-photo">
                        <img src="{{ $pelatih->foto_url }}" alt="Current Photo" id="preview-photo">
                    </div>
                    <div class="photo-upload-actions">
                        <label for="foto" class="btn-upload-photo">
                            <i class="fas fa-camera"></i>
                            <span>Pilih Foto Baru</span>
                        </label>
                        <input type="file" id="foto" name="foto" class="d-none" accept="image/*" onchange="previewImage(this)">
                        @error('foto')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                        <p class="upload-hint">Format: JPG, PNG • Ukuran maksimal: 2MB</p>
                    </div>
                </div>
            </div>
            <div class="form-section-clean">
                <div class="section-header-clean">
                    <h3 class="section-title-clean">Data Pribadi</h3>
                    <p class="section-subtitle-clean">Informasi pribadi Anda</p>
                </div>

                <div class="form-grid-clean">
                    <div class="form-group-clean">
                        <label class="form-label-clean">NIK</label>
                        <input type="text" class="form-input-clean" value="{{ $pelatih->nik }}" readonly>
                        <small class="form-hint-clean">Nomor Induk Kependudukan tidak dapat diubah</small>
                    </div>

                    <div class="form-group-clean">
                        <label class="form-label-clean">Kode Pelatih</label>
                        <input type="text" class="form-input-clean" value="{{ $pelatih->kode_pelatih }}" readonly>
                        <small class="form-hint-clean">Kode registrasi pelatih</small>
                    </div>

                    <div class="form-group-clean">
                        <label class="form-label-clean">Nama Lengkap</label>
                        <input type="text" class="form-input-clean" value="{{ $pelatih->nama_lengkap }}" readonly>
                    </div>

                    <div class="form-group-clean">
                        <label class="form-label-clean">Email</label>
                        <input type="email" class="form-input-clean" value="{{ $pelatih->email }}" readonly>
                    </div>

                    <div class="form-group-clean">
                        <label class="form-label-clean">Jenis Kelamin</label>
                        <input type="text" class="form-input-clean" value="{{ $pelatih->gender }}" readonly>
                    </div>

                    <div class="form-group-clean">
                        <label class="form-label-clean">Agama</label>
                        <input type="text" class="form-input-clean" value="{{ $pelatih->agama }}" readonly>
                    </div>

                    <div class="form-group-clean">
                        <label class="form-label-clean">Tempat Lahir</label>
                        <input type="text" class="form-input-clean" value="{{ $pelatih->tempat_lahir }}" readonly>
                    </div>

                    <div class="form-group-clean">
                        <label class="form-label-clean">Tanggal Lahir</label>
                        <input type="text" class="form-input-clean" value="{{ $pelatih->tanggal_lahir?->format('d-m-Y') }}" readonly>
                    </div>

                    <div class="form-group-clean">
                        <label class="form-label-clean">Usia</label>
                        <input type="text" class="form-input-clean" value="{{ $pelatih->usia }}" readonly>
                    </div>

                    <div class="form-group-clean">
                        <label class="form-label-clean">Pendidikan Terakhir</label>
                        <input type="text" class="form-input-clean" value="{{ $pelatih->pendidikan_terakhir }}" readonly>
                    </div>

                    <div class="form-group-clean">
                        <label class="form-label-clean">Cabang Olahraga</label>
                        <input type="text" class="form-input-clean" value="{{ $pelatih->cabor_label }}" readonly>
                    </div>
                </div>
            </div>
            <div class="form-section-clean">
                <div class="section-header-clean">
                    <h3 class="section-title-clean">Kontak & Alamat</h3>
                    <p class="section-subtitle-clean">Informasi yang dapat Anda ubah</p>
                </div>

                <div class="form-grid-clean">
                    <div class="form-group-clean full-width">
                        <label class="form-label-clean">
                            Nomor HP <span class="required-mark">*</span>
                        </label>
                        <input type="text" 
                               name="nomor_hp" 
                               class="form-input-clean @error('nomor_hp') is-invalid @enderror" 
                               value="{{ old('nomor_hp', $pelatih->nomor_hp) }}" 
                               placeholder="Contoh: 081234567890"
                               required>
                        @error('nomor_hp')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group-clean full-width">
                        <label class="form-label-clean">
                            Alamat Lengkap <span class="required-mark">*</span>
                        </label>
                        <textarea name="alamat_detail" 
                                  class="form-textarea-clean @error('alamat_detail') is-invalid @enderror" 
                                  rows="4" 
                                  placeholder="Masukkan alamat lengkap Anda..."
                                  required>{{ old('alamat_detail', $pelatih->alamat_detail) }}</textarea>
                        @error('alamat_detail')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="form-actions-clean">
                <a href="{{ route('admin.pelatih.dashboard') }}" class="btn-secondary-clean">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali</span>
                </a>
                <button type="submit" class="btn-primary-clean">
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
        --error-color: #ef4444;
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
        --text-muted: #9ca3af;
        --border-color: #e5e7eb;
        --bg-light: #f9fafb;
        --bg-white: #ffffff;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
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
    .profile-content-clean {
        background: var(--bg-white);
        border-radius: 12px;
        padding: 32px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
    }
    .alert-success-clean,
    .alert-error-clean {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 20px;
        border-radius: 8px;
        margin-bottom: 24px;
        font-size: 14px;
        font-weight: 500;
    }

    .alert-success-clean {
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .alert-error-clean {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .alert-close {
        margin-left: auto;
        background: none;
        border: none;
        color: inherit;
        cursor: pointer;
        padding: 4px;
        opacity: 0.7;
        transition: opacity 0.2s;
    }

    .alert-close:hover {
        opacity: 1;
    }
    .form-section-clean {
        padding-bottom: 32px;
        margin-bottom: 32px;
        border-bottom: 1px solid var(--border-color);
    }

    .form-section-clean:last-of-type {
        border-bottom: none;
        margin-bottom: 0;
    }

    .section-header-clean {
        margin-bottom: 24px;
    }

    .section-title-clean {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 4px 0;
    }

    .section-subtitle-clean {
        font-size: 14px;
        color: var(--text-secondary);
        margin: 0;
    }
    .photo-upload-wrapper {
        display: flex;
        align-items: center;
        gap: 32px;
    }

    .current-photo {
        width: 120px;
        height: 120px;
        border-radius: 12px;
        overflow: hidden;
        border: 2px solid var(--border-color);
        flex-shrink: 0;
    }

    .current-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .photo-upload-actions {
        flex: 1;
    }

    .btn-upload-photo {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: var(--primary-color);
        color: white;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
    }

    .btn-upload-photo:hover {
        background: var(--primary-dark);
    }

    .upload-hint {
        margin-top: 8px;
        font-size: 13px;
        color: var(--text-muted);
    }
    .form-grid-clean {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
    }

    .form-group-clean {
        display: flex;
        flex-direction: column;
    }

    .form-group-clean.full-width {
        grid-column: 1 / -1;
    }

    .form-label-clean {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .required-mark {
        color: var(--error-color);
    }

    .form-input-clean,
    .form-textarea-clean {
        padding: 10px 14px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 14px;
        color: var(--text-primary);
        transition: all 0.2s;
        background: var(--bg-white);
    }

    .form-input-clean:focus,
    .form-textarea-clean:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .form-input-clean[readonly] {
        background: var(--bg-light);
        color: var(--text-secondary);
        cursor: not-allowed;
    }

    .form-input-clean.is-invalid,
    .form-textarea-clean.is-invalid {
        border-color: var(--error-color);
    }

    .form-textarea-clean {
        resize: vertical;
        min-height: 100px;
        font-family: inherit;
    }

    .form-hint-clean {
        margin-top: 4px;
        font-size: 12px;
        color: var(--text-muted);
    }

    .error-text {
        display: block;
        margin-top: 4px;
        font-size: 12px;
        color: var(--error-color);
    }
    .form-actions-clean {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        padding-top: 24px;
        margin-top: 24px;
        border-top: 1px solid var(--border-color);
    }

    .btn-primary-clean,
    .btn-secondary-clean {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
        cursor: pointer;
        border: none;
    }

    .btn-primary-clean {
        background: var(--primary-color);
        color: white;
    }

    .btn-primary-clean:hover {
        background: var(--primary-dark);
    }

    .btn-secondary-clean {
        background: var(--bg-white);
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
    }

    .btn-secondary-clean:hover {
        background: var(--bg-light);
        color: var(--text-primary);
    }
    @media (max-width: 768px) {
        .profile-info-clean {
            flex-direction: column;
            align-items: flex-start;
            padding: 0 20px 20px;
        }

        .profile-details-clean {
            padding-top: 0;
        }

        .profile-content-clean {
            padding: 20px;
        }

        .photo-upload-wrapper {
            flex-direction: column;
            align-items: flex-start;
        }

        .form-grid-clean {
            grid-template-columns: 1fr;
        }

        .form-actions-clean {
            flex-direction: column-reverse;
        }

        .btn-primary-clean,
        .btn-secondary-clean {
            width: 100%;
            justify-content: center;
        }
    }
    </style>

    <script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-photo').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    </script>
@endsection