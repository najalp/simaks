{{-- resources/views/web/cabor/show.blade.php --}}
@extends('layouts.web')
@section('title', $cabor->nama_cabor . ' - Cabor')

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

    .stats-badge {
        display: inline-flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 10px 20px;
        border-radius: 50px;
        margin: 0 8px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        color: rgba(255, 255, 255, 0.95);
    }

    .stats-badge:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: translateY(-2px);
    }

    .stats-badge i {
        margin-right: 8px;
        font-size: 1.2rem;
    }

    .breadcrumb {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 12px 25px;
        border-radius: 50px;
        display: inline-flex;
    }

    .breadcrumb-item + .breadcrumb-item::before {
        color: rgba(255, 255, 255, 0.7);
    }
    .section-header {
        text-align: center;
        margin-bottom: 70px;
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
    .person-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #e8e8e8;
        height: 100%;
        position: relative;
    }

    .person-card::before {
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

    .person-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 25px 50px rgba(0, 102, 204, 0.2);
        border-color: #0066cc;
    }

    .person-card:hover::before {
        transform: scaleX(1);
    }
    .person-image-wrapper {
        position: relative;
        overflow: hidden;
        height: 280px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .person-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .person-card:hover .person-image {
        transform: scale(1.1) rotate(2deg);
    }

    .person-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .person-placeholder i {
        font-size: 5rem;
        color: rgba(255, 255, 255, 0.7);
        transition: all 0.3s ease;
    }

    .person-card:hover .person-placeholder i {
        transform: scale(1.1) rotate(10deg);
    }
    .person-card-body {
        padding: 30px;
        display: flex;
        flex-direction: column;
    }

    .person-name {
        font-size: 1.35rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 20px;
        text-align: center;
        line-height: 1.4;
        min-height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .person-meta {
        display: flex;
        justify-content: space-around;
        padding: 20px 0;
        margin-bottom: 20px;
        border-top: 2px solid #f0f0f0;
        border-bottom: 2px solid #f0f0f0;
    }

    .meta-item {
        text-align: center;
        position: relative;
    }

    .meta-item:not(:last-child)::after {
        content: '';
        position: absolute;
        right: -20px;
        top: 50%;
        transform: translateY(-50%);
        width: 2px;
        height: 40px;
        background: #e0e0e0;
    }

    .meta-item i {
        color: #0066cc;
        font-size: 1.2rem;
        display: block;
        margin-bottom: 5px;
    }

    .meta-item span {
        font-size: 0.9rem;
        color: #666;
        font-weight: 600;
    }
    .btn-view-atlet {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background: linear-gradient(135deg, #0066cc, #0099ff);
        color: #fff;
        border: none;
        padding: 14px 25px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        width: 100%;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(0, 102, 204, 0.2);
        margin-top: auto;
    }

    .btn-view-atlet:hover {
        background: linear-gradient(135deg, #0052a3, #0077cc);
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 102, 204, 0.4);
    }

    .btn-view-atlet i {
        transition: transform 0.3s ease;
    }

    .btn-view-atlet:hover i:last-child {
        transform: translateX(5px);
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
    .section-atlet {
        padding: 100px 0;
        background: #fff;
    }

    .section-pelatih {
        padding: 100px 0;
        background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);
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
        .hero {
            min-height: 350px;
        }

        .stats-badge {
            margin: 5px;
            padding: 8px 15px;
            font-size: 0.85rem;
        }

        .section-header h2 {
            font-size: 2rem;
        }

        .section-header p {
            font-size: 1rem;
        }

        .person-image-wrapper {
            height: 240px;
        }

        .person-name {
            font-size: 1.2rem;
            min-height: auto;
        }

        .person-card-body {
            padding: 25px;
        }

        .person-meta {
            gap: 10px;
        }

        .meta-item:not(:last-child)::after {
            right: -15px;
            height: 30px;
        }

        .section-atlet,
        .section-pelatih {
            padding: 60px 0;
        }
    }

    @media (max-width: 576px) {
        .hero {
            min-height: 300px;
        }

        .breadcrumb {
            flex-wrap: wrap;
            justify-content: center;
        }

        .person-image-wrapper {
            height: 220px;
        }

        .person-meta {
            flex-direction: column;
            gap: 15px;
        }

        .meta-item:not(:last-child)::after {
            display: none;
        }

        .stats-badge {
            display: block;
            margin: 8px 0;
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
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="text-white mb-4" data-aos="fade-up" style="font-size: 3rem; font-weight: 700; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">
                    {{ $cabor->nama_cabor }}
                </h1>
                <div class="mb-4" data-aos="fade-up" data-aos-delay="100">
                    <span class="stats-badge">
                        <i class="bi bi-trophy"></i>
                        <span>{{ $cabor->nomors_count }} Nomor</span>
                    </span>
                    <span class="stats-badge">
                        <i class="bi bi-people"></i>
                        <span>{{ $atlets->total() }} Atlet</span>
                    </span>
                    <span class="stats-badge">
                        <i class="bi bi-person-badge"></i>
                        <span>{{ $pelatihs->total() }} Pelatih</span>
                    </span>
                </div>
                <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}" class="text-white text-decoration-none">
                                <i class="bi bi-house-door me-1"></i> Home
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('cabor.index') }}" class="text-white text-decoration-none">
                                Cabor
                            </a>
                        </li>
                        <li class="breadcrumb-item active text-white" aria-current="page">
                            {{ Str::limit($cabor->nama_cabor, 30) }}
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<section class="section-atlet">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>Atlet {{ $cabor->nama_cabor }}</h2>
            <p>Daftar atlet berprestasi yang terdaftar di cabang olahraga ini</p>
        </div>

        @if($atlets->count() > 0)
            <div class="row g-4" data-aos="fade-up" data-aos-delay="200">
                @foreach($atlets as $index => $atlet)
                <div class="col-sm-6 col-lg-4 col-xl-3" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                    <div class="person-card">
                        <div class="person-image-wrapper">
                            @if($atlet->foto)
                                <img src="{{ asset('storage/' . $atlet->foto) }}" 
                                     alt="{{ $atlet->nama_lengkap }}" 
                                     class="person-image">
                            @else
                                <div class="person-placeholder">
                                    <i class="bi bi-person-circle"></i>
                                </div>
                            @endif
                        </div>
                        <div class="person-card-body">
                            <h5 class="person-name">
                                {{ Str::limit($atlet->nama_lengkap, 25) }}
                            </h5>
                            <div class="person-meta">
                                @if($atlet->gender)
                                <div class="meta-item">
                                    <i class="bi bi-gender-{{ $atlet->gender == 'laki-laki' ? 'male' : 'female' }}"></i>
                                    <span>{{ ucfirst($atlet->gender) }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center">
                {{ $atlets->links() }}
            </div>
        @else
            <div class="empty-state" data-aos="fade-up">
                <div class="empty-state-icon">
                    <i class="bi bi-people"></i>
                </div>
                <h4>Belum Ada Data Atlet</h4>
                <p>Saat ini belum ada atlet yang terdaftar di cabang olahraga ini</p>
            </div>
        @endif
    </div>
</section>
<section class="section-pelatih">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>Pelatih {{ $cabor->nama_cabor }}</h2>
            <p>Tenaga pelatih profesional yang menangani pembinaan cabang olahraga ini</p>
        </div>

        @if($pelatihs->count() > 0)
            <div class="row g-4" data-aos="fade-up" data-aos-delay="200">
                @foreach($pelatihs as $index => $pelatih)
                <div class="col-sm-6 col-lg-4 col-xl-3" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                    <div class="person-card">
                        <div class="person-image-wrapper">
                            @if($pelatih->foto)
                                <img src="{{ $pelatih->foto_url }}" 
                                     alt="{{ $pelatih->nama_lengkap }}" 
                                     class="person-image">
                            @else
                                <div class="person-placeholder">
                                    <i class="bi bi-person-circle"></i>
                                </div>
                            @endif
                        </div>
                        <div class="person-card-body">
                            <h5 class="person-name">
                                {{ Str::limit($pelatih->nama_lengkap, 25) }}
                            </h5>
                            <div class="person-meta">
                                <div class="meta-item">
                                    <i class="bi bi-mortarboard"></i>
                                    <span>{{ $pelatih->pendidikan_terakhir ?? '-' }}</span>
                                </div>
                            </div>
                            <a href="{{ route('pelatih.atlet', $pelatih->id) }}" class="btn-view-atlet">
                                <i class="bi bi-eye-fill"></i>
                                <span>Lihat Atlet</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center">
                {{ $pelatihs->links() }}
            </div>
        @else
            <div class="empty-state" data-aos="fade-up">
                <div class="empty-state-icon">
                    <i class="bi bi-person-badge"></i>
                </div>
                <h4>Belum Ada Data Pelatih</h4>
                <p>Saat ini belum ada pelatih yang terdaftar di cabang olahraga ini</p>
            </div>
        @endif
    </div>
</section>

@endsection