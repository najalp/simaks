{{-- resources/views/web/pelatih/index.blade.php --}}
@extends('layouts.web')
@section('title', 'Daftar Pelatih')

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
    .pelatih-section {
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
    .pelatih-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #e8e8e8;
        height: 100%;
        position: relative;
    }

    .pelatih-card::before {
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

    .pelatih-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 25px 50px rgba(0, 102, 204, 0.2);
        border-color: #0066cc;
    }

    .pelatih-card:hover::before {
        transform: scaleX(1);
    }
    .pelatih-image-wrapper {
        position: relative;
        overflow: hidden;
        height: 320px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .pelatih-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .pelatih-card:hover .pelatih-img {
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

    .gender-badge.male {
        background: rgba(65, 84, 241, 0.9);
        color: #fff;
    }

    .gender-badge.female {
        background: rgba(233, 30, 99, 0.9);
        color: #fff;
    }
    .pelatih-card-body {
        padding: 30px;
        display: flex;
        flex-direction: column;
        min-height: 220px;
    }

    .pelatih-name {
        font-size: 1.35rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 20px;
        line-height: 1.4;
        min-height: 70px;
        display: flex;
        align-items: center;
    }
    .cabor-badge-container {
        margin-bottom: 25px;
    }

    .cabor-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
        color: #2e7d32;
        padding: 12px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        border: 2px solid #81c784;
        transition: all 0.3s ease;
    }

    .cabor-badge i {
        font-size: 1.1rem;
    }

    .pelatih-card:hover .cabor-badge {
        background: linear-gradient(135deg, #c8e6c9, #a5d6a7);
        transform: translateX(5px);
    }
    .card-footer-actions {
        margin-top: auto;
        padding-top: 20px;
        border-top: 2px solid #f0f0f0;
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
    }

    .btn-view-atlet:hover {
        background: linear-gradient(135deg, #0052a3, #0077cc);
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 102, 204, 0.4);
    }

    .btn-view-atlet i {
        font-size: 1.1rem;
        transition: transform 0.3s ease;
    }

    .btn-view-atlet:hover i {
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
    .stats-info {
        background: linear-gradient(135deg, #0066cc, #0099ff);
        color: #fff;
        padding: 40px;
        border-radius: 20px;
        margin-bottom: 50px;
        box-shadow: 0 10px 30px rgba(0, 102, 204, 0.2);
    }

    .stats-info h3 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .stats-info p {
        font-size: 1.1rem;
        opacity: 0.95;
        margin: 0;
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

        .pelatih-image-wrapper {
            height: 250px;
        }

        .pelatih-name {
            font-size: 1.1rem;
            min-height: auto;
        }

        .pelatih-card-body {
            padding: 25px;
            min-height: auto;
        }

        .pelatih-section {
            padding: 60px 0;
        }
    }

    @media (max-width: 576px) {
        .pelatih-image-wrapper {
            height: 220px;
        }

        .gender-badge {
            padding: 8px 15px;
            font-size: 0.8rem;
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
                <h2 data-aos="fade-up">Daftar Pelatih</h2>
                <p data-aos="fade-up" data-aos-delay="100">Temui para pelatih profesional dan berpengalaman dari berbagai cabang olahraga Indonesia</p>
            </div>
        </div>
    </div>
</section>

<section class="pelatih-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>Para Pelatih Terbaik</h2>
            <p>Pembina dan mentor yang berdedikasi untuk mengembangkan atlet-atlet berprestasi</p>
        </div>
        @if($pelatihs->total() > 0)
            <div class="stats-info text-center" data-aos="fade-up" data-aos-delay="100">
                <h3>{{ $pelatihs->total() }}</h3>
                <p>Pelatih Profesional Terdaftar</p>
            </div>
        @endif

        <div class="row g-4">
            @forelse($pelatihs as $pelatih)
                <div class="col-sm-6 col-lg-4 col-xl-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="pelatih-card">
                        <div class="pelatih-image-wrapper">
                            <img src="{{ $pelatih->foto_url }}" 
                                 class="pelatih-img" 
                                 alt="{{ $pelatih->nama_lengkap }}">
                            <span class="gender-badge {{ $pelatih->gender === 'laki-laki' ? 'male' : 'female' }}">
                                <i class="bi bi-gender-{{ $pelatih->gender === 'laki-laki' ? 'male' : 'female' }}"></i>
                                {{ ucfirst($pelatih->gender) }}
                            </span>
                        </div>
                        <div class="pelatih-card-body">
                            <h5 class="pelatih-name">
                                {{ $pelatih->nama_lengkap }}
                            </h5>
                            <div class="cabor-badge-container">
                                <span class="cabor-badge">
                                    <i class="bi bi-trophy-fill"></i>
                                    <span>{{ $pelatih->cabor_label }}</span>
                                </span>
                            </div>
                            <div class="card-footer-actions">
                                <a href="{{ route('pelatih.atlet', $pelatih->id) }}" 
                                   class="btn-view-atlet">
                                    <i class="bi bi-people-fill"></i>
                                    <span>Lihat Atlet</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state" data-aos="fade-up">
                        <div class="empty-state-icon">
                            <i class="bi bi-person-x"></i>
                        </div>
                        <h4>Belum Ada Data Pelatih</h4>
                        <p>Saat ini belum ada pelatih yang terdaftar dalam sistem. Data akan ditampilkan setelah pelatih ditambahkan oleh administrator.</p>
                    </div>
                </div>
            @endforelse
        </div>
        @if($pelatihs->hasPages())
            <div class="d-flex justify-content-center">
                {{ $pelatihs->links() }}
            </div>
        @endif
    </div>
</section>

@endsection