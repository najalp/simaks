{{-- resources/views/admin/pengurus-pb/_edit_identity.blade.php --}}

@php
    $isReadonly = isset($readonly) && $readonly;
@endphp

<div class="card shadow-sm border-0 mb-4" style="border-radius: 8px;">
    <div class="card-body">
        <div class="d-flex align-items-center mb-4">
            <div class="bg-primary-gradient p-2 rounded me-3 shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-building text-white fa-lg"></i>
            </div>
            <h5 class="card-title fw-bold text-primary mb-0">Identitas Organisasi</h5>
        </div>

        <div class="row g-4">
            <div class="col-md-3">
                <label class="fw-bold mb-1">Singkatan / Akronim <span class="text-danger">*</span></label>
                <input type="text" name="nama_singkat" class="form-control border-2" 
                       value="{{ old('nama_singkat', $pengurusPb->nama_singkat) }}" 
                       placeholder="Contoh: PSSI KALSEL" style="border-radius: 6px;" required>
            </div>
            <div class="col-md-9">
                <label class="fw-bold mb-1">Nama Lengkap Organisasi <span class="text-danger">*</span></label>
                <input type="text" name="nama_lengkap" class="form-control border-2" 
                       value="{{ old('nama_lengkap', $pengurusPb->nama_lengkap) }}" 
                       placeholder="Contoh: Persatuan Sepak Bola Seluruh Indonesia Provinsi Kalimantan Selatan" style="border-radius: 6px;" required>
                @if(!$isReadonly)
                    <small class="text-muted fst-italic">*Wajib sertakan "Provinsi Kalimantan Selatan" di akhir nama.</small>
                @endif
            </div>
            <div class="col-md-6">
                <label class="fw-bold mb-1">Email Resmi <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                    <input type="email" name="email_resmi" class="form-control" 
                           value="{{ old('email_resmi', $pengurusPb->email_resmi) }}" 
                           placeholder="email@organisasi.com" required>
                </div>
            </div>
            <div class="col-md-6">
                <label class="fw-bold mb-1">Nomor Kontak / HP</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-phone"></i></span>
                    <input type="text" name="nomor_kontak" class="form-control" 
                           value="{{ old('nomor_kontak', $pengurusPb->nomor_kontak) }}" 
                           placeholder="08xxxxxxxx">
                </div>
            </div>

            <div class="col-md-12">
                <hr>
                <h6 class="fw-bold text-primary mb-3"><i class="fas fa-lock me-2"></i>Pengaturan Akun Login</h6>
            </div>
            
            @if(!$isReadonly)
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Password Baru (Opsional)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-key"></i></span>
                        <input type="password" name="password" id="edit_password" class="form-control" placeholder="Isi jika ingin ganti password" minlength="6">
                        <span class="input-group-text bg-white" onclick="togglePassword('edit_password', 'icon_edit_pass')" style="cursor: pointer;">
                            <i class="fas fa-eye text-muted" id="icon_edit_pass"></i>
                        </span>
                    </div>
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengubah password.</small>
                </div>
                
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-check-circle"></i></span>
                        <input type="password" name="password_confirmation" id="edit_confirm" class="form-control" placeholder="Ulangi password baru" minlength="6">
                        <span class="input-group-text bg-white" onclick="togglePassword('edit_confirm', 'icon_edit_conf')" style="cursor: pointer;">
                            <i class="fas fa-eye text-muted" id="icon_edit_conf"></i>
                        </span>
                    </div>
                </div>
            @else
                <div class="col-md-12">
                    <div class="alert alert-light border border-dashed text-muted small">
                        <i class="fas fa-info-circle me-1"></i> Informasi login (Password) disembunyikan untuk keamanan.
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>