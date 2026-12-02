{{-- resources/views/web/events/index.blade.php --}}
@extends('layouts.web')
@section('title', 'Event Kejuaraan')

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
    .event-section {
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
    .event-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #e8e8e8;
        height: 100%;
        position: relative;
    }

    .event-card::before {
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

    .event-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 25px 50px rgba(0, 102, 204, 0.2);
        border-color: #0066cc;
    }

    .event-card:hover::before {
        transform: scaleX(1);
    }
    .event-image-wrapper {
        position: relative;
        overflow: hidden;
        height: 280px;
        background: linear-gradient(135deg, #0066cc 0%, #0099ff 100%);
    }

    .event-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .event-card:hover .event-img {
        transform: scale(1.1) rotate(2deg);
    }

    .event-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        background: linear-gradient(135deg, #0066cc 0%, #0099ff 100%);
    }

    .event-placeholder i {
        font-size: 5rem;
        color: rgba(255, 255, 255, 0.7);
        transition: all 0.3s ease;
    }

    .event-card:hover .event-placeholder i {
        transform: scale(1.1) rotate(10deg);
    }
    .status-badge {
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

    .status-badge.upcoming {
        background: rgba(59, 130, 246, 0.95);
        color: #fff;
    }

    .status-badge.ongoing {
        background: rgba(34, 197, 94, 0.95);
        color: #fff;
    }

    .status-badge.finished {
        background: rgba(107, 114, 128, 0.95);
        color: #fff;
    }
    .date-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: rgba(0, 0, 0, 0.75);
        color: #fff;
        padding: 10px 15px;
        border-radius: 12px;
        font-size: 0.85rem;
        font-weight: 600;
        backdrop-filter: blur(10px);
        z-index: 2;
    }
    .event-card-body {
        padding: 30px;
        display: flex;
        flex-direction: column;
    }

    .event-name {
        font-size: 1.35rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 15px;
        line-height: 1.4;
        min-height: 70px;
        display: flex;
        align-items: center;
    }

    .event-type {
        display: inline-block;
        padding: 6px 16px;
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        color: #374151;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 20px;
    }
    .event-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        padding: 20px 0;
        margin-bottom: 20px;
        border-top: 2px solid #f0f0f0;
        border-bottom: 2px solid #f0f0f0;
    }

    .stat-item {
        text-align: center;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .stat-item:hover {
        background: #e9ecef;
        transform: translateY(-2px);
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
        margin-top: auto;
    }

    .btn-view-detail:hover {
        background: linear-gradient(135deg, #0052a3, #0077cc);
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 102, 204, 0.4);
    }

    .btn-view-detail i:last-child {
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

        .section-header h2 {
            font-size: 2rem;
        }

        .event-image-wrapper {
            height: 240px;
        }

        .event-name {
            font-size: 1.2rem;
            min-height: auto;
        }

        .event-stats {
            gap: 10px;
        }

        .stat-number {
            font-size: 1.5rem;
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
                <h2 data-aos="fade-up">Event Kejuaraan</h2>
                <p data-aos="fade-up" data-aos-delay="100">Daftar seluruh event dan kejuaraan olahraga yang diikuti oleh atlet-atlet terbaik Indonesia</p>
            </div>
        </div>
    </div>
</section>
<section class="filter-section">
    <div class="container">
        <div class="search-wrapper" data-aos="fade-up">
            <form action="{{ route('events.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-9">
                        <input type="text" 
                               name="search" 
                               class="form-control search-input" 
                               placeholder="🔍 Cari nama event kejuaraan..." 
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
<section class="event-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>Daftar Event Kejuaraan</h2>
            <p>Event dan kompetisi olahraga yang diikuti untuk meraih prestasi terbaik</p>
        </div>
        @if($events->count() > 0)
            <div class="row g-4">
                @foreach($events as $index => $event)
                    @php
                        // Tentukan status event
                        $today = now();
                        $start = \Carbon\Carbon::parse($event->tanggal_mulai);
                        $end = \Carbon\Carbon::parse($event->tanggal_selesai);
                        
                        if ($today->lt($start)) {
                            $status = 'upcoming';
                            $statusText = 'Akan Datang';
                            $statusIcon = 'bi-calendar-event';
                        } elseif ($today->between($start, $end)) {
                            $status = 'ongoing';
                            $statusText = 'Berlangsung';
                            $statusIcon = 'bi-lightning-charge-fill';
                        } else {
                            $status = 'finished';
                            $statusText = 'Selesai';
                            $statusIcon = 'bi-check-circle-fill';
                        }
                    @endphp

                    <div class="col-sm-6 col-lg-4 col-xl-3" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                        <div class="event-card">
                            <div class="event-image-wrapper">
                                @if($event->gambar_event)
                                    <img src="{{ asset('storage/' . $event->gambar_event) }}" 
                                         class="event-img" 
                                         alt="{{ $event->nama_event }}">
                                @else
                                    <div class="event-placeholder">
                                        <i class="bi bi-calendar-event"></i>
                                    </div>
                                @endif
                                <span class="date-badge">
                                    <i class="bi bi-calendar3"></i>
                                    {{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }}
                                </span>
                                <span class="status-badge {{ $status }}">
                                    <i class="{{ $statusIcon }}"></i>
                                    {{ $statusText }}
                                </span>
                            </div>
                            <div class="event-card-body">
                                @if($event->jenis)
                                    <span class="event-type">
                                        <i class="bi bi-tag-fill"></i>
                                        {{ $event->jenis->nama_jenis }}
                                    </span>
                                @endif
                                <h5 class="event-name">
                                    {{ $event->nama_event }}
                                </h5>
                                <div class="event-stats">
                                    <div class="stat-item">
                                        <span class="stat-number">{{ $event->total_cabor }}</span>
                                        <span class="stat-label">Cabor</span>
                                    </div>
                                    <div class="stat-item">
                                        <span class="stat-number">{{ $event->total_nomor }}</span>
                                        <span class="stat-label">Nomor</span>
                                    </div>
                                    <div class="stat-item">
                                        <span class="stat-number">{{ $event->total_spesialis }}</span>
                                        <span class="stat-label">Spesialis</span>
                                    </div>
                                    <div class="stat-item">
                                        <span class="stat-number">{{ $event->total_atlet }}</span>
                                        <span class="stat-label">Atlet</span>
                                    </div>
                                </div>
                                <a href="{{ route('events.show', $event->id) }}" class="btn-view-detail">
                                    <i class="bi bi-eye-fill"></i>
                                    <span>Lihat Detail</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($events->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $events->appends(request()->query())->links() }}
                </div>
            @endif
        @else
            <div class="empty-state" data-aos="fade-up">
                <div class="empty-state-icon">
                    <i class="bi bi-calendar-event"></i>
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
                        Tidak ada event yang sesuai dengan pencarian "{{ request('search') }}"
                    @else
                        Data event kejuaraan akan ditampilkan di sini setelah ditambahkan oleh administrator
                    @endif
                </p>
                @if(request('search'))
                    <a href="{{ route('events.index') }}" class="btn-reset-search">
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
                    <i class="bi bi-calendar-event-fill" style="color: #0066cc;"></i>
                    <h3>{{ $totalEvents ?? 0 }}</h3>
                    <p>Total Event</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="stats-card">
                    <i class="bi bi-trophy-fill" style="color: #ffc107;"></i>
                    <h3>{{ $totalCabor ?? 0 }}</h3>
                    <p>Total Cabor</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="stats-card">
                    <i class="bi bi-people-fill" style="color: #0099ff;"></i>
                    <h3>{{ $totalAtlet ?? 0 }}</h3>
                    <p>Total Peserta</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="stats-card">
                    <i class="bi bi-award-fill" style="color: #28a745;"></i>
                    <h3>{{ $totalMedali ?? 0 }}</h3>
                    <p>Total Medali</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection