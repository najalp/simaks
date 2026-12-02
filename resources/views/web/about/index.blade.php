{{-- resources/views/web/about/index.blade.php --}}
@extends('layouts.web')
@section('title', 'Tentang Kami')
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
    .stats-card {
        background: #fff;
        padding: 40px 30px;
        border-radius: 20px;
        text-align: center;
        transition: all 0.4s ease;
        border: 2px solid #f0f0f0;
        position: relative;
        overflow: hidden;
        height: 100%;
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
    .vision-mission-card {
        background: #fff;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border: 1px solid #e8e8e8;
        height: 100%;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .vision-mission-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, #0066cc, #0099ff);
        transform: scaleX(0);
        transition: transform 0.4s ease;
    }

    .vision-mission-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 50px rgba(0, 102, 204, 0.15);
        border-color: #0066cc;
    }

    .vision-mission-card:hover::before {
        transform: scaleX(1);
    }

    .card-icon-wrapper {
        display: flex;
        align-items: center;
        margin-bottom: 25px;
    }

    .card-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }

    .card-icon i {
        font-size: 1.8rem;
        color: #0066cc;
    }

    .card-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0;
    }

    .card-content {
        font-size: 1.05rem;
        color: #666;
        line-height: 1.8;
    }

    .card-content ul {
        list-style: none;
        padding: 0;
        margin: 20px 0 0 0;
    }

    .card-content ul li {
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: start;
    }

    .card-content ul li:last-child {
        border-bottom: none;
    }

    .card-content ul li i {
        color: #0066cc;
        margin-right: 12px;
        margin-top: 3px;
        font-size: 1.2rem;
    }
    .value-card {
        background: #fff;
        border-radius: 15px;
        padding: 35px 30px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        border: 1px solid #e8e8e8;
        height: 100%;
        transition: all 0.3s ease;
    }

    .value-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0, 102, 204, 0.15);
        border-color: #0066cc;
    }

    .value-card h5 {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 15px;
    }

    .value-card p {
        color: #666;
        line-height: 1.7;
        margin: 0;
    }
    .about-content {
        background: #fff;
        border-radius: 20px;
        padding: 50px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border: 1px solid #e8e8e8;
        margin-bottom: 40px;
    }

    .about-content h3 {
        font-size: 2rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 20px;
    }

    .about-content p {
        font-size: 1.05rem;
        color: #666;
        line-height: 1.9;
        margin-bottom: 20px;
        text-align: justify;
    }
    .program-card {
        background: #fff;
        border-radius: 15px;
        padding: 30px 25px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        border: 1px solid #e8e8e8;
        height: 100%;
        transition: all 0.3s ease;
    }

    .program-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0, 102, 204, 0.15);
        border-color: #0066cc;
    }

    .program-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }

    .program-icon i {
        font-size: 1.8rem;
        color: #0066cc;
    }

    .program-card h5 {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 12px;
    }

    .program-card p {
        color: #666;
        line-height: 1.7;
        margin: 0;
        font-size: 0.95rem;
    }
    .cabor-unggulan-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border-radius: 15px;
        padding: 30px;
        border-left: 4px solid #0066cc;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        height: 100%;
    }

    .cabor-unggulan-card:hover {
        transform: translateX(10px);
        box-shadow: 0 10px 30px rgba(0, 102, 204, 0.15);
    }

    .cabor-unggulan-card h5 {
        font-size: 1.3rem;
        font-weight: 700;
        color: #0066cc;
        margin-bottom: 12px;
    }

    .cabor-unggulan-card p {
        color: #666;
        line-height: 1.7;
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

    @media (max-width: 768px) {
        .hero h2 {
            font-size: 2.5rem;
        }

        .hero p {
            font-size: 1rem;
        }

        .section-title-custom h2 {
            font-size: 2rem;
        }

        .stats-card h3 {
            font-size: 2.5rem;
        }

        .cta-content h3 {
            font-size: 2rem;
        }

        .about-content {
            padding: 30px 20px;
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
                <h2 data-aos="fade-up">Tentang Kami</h2>
                <p data-aos="fade-up" data-aos-delay="100">Membangun generasi atlet berprestasi dari Bumi Lambung Mangkurat - Kalimantan Selatan</p>
            </div>
        </div>
    </div>
</section>
<section class="section" style="padding: 80px 0; background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="stats-card">
                    <div class="stats-icon blue">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h3>{{ $stats['total_athletes'] ?? 0 }}</h3>
                    <p>Atlet Terdaftar</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="stats-card">
                    <div class="stats-icon blue">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                    <h3>{{ $stats['total_sport_branches'] ?? 0 }}</h3>
                    <p>Cabang Olahraga</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="stats-card">
                    <div class="stats-icon blue">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>
                    <h3>{{ $stats['total_coaches'] ?? 0 }}</h3>
                    <p>Pelatih Bersertifikat</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="stats-card">
                    <div class="stats-icon blue">
                        <i class="bi bi-calendar-event-fill"></i>
                    </div>
                    <h3>{{ $stats['total_events'] ?? 0 }}</h3>
                    <p>Event Terselengara</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section" style="padding: 100px 0;">
    <div class="container">
        <div class="section-title-custom" data-aos="fade-up">
            <h2>Visi & Misi</h2>
            <p>Komitmen kami untuk memajukan olahraga Kalimantan Selatan</p>
        </div>

        <div class="row gy-4">
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="vision-mission-card">
                    <div class="card-icon-wrapper">
                        <div class="card-icon">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <h3 class="card-title">Visi</h3>
                    </div>
                    <div class="card-content">
                        <p>{{ $vision }}</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                <div class="vision-mission-card">
                    <div class="card-icon-wrapper">
                        <div class="card-icon">
                            <i class="bi bi-heart-fill"></i>
                        </div>
                        <h3 class="card-title">Misi</h3>
                    </div>
                    <div class="card-content">
                        <ul>
                            @foreach($missions as $mission)
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>{{ $mission }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section" style="padding: 100px 0; background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%);">
    <div class="container">
        <div class="section-title-custom" data-aos="fade-up">
            <h2>Nilai-Nilai Kami</h2>
            <p>Prinsip yang menjadi landasan pengembangan olahraga Kalimantan Selatan</p>
        </div>

        <div class="row gy-4">
            @foreach($values as $index => $value)
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                <div class="value-card">
                    <h5>{{ $value['title'] }}</h5>
                    <p>{{ $value['description'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<section class="section" style="padding: 100px 0;">
    <div class="container">
        <div class="section-title-custom" data-aos="fade-up">
            <h2>Sejarah & Perjalanan</h2>
            <p>Perjalanan panjang olahraga Kalimantan Selatan menuju prestasi gemilang</p>
        </div>

        @foreach($histories as $index => $history)
        <div class="about-content" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
            <h3>{{ $history['title'] }}</h3>
            <p>{{ $history['content'] }}</p>
        </div>
        @endforeach
    </div>
</section>
<section class="section" style="padding: 100px 0; background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);">
    <div class="container">
        <div class="section-title-custom" data-aos="fade-up">
            <h2>Program Unggulan</h2>
            <p>Program-program strategis untuk meningkatkan prestasi olahraga Kalimantan Selatan</p>
        </div>

        <div class="row gy-4">
            @foreach($programs as $index => $program)
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                <div class="program-card">
                    <div class="program-icon">
                        <i class="{{ $program['icon'] }}"></i>
                    </div>
                    <h5>{{ $program['title'] }}</h5>
                    <p>{{ $program['description'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<section class="section" style="padding: 100px 0;">
    <div class="container">
        <div class="section-title-custom" data-aos="fade-up">
            <h2>Cabang Olahraga Unggulan</h2>
            <p>Cabor-cabor yang menjadi kebanggaan Kalimantan Selatan</p>
        </div>

        <div class="row gy-4">
            @foreach($caborUnggulan as $index => $cabor)
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                <div class="cabor-unggulan-card">
                    <h5>{{ $cabor['name'] }}</h5>
                    <p>{{ $cabor['achievement'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<section class="cta-section">
    <div class="container">
        <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
            <div class="col-xl-10">
                <div class="cta-content">
                    <h3>Mari Bergabung Bersama Kami</h3>
                    <p>Jadilah bagian dari perjalanan prestasi olahraga Kalimantan Selatan. Bersama kita wujudkan mimpi menjadi juara!</p>
                    <a class="cta-btn" href="{{ url('/') }}">
                        <i class="bi bi-house-door me-2"></i>Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection