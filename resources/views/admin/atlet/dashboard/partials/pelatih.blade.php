{{-- resources/views/admin/atlet/dashboard/partials/pelatih.blade.php --}}
<style>
    .pelatih-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 20px;
        transition: all 0.3s ease;
    }

    .pelatih-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transform: translateY(-2px);
    }

    .pelatih-avatar {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--light-bg);
    }

    .pelatih-info h5 {
        font-size: 1.05rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 4px;
    }

    .pelatih-info p {
        font-size: 0.85rem;
        color: var(--text-secondary);
        margin-bottom: 8px;
    }

    .pelatih-info p i {
        width: 16px;
        color: var(--accent-color);
        margin-right: 6px;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-secondary);
    }

    .empty-state i {
        font-size: 3.5rem;
        color: var(--border-color);
        margin-bottom: 16px;
    }

    .empty-state h3 {
        font-size: 1.1rem;
        color: var(--text-primary);
        margin-bottom: 8px;
        font-weight: 600;
    }
</style>

<div class="content-section">
    <h3 class="section-title">
        <i class="fas fa-chalkboard-teacher"></i>
        Pelatih Saya
    </h3>
    @if($atlet->cabor && $atlet->cabor->pelatih->count() > 0)
        <div class="row">
            @foreach($atlet->cabor->pelatih as $pelatih)
            <div class="col-md-6 mb-3">
                <div class="pelatih-card">
                    <div class="d-flex gap-3">
                        <img src="{{ $pelatih->foto ? asset('storage/' . $pelatih->foto) : asset('images/default-avatar.png') }}" 
                             alt="{{ $pelatih->nama_lengkap }}"
                             class="pelatih-avatar">
                        <div class="pelatih-info flex-1">
                            <h5>{{ $pelatih->nama_lengkap }}</h5>
                            <p class="mb-1"><strong>{{ $pelatih->pendidikan_terakhir }}</strong></p>
                            <p class="mb-1">
                                <i class="fas fa-envelope"></i> {{ $pelatih->email }}
                            </p>
                            <p class="mb-0">
                                <i class="fas fa-phone"></i> {{ $pelatih->nomor_hp ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-chalkboard-teacher"></i>
            <h3>Belum Ada Pelatih</h3>
            <p>Saat ini belum ada pelatih yang ditugaskan untuk cabang olahraga Anda.</p>
        </div>
    @endif
</div>