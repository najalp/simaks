{{-- resources/views/web/atlet/show.blade.php --}}
@extends('layouts.web')
@section('title', 'Detail Atlet - ' . $atlet->nama_lengkap)
@section('content')

<style>
    .hero {
        position: relative;
        min-height: 450px;
        display: flex;
        align-items: center;
        overflow: hidden;
    }

    .hero-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: 0;
    }

    .hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(0, 51, 102, 0.9), rgba(0, 102, 204, 0.8));
        z-index: 0;
    }

    .hero .container {
        position: relative;
        z-index: 1;
    }

    .hero h2 {
        font-size: 3.5rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .hero p {
        font-size: 1.2rem;
        color: rgba(255,255,255,0.95);
        max-width: 800px;
        margin: 0 auto;
        line-height: 1.8;
    }

    .breadcrumb-custom {
        background: rgba(255,255,255,0.1);
        padding: 12px 24px;
        border-radius: 50px;
        display: inline-block;
        margin-bottom: 30px;
        backdrop-filter: blur(10px);
    }

    .breadcrumb-custom a {
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .breadcrumb-custom a:hover {
        color: #fff;
    }

    .breadcrumb-custom .separator {
        color: rgba(255,255,255,0.5);
        margin: 0 12px;
    }

    .breadcrumb-custom .current {
        color: #fff;
        font-weight: 600;
    }
    .profile-section {
        margin-top: -100px;
        position: relative;
        z-index: 10;
        padding-bottom: 80px;
    }

    .profile-card {
        background: #fff;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    }

    .profile-header {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        padding: 50px;
        text-align: center;
        position: relative;
    }

    .profile-photo-wrapper {
        width: 220px;
        height: 220px;
        margin: 0 auto 30px;
        border-radius: 50%;
        overflow: hidden;
        border: 8px solid #fff;
        box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        position: relative;
    }

    .profile-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 8rem;
        color: rgba(255,255,255,0.5);
    }

    .profile-placeholder.putra {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .profile-placeholder.putri {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .gender-badge-large {
        position: absolute;
        bottom: 10px;
        right: 10px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        border: 4px solid #fff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .gender-badge-large.putra {
        background: linear-gradient(135deg, #4154f1, #5969f3);
        color: #fff;
    }

    .gender-badge-large.putri {
        background: linear-gradient(135deg, #e91e63, #f06292);
        color: #fff;
    }

    .profile-name {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 10px;
    }

    .profile-sport {
        font-size: 1.2rem;
        color: #0066cc;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .profile-meta {
        display: flex;
        gap: 30px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #666;
        font-size: 0.95rem;
    }

    .meta-item i {
        color: #0066cc;
        font-size: 1.1rem;
    }
    .info-section {
        padding: 50px;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 3px solid #0066cc;
        display: inline-block;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .info-item-box {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 15px;
        border-left: 4px solid #0066cc;
        transition: all 0.3s ease;
    }

    .info-item-box:hover {
        background: #e9ecef;
        transform: translateX(5px);
    }

    .info-label {
        font-size: 0.85rem;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
        font-weight: 600;
    }

    .info-value {
        font-size: 1.05rem;
        color: #1a1a1a;
        font-weight: 600;
    }
    .cabor-card {
        background: linear-gradient(135deg, #0066cc, #0099ff);
        border-radius: 20px;
        padding: 40px;
        color: #fff;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
    }

    .cabor-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: pulse 15s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    .cabor-content {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 30px;
    }

    .cabor-image {
        width: 150px;
        height: 150px;
        border-radius: 20px;
        object-fit: cover;
        border: 4px solid rgba(255,255,255,0.3);
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }

    .cabor-info h3 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .cabor-details {
        display: flex;
        gap: 30px;
        flex-wrap: wrap;
    }

    .cabor-detail-item {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .cabor-detail-item i {
        font-size: 1.3rem;
        opacity: 0.9;
    }
    .pelatih-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
    }

    .pelatih-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .pelatih-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #0066cc, #0099ff);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .pelatih-card:hover {
        border-color: #0066cc;
        box-shadow: 0 10px 30px rgba(0,102,204,0.15);
        transform: translateY(-5px);
    }

    .pelatih-card:hover::before {
        transform: scaleX(1);
    }

    .pelatih-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .pelatih-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: #0066cc;
    }

    .pelatih-name {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 5px;
    }

    .pelatih-role {
        font-size: 0.9rem;
        color: #0066cc;
        font-weight: 600;
    }

    .pelatih-info {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 10px;
    }

    .pelatih-info-item {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
        font-size: 0.9rem;
        color: #666;
    }

    .pelatih-info-item:last-child {
        margin-bottom: 0;
    }

    .pelatih-info-item i {
        color: #0066cc;
        width: 20px;
    }

    .empty-pelatih {
        text-align: center;
        padding: 60px 20px;
        background: #f8f9fa;
        border-radius: 20px;
    }

    .empty-pelatih i {
        font-size: 4rem;
        color: #ddd;
        margin-bottom: 20px;
    }

    .empty-pelatih p {
        color: #999;
        font-size: 1.1rem;
    }
    .btn-back {
        background: #fff;
        color: #0066cc;
        border: 2px solid #0066cc;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        background: #0066cc;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,102,204,0.3);
    }
    @media (max-width: 768px) {
        .profile-header {
            padding: 30px 20px;
        }

        .profile-photo-wrapper {
            width: 180px;
            height: 180px;
        }

        .profile-name {
            font-size: 1.8rem;
        }

        .profile-sport {
            font-size: 1rem;
        }

        .info-section {
            padding: 30px 20px;
        }

        .cabor-content {
            flex-direction: column;
            text-align: center;
        }

        .cabor-details {
            justify-content: center;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .pelatih-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<section id="hero" class="hero section dark-background">
    @if(isset($hero) && $hero->background_map)
        <img src="{{ asset('web/assets/img/' . $hero->background_map) }}" alt="" class="hero-bg" data-aos="fade-in">
    @else
        <img src="{{ asset('web/assets/img/world-dotted-map.png') }}" alt="" class="hero-bg" data-aos="fade-in">
    @endif
    
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb-custom" data-aos="fade-down">
                    <a href="{{ url('/') }}">
                        <i class="bi bi-house-door"></i> Beranda
                    </a>
                    <span class="separator">/</span>
                    <a href="{{ route('atlet.index') }}">Atlet</a>
                    <span class="separator">/</span>
                    <span class="current">Detail</span>
                </div>
                <h2 data-aos="fade-up">Detail Atlet</h2>
            </div>
        </div>
    </div>
</section>
<section class="profile-section">
    <div class="container">
        <div class="profile-card" data-aos="fade-up">
            <div class="profile-header">
                <div class="profile-photo-wrapper">
                    @if($atlet->foto)
                        <img src="{{ asset('storage/' . $atlet->foto) }}" class="profile-photo" alt="{{ $atlet->nama_lengkap }}">
                    @else
                        <div class="profile-placeholder {{ $atlet->gender }}">
                            <i class="bi bi-person-circle"></i>
                        </div>
                    @endif
                    <span class="gender-badge-large {{ $atlet->gender }}">
                        <i class="bi bi-gender-{{ $atlet->gender == 'putra' ? 'male' : 'female' }}"></i>
                    </span>
                </div>

                <h1 class="profile-name">{{ $atlet->nama_lengkap }}</h1>
                @if($atlet->cabor)
                    <p class="profile-sport">
                        <i class="bi bi-trophy-fill me-2"></i>{{ $atlet->cabor->nama_cabor }}
                    </p>
                @endif

                <div class="profile-meta">
                    @if($atlet->tanggal_lahir)
                        <div class="meta-item">
                            <i class="bi bi-calendar-check"></i>
                            <span>{{ \Carbon\Carbon::parse($atlet->tanggal_lahir)->age }} Tahun</span>
                        </div>
                    @endif
                    <div class="meta-item">
                        <i class="bi bi-gender-{{ $atlet->gender == 'putra' ? 'male' : 'female' }}"></i>
                        <span>{{ ucfirst($atlet->gender) }}</span>
                    </div>
                </div>
            </div>
            <div class="info-section">
                @if($atlet->cabor)
                    <div class="cabor-card" data-aos="fade-up">
                        <div class="cabor-content">
                            @if($atlet->cabor->gambar)
                                <img src="{{ asset('storage/' . $atlet->cabor->gambar) }}" class="cabor-image" alt="{{ $atlet->cabor->nama_cabor }}">
                            @endif
                            <div class="cabor-info">
                                <h3><i class="bi bi-trophy-fill me-2"></i>{{ $atlet->cabor->nama_cabor }}</h3>
                                <div class="cabor-details">
                                    @if($atlet->nomor)
                                        <div class="cabor-detail-item">
                                            <i class="bi bi-bookmark-fill"></i>
                                            <span><strong>Nomor:</strong> {{ $atlet->nomor->no_cabor }}</span>
                                        </div>
                                    @endif
                                    @if($atlet->spesialis)
                                        <div class="cabor-detail-item">
                                            <i class="bi bi-star-fill"></i>
                                            <span><strong>Spesialisasi:</strong> {{ $atlet->spesialis->spesialis }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <h3 class="section-title" data-aos="fade-up">
                    <i class="bi bi-person-workspace me-2"></i>Pelatih & Tenaga Pendukung
                </h3>
                @if($pelatih->count() > 0)
                    <div class="pelatih-grid">
                        @foreach($pelatih as $p)
                            <div class="pelatih-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                <div class="pelatih-header">
                                    <div class="pelatih-icon">
                                        <i class="bi bi-person-badge"></i>
                                    </div>
                                    <div>
                                        <div class="pelatih-name">{{ $p->nama }}</div>
                                        <div class="pelatih-role">{{ $p->jabatan ?? 'Pelatih' }}</div>
                                    </div>
                                </div>
                                <div class="pelatih-info">
                                    @if($p->no_hp)
                                        <div class="pelatih-info-item">
                                            <i class="bi bi-telephone-fill"></i>
                                            <span>{{ $p->no_hp }}</span>
                                        </div>
                                    @endif
                                    @if($p->email)
                                        <div class="pelatih-info-item">
                                            <i class="bi bi-envelope-fill"></i>
                                            <span>{{ $p->email }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-pelatih" data-aos="fade-up">
                        <i class="bi bi-person-x"></i>
                        <p>Belum ada data pelatih untuk cabang olahraga ini</p>
                    </div>
                @endif
                <div class="text-center mt-5" data-aos="fade-up">
                    <a href="{{ route('atlet.index') }}" class="btn-back">
                        <i class="bi bi-arrow-left"></i>
                        Kembali ke Daftar Atlet
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection