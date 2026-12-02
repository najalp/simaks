{{-- resources/views/web/atlet/index.blade.php --}}
@extends('layouts.web')
@section('title', 'Daftar Atlet')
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
    .filter-section {
        background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%);
        padding: 40px 0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        position: relative;
        z-index: 10;
    }

    .filter-card {
        background: #fff;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border: 1px solid #e8e8e8;
    }

    .filter-card .form-control,
    .filter-card .form-select {
        border: 2px solid #e8e8e8;
        border-radius: 12px;
        padding: 14px 20px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }

    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        border-color: #0066cc;
        box-shadow: 0 0 0 0.2rem rgba(0, 102, 204, 0.15);
        background: #fff;
    }

    .btn-search {
        background: linear-gradient(135deg, #0066cc, #0099ff);
        border: none;
        color: #fff;
        padding: 14px 30px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 102, 204, 0.3);
    }

    .btn-search:hover {
        background: linear-gradient(135deg, #0052a3, #0077cc);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 102, 204, 0.4);
        color: #fff;
    }

    .btn-search i {
        margin-right: 8px;
    }
    .section-title-custom {
        text-align: center;
        margin-bottom: 60px;
        position: relative;
    }

    .section-title-custom h2 {
        font-size: 2.8rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 15px;
        position: relative;
        display: inline-block;
    }

    .section-title-custom h2::after {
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

    .section-title-custom p {
        font-size: 1.1rem;
        color: #666;
        margin-top: 25px;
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
    }

    .atlet-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .atlet-card:hover .atlet-image {
        transform: scale(1.1);
    }

    .atlet-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .atlet-placeholder.putra {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .atlet-placeholder.putri {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .atlet-placeholder i {
        font-size: 6rem;
        color: rgba(255,255,255,0.4);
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
        padding: 30px;
    }

    .atlet-name {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 20px;
        line-height: 1.4;
        min-height: 70px;
        display: flex;
        align-items: center;
    }

    .atlet-info {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
    }

    .info-item {
        display: flex;
        align-items: start;
        gap: 12px;
    }

    .info-item i {
        font-size: 1.3rem;
        color: #0066cc;
        margin-top: 2px;
    }

    .info-content small {
        display: block;
        color: #999;
        font-size: 0.8rem;
        margin-bottom: 3px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-content strong {
        color: #1a1a1a;
        font-size: 1rem;
    }
    .stats-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        padding: 80px 0;
    }

    .stats-card {
        background: #fff;
        padding: 40px 30px;
        border-radius: 20px;
        text-align: center;
        transition: all 0.4s ease;
        border: 2px solid #f0f0f0;
        position: relative;
        overflow: hidden;
    }

    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #0066cc, #0099ff);
        transform: scaleX(0);
        transition: transform 0.4s ease;
    }

    .stats-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        border-color: #0066cc;
    }

    .stats-card:hover::before {
        transform: scaleX(1);
    }

    .stats-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        font-size: 2.5rem;
        transition: all 0.3s ease;
    }

    .stats-icon.blue {
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        color: #0066cc;
    }

    .stats-icon.pink {
        background: linear-gradient(135deg, #fce4ec, #f8bbd0);
        color: #e91e63;
    }

    .stats-icon.yellow {
        background: linear-gradient(135deg, #fff3e0, #ffe0b2);
        color: #ff9800;
    }

    .stats-card:hover .stats-icon {
        transform: scale(1.1) rotate(10deg);
    }

    .stats-card h3 {
        font-size: 3rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 15px 0 10px;
    }

    .stats-card p {
        color: #666;
        font-size: 1rem;
        font-weight: 600;
        margin: 0;
    }
    .cta-section {
        position: relative;
        padding: 100px 0;
        background: linear-gradient(135deg, #0066cc, #0099ff);
        overflow: hidden;
    }

    .cta-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
        opacity: 0.5;
    }

    .cta-content {
        position: relative;
        z-index: 1;
        text-align: center;
        color: #fff;
    }

    .cta-content h3 {
        font-size: 2.8rem;
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }

    .cta-content p {
        font-size: 1.2rem;
        margin-bottom: 30px;
        opacity: 0.95;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }

    .cta-btn {
        display: inline-block;
        background: #fff;
        color: #0066cc;
        padding: 18px 45px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.1rem;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .cta-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        color: #0066cc;
    }
    .empty-state {
        text-align: center;
        padding: 100px 20px;
        background: #f8f9fa;
        border-radius: 20px;
        margin: 40px 0;
    }

    .empty-state i {
        font-size: 6rem;
        color: #ddd;
        margin-bottom: 30px;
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
        margin-bottom: 25px;
    }

    .btn-reset {
        background: linear-gradient(135deg, #0066cc, #0099ff);
        color: #fff;
        border: none;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-reset:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,102,204,0.3);
        color: #fff;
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

        .filter-card {
            padding: 25px;
        }

        .section-title-custom h2 {
            font-size: 2rem;
        }

        .atlet-name {
            font-size: 1.1rem;
            min-height: auto;
        }

        .stats-card h3 {
            font-size: 2.5rem;
        }

        .cta-content h3 {
            font-size: 2rem;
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
                <h2 data-aos="fade-up">Atlet Indonesia</h2>
                <p data-aos="fade-up" data-aos-delay="100">Kenali para atlet terbaik Indonesia yang siap mengharumkan nama bangsa di kancah nasional dan internasional</p>
            </div>
        </div>
    </div>
</section>
<section class="filter-section">
    <div class="container">
        <div class="filter-card" data-aos="fade-up">
            <form action="{{ route('atlet.index') }}" method="GET" class="row g-4">
                <div class="col-md-3">
                    <label class="form-label fw-semibold mb-2">
                        <i class="bi bi-search me-2"></i>Cari Atlet
                    </label>
                    <input type="text" name="search" class="form-control" placeholder="Nama atlet..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold mb-2">
                        <i class="bi bi-gender-ambiguous me-2"></i>Gender
                    </label>
                    <select name="gender" class="form-select">
                        <option value="">Semua Gender</option>
                        <option value="putra" {{ request('gender') == 'putra' ? 'selected' : '' }}>Putra</option>
                        <option value="putri" {{ request('gender') == 'putri' ? 'selected' : '' }}>Putri</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold mb-2">
                        <i class="bi bi-trophy me-2"></i>Cabang Olahraga
                    </label>
                    <select name="cabor_id" class="form-select">
                        <option value="">Semua Cabang</option>
                        @foreach($cabors ?? [] as $cabor)
                            <option value="{{ $cabor->id }}" {{ request('cabor_id') == $cabor->id ? 'selected' : '' }}>
                                {{ $cabor->nama_cabor }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold mb-2 opacity-0">Action</label>
                    <button type="submit" class="btn btn-search w-100">
                        <i class="bi bi-search"></i> Cari Atlet
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
<section id="atlet-list" class="section" style="padding: 100px 0;">
    <div class="container">
        <div class="section-title-custom" data-aos="fade-up">
            <h2>Daftar Atlet</h2>
            <p>Para atlet terbaik yang siap berprestasi untuk Indonesia</p>
        </div>

        @if($atlets->count() > 0)
            <div class="row gy-4">
                @foreach($atlets as $index => $atlet)
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                    <div class="atlet-card">
                        <div class="atlet-image-wrapper">
                            @if($atlet->foto)
                                <img src="{{ asset('storage/' . $atlet->foto) }}" 
                                     class="atlet-image" 
                                     alt="{{ $atlet->nama_lengkap }}">
                            @else
                                <div class="atlet-placeholder {{ $atlet->gender }}">
                                    <i class="bi bi-person-circle"></i>
                                </div>
                            @endif
                            
                            <span class="gender-badge {{ $atlet->gender }}">
                                <i class="bi bi-gender-{{ $atlet->gender == 'putra' ? 'male' : 'female' }}"></i>
                                {{ ucfirst($atlet->gender) }}
                            </span>
                        </div>

                        <div class="atlet-card-body">
                            <h5 class="atlet-name">
                                {{ $atlet->nama_lengkap }}
                            </h5>

                            @if($atlet->cabors && $atlet->cabors->count() > 0)
                                <div class="atlet-info">
                                    <div class="info-item">
                                        <i class="bi bi-trophy-fill"></i>
                                        <div class="info-content">
                                            <small>Cabang Olahraga</small>
                                            {{-- Ambil nama cabor pertama yang diikuti atlet --}}
                                            <strong>{{ $atlet->cabors->first()->nama_cabor }}</strong>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="atlet-info">
                                    <div class="info-item">
                                        <i class="bi bi-trophy-fill text-muted"></i>
                                        <div class="info-content">
                                            <small>Cabang Olahraga</small>
                                            <strong class="text-muted fst-italic">Belum ada Cabor</strong>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                             <a href="{{ route('atlet.show', $atlet->id) }}" class="btn btn-detail w-100">
                                <i class="bi bi-eye me-2"></i>Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center">
                {{ $atlets->appends(request()->query())->links() }}
            </div>
        @else
            <div class="empty-state" data-aos="fade-up">
                <i class="bi bi-person-x"></i>
                <h4>Belum Ada Data Atlet</h4>
                <p>
                    @if(request('search') || request('gender') || request('cabor_id'))
                        Tidak ada atlet yang sesuai dengan filter pencarian Anda.
                        <br>
                        <a href="{{ route('atlet.index') }}" class="btn btn-reset mt-3">
                            <i class="bi bi-arrow-clockwise me-2"></i>Reset Filter
                        </a>
                    @else
                        Data atlet akan ditampilkan di sini setelah ditambahkan oleh admin
                    @endif
                </p>
            </div>
        @endif
    </div>
</section>
<section class="stats-section">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="stats-card">
                    <div class="stats-icon blue">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h3>{{ $totalAtlet ?? 0 }}</h3>
                    <p>Total Atlet</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="stats-card">
                    <div class="stats-icon blue">
                        <i class="bi bi-gender-male"></i>
                    </div>
                    <h3>{{ $totalPutra ?? 0 }}</h3>
                    <p>Atlet Putra</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="stats-card">
                    <div class="stats-icon pink">
                        <i class="bi bi-gender-female"></i>
                    </div>
                    <h3>{{ $totalPutri ?? 0 }}</h3>
                    <p>Atlet Putri</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="stats-card">
                    <div class="stats-icon yellow">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                    <h3>{{ $totalCabor ?? 0 }}</h3>
                    <p>Cabang Olahraga</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="cta-section">
    <div class="container">
        <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
            <div class="col-xl-10">
                <div class="cta-content">
                    <h3>Dukung Atlet Indonesia</h3>
                    <p>Mari bersama-sama mendukung para atlet Indonesia untuk meraih prestasi terbaik di kancah nasional dan internasional</p>
                    <a class="cta-btn" href="{{ url('/') }}">
                        <i class="bi bi-house-door me-2"></i>Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection