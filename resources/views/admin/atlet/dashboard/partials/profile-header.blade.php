{{-- resources/views/admin/atlet/dashboard/partials/profile-header.blade.php --}}
<style>
    .profile-header {
        background: white;
        border-radius: 12px;
        padding: 0;
        margin-bottom: 30px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        border: 1px solid var(--border-color);
    }

    .profile-cover {
        height: 180px;
        background: linear-gradient(135deg, var(--accent-color) 0%, var(--primary-color) 100%);
        position: relative;
        display: flex;
        align-items: flex-end;
        padding: 20px 30px;
        background-size: cover;
        background-position: center;
    }

    .profile-cover.has-image {
        background-image: var(--cover-image);
    }

    .cover-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(0, 0, 0, 0.3) 0%, rgba(0, 0, 0, 0.1) 100%);
    }

    .cover-upload-btn {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        z-index: 10;
    }

    .cover-upload-btn:hover {
        background: rgba(255, 255, 255, 0.25);
    }

    .profile-main {
        display: flex;
        gap: 30px;
        padding: 0 30px 30px;
        background: white;
        position: relative;
        margin-top: -50px;
    }

    .profile-avatar-section {
        position: relative;
        flex-shrink: 0;
    }

    .profile-avatar {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        border: 4px solid white;
        object-fit: cover;
        background: #e2e8f0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .avatar-upload-btn {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 36px;
        height: 36px;
        background: var(--accent-color);
        border: 3px solid white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.85rem;
    }

    .avatar-upload-btn:hover {
        transform: scale(1.1);
        background: var(--primary-color);
    }

    .profile-info {
        flex: 1;
        padding-top: 50px;
    }

    .profile-name {
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 8px 0;
    }

    .profile-meta {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--text-secondary);
        font-size: 0.9rem;
    }

    .meta-item i {
        color: var(--accent-color);
        width: 18px;
    }

    .profile-stats {
        display: flex;
        gap: 30px;
        padding-top: 15px;
        border-top: 1px solid var(--border-color);
    }

    .stat-item {
        text-align: center;
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--accent-color);
        display: block;
        line-height: 1;
    }

    .stat-label {
        font-size: 0.8rem;
        color: var(--text-secondary);
        margin-top: 4px;
    }
</style>

<div class="profile-header">
    <div class="profile-cover {{ $atlet->cover_foto ? 'has-image' : '' }}" 
         id="coverPreview"
         @if($atlet->cover_foto)
         style="--cover-image: url('{{ asset('storage/' . $atlet->cover_foto) }}');"
         @endif>
        @if($atlet->cover_foto)
        <div class="cover-overlay"></div>
        @endif
        <button class="cover-upload-btn" onclick="document.getElementById('coverInput').click()">
            <i class="fas fa-camera"></i> <span>Ubah Cover</span>
        </button>
        <form id="coverForm" style="display: none;">
            @csrf
            @method('PUT')
            <input type="file" id="coverInput" accept="image/*" onchange="uploadCover(this)">
        </form>
    </div>
    
    <div class="profile-main">
        <div class="profile-avatar-section">
            <img src="{{ $atlet->foto ? asset('storage/' . $atlet->foto) : asset('images/default-avatar.png') }}" 
                 alt="{{ $atlet->nama_lengkap }}" 
                 class="profile-avatar"
                 id="avatarPreview">
            <button class="avatar-upload-btn" onclick="document.getElementById('avatarInput').click()">
                <i class="fas fa-camera"></i>
            </button>
            <form id="avatarForm" style="display: none;">
                @csrf
                @method('PUT')
                <input type="file" id="avatarInput" accept="image/*" onchange="uploadAvatar(this)">
            </form>
        </div>
        
        <div class="profile-info">
            <h1 class="profile-name">{{ $atlet->nama_lengkap }}</h1>
            <div class="profile-meta">
                <div class="meta-item">
                    <i class="fas fa-id-card"></i>
                    <span>{{ $atlet->user->kode_atlet ?? 'Belum ada kode' }}</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-running"></i>
                    <span>{{ $atlet->cabor->nama_cabor ?? '-' }}</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-venus-mars"></i>
                    <span>{{ ucfirst($atlet->gender) }}</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-calendar"></i>
                    <span>{{ $atlet->tanggal_lahir ? \Carbon\Carbon::parse($atlet->tanggal_lahir)->age . ' tahun' : '-' }}</span>
                </div>
            </div>
            
            <div class="profile-stats">
                <div class="stat-item">
                    <span class="stat-value">{{ $atlet->prestasis->count() }}</span>
                    <span class="stat-label">Prestasi</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value">{{ $totalTes ?? 0 }}</span>
                    <span class="stat-label">Tes Dilakukan</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value">{{ $atlet->dokumen->count() }}</span>
                    <span class="stat-label">Dokumen</span>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function uploadAvatar(input) {
    if (input.files && input.files[0]) {
        const formData = new FormData();
        formData.append('foto', input.files[0]);
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('_method', 'PUT');
        const avatarPreview = document.getElementById('avatarPreview');
        const originalSrc = avatarPreview.src;
        
        fetch('{{ route("admin.atlet.avatar.update") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Gagal mengupload foto');
                avatarPreview.src = originalSrc;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengupload foto');
            avatarPreview.src = originalSrc;
        });
    }
}

function uploadCover(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        if (!file.type.startsWith('image/')) {
            alert('File harus berupa gambar');
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file maksimal 2MB');
            return;
        }
        
        const formData = new FormData();
        formData.append('cover_foto', file);
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('_method', 'PUT');
        
        const coverPreview = document.getElementById('coverPreview');
        const reader = new FileReader();
        reader.onload = function(e) {
            coverPreview.style.setProperty('--cover-image', `url('${e.target.result}')`);
            coverPreview.classList.add('has-image');
            if (!coverPreview.querySelector('.cover-overlay')) {
                const overlay = document.createElement('div');
                overlay.className = 'cover-overlay';
                coverPreview.insertBefore(overlay, coverPreview.firstChild);
            }
        };
        reader.readAsDataURL(file);
        fetch('{{ route("admin.atlet.dashboard.cover.update") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const notification = document.createElement('div');
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: #10b981;
                    color: white;
                    padding: 12px 20px;
                    border-radius: 8px;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                    z-index: 9999;
                    animation: slideIn 0.3s ease;
                `;
                notification.textContent = 'Cover berhasil diupdate!';
                document.body.appendChild(notification);
                setTimeout(() => {
                    notification.remove();
                }, 3000);
            } else {
                alert(data.message || 'Gagal mengupload cover');
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengupload cover');
            location.reload();
        });
    }
}
</script>

<style>
@keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}
</style>
@endpush