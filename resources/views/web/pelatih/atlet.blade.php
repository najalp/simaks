{{-- resources/views/web/pelatih/atlet.blade.php --}}
@extends('layouts.web')
@section('title', 'Atlet ' . $pelatih->cabor_label)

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
    .atlet-section {
        padding: 100px 0;
        background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 50%, #f8f9fa 100%);
    }
    .pelatih-info-card {
        background: linear-gradient(135deg, #fff, #f8f9fa);
        border-radius: 25px;
        padding: 40px;
        margin-bottom: 60px;
        box-shadow: 0 15px 40px rgba(0, 102, 204, 0.15);
        border: 2px solid #e8e8e8;
        position: relative;
        overflow: hidden;
        transition: all 0.4s ease;
    }

    .pelatih-info-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, #0066cc, #0099ff);
    }

    .pelatih-info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 50px rgba(0, 102, 204, 0.25);
    }

    .pelatih-photo {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #fff;
        box-shadow: 0 8px 20px rgba(0, 102, 204, 0.2);
        transition: transform 0.3s ease;
    }

    .pelatih-info-card:hover .pelatih-photo {
        transform: scale(1.05) rotate(5deg);
    }

    .pelatih-info-content h5 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 10px;
    }

    .pelatih-info-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
        color: #2e7d32;
        padding: 10px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        border: 2px solid #81c784;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, #6c757d, #5a6268);
        color: #fff;
        border: none;
        padding: 12px 25px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(108, 117, 125, 0.2);
    }

    .btn-back:hover {
        background: linear-gradient(135deg, #5a6268, #495057);
        color: #fff;
        transform: translateX(-5px);
        box-shadow: 0 8px 25px rgba(108, 117, 125, 0.4);
    }
    .section-header {
        text-align: center;
        margin-bottom: 60px;
        position: relative;
    }

    .section-header h2 {
        font-size: 2.8rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 15px;
        position: relative;
        display: inline-block;
    }

    .section-header h2::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #0066cc, #0099ff);
        border-radius: 2px;
    }

    .section-header p {
        font-size: 1.1rem;
        color: #666;
        margin-top: 25px;
    }
    .stats-info {
        background: linear-gradient(135deg, #0066cc, #0099ff);
        color: #fff;
        padding: 30px;
        border-radius: 20px;
        margin-bottom: 50px;
        box-shadow: 0 10px 30px rgba(0, 102, 204, 0.2);
        text-align: center;
    }

    .stats-info h3 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stats-info p {
        font-size: 1.1rem;
        opacity: 0.95;
        margin: 0;
    }
    .atlet-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #e8e8e8;
        height: 100%;
        position: relative;
    }

    .atlet-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, #0066cc, #0099ff);
        transform: scaleX(0);
        transition: transform 0.4s ease;
        z-index: 1;
    }

    .atlet-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 25px 50px rgba(0, 102, 204, 0.2);
        border-color: #0066cc;
    }

    .atlet-card:hover::before {
        transform: scaleX(1);
    }
    .atlet-image-wrapper {
        position: relative;
        overflow: hidden;
        height: 320px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .atlet-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .atlet-card:hover .atlet-img {
        transform: scale(1.1) rotate(2deg);
    }
    .gender-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 10px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255,255,255,0.3);
        display: flex;
        align-items: center;
        gap: 8px;
        z-index: 2;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .gender-badge.putra {
        background: rgba(65, 84, 241, 0.9);
        color: #fff;
    }

    .gender-badge.putri {
        background: rgba(233, 30, 99, 0.9);
        color: #fff;
    }
    .atlet-card-body {
        padding: 0;
        display: flex;
        flex-direction: column;
        position: relative;
    }
    .atlet-name-section {
        background: linear-gradient(135deg, #0066cc 0%, #0099ff 100%);
        padding: 25px 20px;
        position: relative;
        overflow: hidden;
    }

    .atlet-name-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="20" height="20" patternUnits="userSpaceOnUse"><path d="M 20 0 L 0 0 0 20" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
        opacity: 0.3;
    }

    .atlet-name-section::after {
        content: '';
        position: absolute;
        bottom: -10px;
        right: -10px;
        width: 100px;
        height: 100px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .atlet-name {
        font-size: 1.3rem;
        font-weight: 700;
        color: #fff;
        margin: 0;
        line-height: 1.4;
        min-height: 60px;
        display: flex;
        align-items: center;
        text-align: center;
        justify-content: center;
        position: relative;
        z-index: 1;
        text-shadow: 0 2px 8px rgba(0,0,0,0.2);
        letter-spacing: 0.3px;
    }
    .athlete-icon {
        position: absolute;
        top: 10px;
        left: 15px;
        width: 40px;
        height: 40px;
        background: rgba(255,255,255,0.15);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(5px);
        border: 2px solid rgba(255,255,255,0.2);
    }

    .athlete-icon i {
        color: #fff;
        font-size: 1.2rem;
    }
    .athlete-number {
        position: absolute;
        top: 10px;
        right: 15px;
        width: 40px;
        height: 40px;
        background: rgba(255,255,255,0.95);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.9rem;
        color: #0066cc;
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        border: 2px solid rgba(255,255,255,1);
    }
    .atlet-name-section .shine {
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
        transform: translateX(-100%) translateY(-100%) rotate(45deg);
        transition: transform 0.6s ease;
    }

    .atlet-card:hover .atlet-name-section .shine {
        transform: translateX(100%) translateY(100%) rotate(45deg);
    }
    .empty-state {
        text-align: center;
        padding: 100px 20px;
        background: #fff;
        border-radius: 20px;
        margin: 40px 0;
        border: 2px dashed #e0e0e0;
    }

    .empty-state-icon {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f5f5f5, #e0e0e0);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 30px;
    }

    .empty-state-icon i {
        font-size: 4rem;
        color: #bdbdbd;
    }

    .empty-state h4 {
        color: #666;
        font-weight: 700;
        font-size: 1.8rem;
        margin-bottom: 15px;
    }

    .empty-state p {
        color: #999;
        font-size: 1.1rem;
        max-width: 500px;
        margin: 0 auto;
    }
    .pagination {
        margin-top: 60px;
    }

    .pagination .page-link {
        border: none;
        color: #0066cc;
        padding: 12px 20px;
        margin: 0 5px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }

    .pagination .page-link:hover {
        background: #0066cc;
        color: #fff;
        transform: translateY(-2px);
    }

    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #0066cc, #0099ff);
        color: #fff;
        box-shadow: 0 5px 15px rgba(0, 102, 204, 0.3);
    }
    @media (max-width: 768px) {
        .hero h2 {
            font-size: 2.5rem;
        }

        .hero p {
            font-size: 1rem;
        }

        .section-header h2 {
            font-size: 2rem;
        }

        .pelatih-info-card {
            padding: 30px 20px;
        }

        .pelatih-photo {
            width: 80px;
            height: 80px;
        }

        .pelatih-info-content h5 {
            font-size: 1.4rem;
        }

        .atlet-image-wrapper {
            height: 260px;
        }

        .atlet-name {
            font-size: 1.1rem;
            min-height: 50px;
        }

        .atlet-name-section {
            padding: 20px 15px;
        }

        .atlet-section {
            padding: 60px 0;
        }

        .athlete-icon,
        .athlete-number {
            width: 35px;
            height: 35px;
        }

        .athlete-icon i {
            font-size: 1rem;
        }
    }

    @media (max-width: 576px) {
        .atlet-image-wrapper {
            height: 240px;
        }

        .gender-badge {
            padding: 8px 15px;
            font-size: 0.8rem;
        }

        .btn-back,
        .pelatih-info-badge {
            font-size: 0.85rem;
            padding: 8px 15px;
        }

        .atlet-name {
            font-size: 1rem;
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
                <h2 data-aos="fade-up">Atlet {{ $pelatih->cabor_label }}</h2>
                <p data-aos="fade-up" data-aos-delay="100">Temui para atlet berbakat yang dibimbing oleh {{ $pelatih->nama_lengkap }}</p>
            </div>
        </div>
    </div>
</section>

<section class="atlet-section">
    <div class="container">
        <div class="pelatih-info-card" data-aos="fade-up">
            <div class="row align-items-center">
                <div class="col-lg-2 col-md-3 text-center mb-3 mb-md-0">
                    <img src="{{ $pelatih->foto_url }}" 
                         alt="{{ $pelatih->nama_lengkap }}"
                         class="pelatih-photo">
                </div>
                <div class="col-lg-7 col-md-6 mb-3 mb-md-0">
                    <div class="pelatih-info-content">
                        <h5>{{ $pelatih->nama_lengkap }}</h5>
                        <span class="pelatih-info-badge">
                            <i class="bi bi-trophy-fill"></i>
                            <span>Pelatih {{ $pelatih->cabor_label }}</span>
                        </span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 text-end">
                    <a href="{{ route('pelatihs') }}" class="btn-back">
                        <i class="bi bi-arrow-left"></i>
                        <span>Kembali</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="section-header" data-aos="fade-up">
            <h2>Daftar Atlet</h2>
            <p>Para atlet berbakat yang sedang mengasah kemampuan mereka</p>
        </div>
        @if($atlets->total() > 0)
            <div class="stats-info" data-aos="fade-up" data-aos-delay="100">
                <h3>{{ $atlets->total() }}</h3>
                <p>Atlet Terdaftar</p>
            </div>
        @endif
        <div class="row g-4">
            @forelse($atlets as $atlet)
                <div class="col-sm-6 col-lg-4 col-xl-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="atlet-card">
                        <div class="atlet-image-wrapper">
                            <img src="{{ $atlet->foto ? asset('storage/' . $atlet->foto) : asset('admin/assets/img/default-avatar.png') }}" 
                                 class="atlet-img" 
                                 alt="{{ $atlet->nama_lengkap }}">
                            <span class="gender-badge {{ strtolower($atlet->gender) }}">
                                <i class="bi bi-gender-{{ $atlet->gender == 'putra' ? 'male' : 'female' }}"></i>
                                {{ ucfirst($atlet->gender) }}
                            </span>
                        </div>
                        <div class="atlet-card-body">
                            <div class="atlet-name-section">
                                <div class="shine"></div>
                                <div class="athlete-icon">
                                    <i class="bi bi-person-badge-fill"></i>
                                </div>
                                <div class="athlete-number">
                                    {{ $loop->iteration }}
                                </div>
                                <h5 class="atlet-name">
                                    {{ $atlet->nama_lengkap }}
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state" data-aos="fade-up">
                        <div class="empty-state-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <h4>Belum Ada Data Atlet</h4>
                        <p>Saat ini belum ada atlet yang terdaftar untuk cabang olahraga {{ $pelatih->cabor_label }}. Data akan ditampilkan setelah atlet ditambahkan oleh administrator.</p>
                    </div>
                </div>
            @endforelse
        </div>
        @if($atlets->hasPages())
            <div class="d-flex justify-content-center">
                {{ $atlets->links() }}
            </div>
        @endif
    </div>
</section>

@endsection