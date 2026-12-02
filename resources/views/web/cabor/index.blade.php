{{-- resources/views/web/cabor/index.blade.php --}}
@extends('layouts.web')
@section('title', 'Cabang Olahraga')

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
        padding: 40px 0;
        background: linear-gradient(180deg, #f8f9fa, #ffffff);
        border-bottom: 2px solid #e8e8e8;
    }

    .search-wrapper {
        max-width: 900px;
        margin: 0 auto;
        position: relative;
    }

    .search-input {
        border: 2px solid #e0e0e0;
        border-radius: 50px;
        padding: 18px 30px;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .search-input:focus {
        border-color: #0066cc;
        box-shadow: 0 8px 25px rgba(0, 102, 204, 0.15);
        outline: none;
    }

    .btn-search {
        background: linear-gradient(135deg, #0066cc, #0099ff);
        color: #fff;
        border: none;
        padding: 18px 40px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 102, 204, 0.2);
        display: flex;
        align-items: center;
        gap: 10px;
        justify-content: center;
    }

    .btn-search:hover {
        background: linear-gradient(135deg, #0052a3, #0077cc);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 102, 204, 0.4);
    }
    .cabor-section {
        padding: 100px 0;
        background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 50%, #f8f9fa 100%);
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
    .cabor-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #e8e8e8;
        height: 100%;
        position: relative;
    }

    .cabor-card::before {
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

    .cabor-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 25px 50px rgba(0, 102, 204, 0.2);
        border-color: #0066cc;
    }

    .cabor-card:hover::before {
        transform: scaleX(1);
    }
    .cabor-image-wrapper {
        position: relative;
        overflow: hidden;
        height: 280px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .cabor-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .cabor-card:hover .cabor-img {
        transform: scale(1.1) rotate(2deg);
    }

    .cabor-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .cabor-placeholder i {
        font-size: 5rem;
        color: rgba(255, 255, 255, 0.7);
        transition: all 0.3s ease;
    }

    .cabor-card:hover .cabor-placeholder i {
        transform: scale(1.1) rotate(10deg);
    }
    .nomor-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 10px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        background: rgba(40, 167, 69, 0.95);
        color: #fff;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255,255,255,0.3);
        display: flex;
        align-items: center;
        gap: 8px;
        z-index: 2;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .cabor-card-body {
        padding: 30px;
        display: flex;
        flex-direction: column;
    }

    .cabor-name {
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
    .cabor-stats {
        display: flex;
        justify-content: space-around;
        padding: 20px 0;
        margin-bottom: 20px;
        border-top: 2px solid #f0f0f0;
        border-bottom: 2px solid #f0f0f0;
    }

    .stat-item {
        text-align: center;
        position: relative;
    }

    .stat-item:not(:last-child)::after {
        content: '';
        position: absolute;
        right: -20px;
        top: 50%;
        transform: translateY(-50%);
        width: 2px;
        height: 40px;
        background: #e0e0e0;
    }

    .stat-number {
        font-size: 1.8rem;
        font-weight: 700;
        color: #0066cc;
        display: block;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 0.85rem;
        color: #666;
        font-weight: 600;
    }
    .card-footer-actions {
        margin-top: auto;
    }

    .btn-view-detail {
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
    }

    .btn-view-detail:hover {
        background: linear-gradient(135deg, #0052a3, #0077cc);
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 102, 204, 0.4);
    }

    .btn-view-detail i {
        transition: transform 0.3s ease;
    }

    .btn-view-detail:hover i:last-child {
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
        margin: 0 auto 20px;
    }

    .btn-reset-search {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #0066cc, #0099ff);
        color: #fff;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 102, 204, 0.2);
    }

    .btn-reset-search:hover {
        background: linear-gradient(135deg, #0052a3, #0077cc);
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 102, 204, 0.4);
    }
    .statistics-section {
        padding: 80px 0;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    }

    .stats-card {
        background: #fff;
        padding: 40px 30px;
        border-radius: 20px;
        text-align: center;
        transition: all 0.4s ease;
        border: 2px solid #e8e8e8;
        height: 100%;
    }

    .stats-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 102, 204, 0.15);
        border-color: #0066cc;
    }

    .stats-card i {
        font-size: 3.5rem;
        margin-bottom: 20px;
        transition: transform 0.3s ease;
    }

    .stats-card:hover i {
        transform: scale(1.1) rotate(5deg);
    }

    .stats-card h3 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 10px;
    }

    .stats-card p {
        color: #666;
        font-weight: 600;
        font-size: 1rem;
        margin: 0;
    }
    .cta-section {
        position: relative;
        padding: 100px 0;
        overflow: hidden;
    }

    .cta-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: 0;
    }

    .cta-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(0, 51, 102, 0.95), rgba(0, 102, 204, 0.9));
        z-index: 0;
    }

    .cta-content {
        position: relative;
        z-index: 1;
        text-align: center;
        color: #fff;
    }

    .cta-content h3 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .cta-content p {
        font-size: 1.2rem;
        margin-bottom: 40px;
        opacity: 0.95;
    }

    .btn-cta {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #fff;
        color: #0066cc;
        padding: 18px 45px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.1rem;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    }

    .btn-cta:hover {
        background: #f8f9fa;
        color: #0052a3;
        transform: translateY(-5px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.4);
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

        .filter-section {
            padding: 30px 0;
        }

        .search-input,
        .btn-search {
            padding: 15px 25px;
            font-size: 0.95rem;
        }

        .cabor-image-wrapper {
            height: 240px;
        }

        .cabor-name {
            font-size: 1.2rem;
            min-height: auto;
        }

        .cabor-card-body {
            padding: 25px;
        }

        .cabor-section {
            padding: 60px 0;
        }

        .statistics-section {
            padding: 60px 0;
        }

        .stats-card {
            padding: 30px 20px;
            margin-bottom: 20px;
        }

        .stats-card h3 {
            font-size: 2rem;
        }

        .cta-section {
            padding: 80px 0;
        }

        .cta-content h3 {
            font-size: 2rem;
        }

        .cta-content p {
            font-size: 1rem;
        }
    }

    @media (max-width: 576px) {
        .cabor-image-wrapper {
            height: 220px;
        }

        .nomor-badge {
            padding: 8px 15px;
            font-size: 0.8rem;
        }

        .stat-number {
            font-size: 1.5rem;
        }

        .stat-label {
            font-size: 0.75rem;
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
                <h2 data-aos="fade-up">Cabang Olahraga</h2>
                <p data-aos="fade-up" data-aos-delay="100">Berbagai cabang olahraga yang dikelola untuk menghasilkan atlet-atlet berprestasi Indonesia</p>
            </div>
        </div>
    </div>
</section>
<section class="filter-section">
    <div class="container">
        <div class="search-wrapper" data-aos="fade-up">
            <form action="{{ route('cabor.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-9">
                        <input type="text" 
                               name="search" 
                               class="form-control search-input" 
                               placeholder="🔍 Cari nama cabang olahraga..." 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn-search w-100">
                            <i class="bi bi-search"></i>
                            <span>Cari</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<section class="cabor-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>Daftar Cabang Olahraga</h2>
            <p>Berbagai cabang olahraga yang dikelola untuk prestasi Indonesia</p>
        </div>
        @if($cabors->count() > 0)
            <div class="row g-4">
                @foreach($cabors as $index => $cabor)
                    <div class="col-sm-6 col-lg-4 col-xl-3" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                        <div class="cabor-card">
                            <div class="cabor-image-wrapper">
                                @if($cabor->gambar)
                                    <img src="{{ asset('storage/' . $cabor->gambar) }}" 
                                         class="cabor-img" 
                                         alt="{{ $cabor->nama_cabor }}">
                                @else
                                    <div class="cabor-placeholder">
                                        <i class="bi bi-trophy-fill"></i>
                                    </div>
                                @endif
                                <span class="nomor-badge">
                                    <i class="bi bi-list-check"></i>
                                    {{ $cabor->nomors_count ?? 0 }} Nomor
                                </span>
                            </div>
                            <div class="cabor-card-body">
                                <h5 class="cabor-name">
                                    {{ $cabor->nama_cabor }}
                                </h5>
                                <div class="cabor-stats">
                                    <div class="stat-item">
                                        <span class="stat-number">{{ $cabor->nomors_count ?? 0 }}</span>
                                        <span class="stat-label">Nomor</span>
                                    </div>
                                    <div class="stat-item">
                                        {{-- PERBAIKAN: Gunakan fungsi relasi Eloquent untuk memanggil Atlets --}}
                                        <span class="stat-number">{{ $cabor->atlets()->count() }}</span>
                                        <span class="stat-label">Atlet</span>
                                    </div>
                                </div>
                                <div class="card-footer-actions">
                                    <a href="{{ route('cabor.show', $cabor->id) }}" 
                                       class="btn-view-detail">
                                        <i class="bi bi-eye-fill"></i>
                                        <span>Lihat Detail</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($cabors->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $cabors->appends(request()->query())->links() }}
                </div>
            @endif
        @else
            <div class="empty-state" data-aos="fade-up">
                <div class="empty-state-icon">
                    <i class="bi bi-trophy"></i>
                </div>
                <h4>
                    @if(request('search'))
                        Tidak Ditemukan
                    @else
                        Belum Ada Data
                    @endif
                </h4>
                <p>
                    @if(request('search'))
                        Tidak ada cabang olahraga yang sesuai dengan pencarian "{{ request('search') }}"
                    @else
                        Data cabang olahraga akan ditampilkan di sini setelah ditambahkan oleh administrator
                    @endif
                </p>
                @if(request('search'))
                    <a href="{{ route('cabor.index') }}" class="btn-reset-search">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        <span>Reset Pencarian</span>
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>
<section class="statistics-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="stats-card">
                    <i class="bi bi-trophy-fill" style="color: #ffc107;"></i>
                    <h3>{{ $totalCabor }}</h3>
                    <p>Cabang Olahraga</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="stats-card">
                    <i class="bi bi-list-check" style="color: #0066cc;"></i>
                    <h3>{{ $totalNomor }}</h3>
                    <p>Total Nomor</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="stats-card">
                    <i class="bi bi-people-fill" style="color: #0066cc;"></i>
                    <h3>{{ $totalAtlet }}</h3>
                    <p>Total Atlet</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="stats-card">
                    <i class="bi bi-person-badge-fill" style="color: #28a745;"></i>
                    <h3>{{ $totalPelatih }}</h3>
                    <p>Total Pelatih</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="cta-section">
    <img src="{{ asset('web/assets/img/cta-bg.jpg') }}" alt="" class="cta-bg">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="cta-content" data-aos="zoom-in" data-aos-delay="100">
                    <h3>Bergabunglah dengan Cabang Olahraga Pilihan Anda</h3>
                    <p>Raih prestasi terbaik bersama cabang olahraga yang tepat untuk potensi Anda</p>
                    <a href="{{ url('/') }}" class="btn-cta">
                        <i class="bi bi-house-fill"></i>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection