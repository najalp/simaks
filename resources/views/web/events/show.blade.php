{{-- resources/views/web/events/show.blade.php --}}
@extends('layouts.web')
@section('title', 'Rekap Semua Event')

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
    .rekap-section {
        padding: 60px 0 80px 0;
        background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 50%, #f8f9fa 100%);
    }
    .rekap-table-wrapper {
        background: #fff;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        margin-bottom: 40px;
        border: 1px solid #e8e8e8;
    }

    .table-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .table-title i {
        color: #0066cc;
    }

    .rekap-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .rekap-table thead th {
        background: linear-gradient(135deg, #0066cc, #0099ff);
        color: #fff;
        padding: 18px 20px;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        border: none;
    }

    .rekap-table thead th:first-child {
        border-radius: 12px 0 0 0;
        text-align: center;
        width: 70px;
    }

    .rekap-table thead th:last-child {
        border-radius: 0 12px 0 0;
        text-align: center;
    }

    .rekap-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #f0f0f0;
    }

    .rekap-table tbody tr:hover {
        background: #f8f9fa;
    }

    .rekap-table tbody td {
        padding: 20px;
        color: #1a1a1a;
        vertical-align: middle;
    }

    .rekap-table tbody td:first-child {
        text-align: center;
        font-weight: 700;
        color: #666;
    }
    .event-info h5 {
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 5px;
        font-size: 1.2rem;
    }

    .event-info .event-id {
        color: #999;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .count-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1.5rem;
        color: #fff;
    }

    .badge-cabor {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
    }

    .badge-nomor {
        background: linear-gradient(135deg, #10b981, #059669);
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
    }

    .badge-spesialis {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
    }

    .badge-atlet {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
    }
    .btn-detail {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: linear-gradient(135deg, #0066cc, #0099ff);
        color: #fff;
        border: none;
        border-radius: 50px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 102, 204, 0.2);
        font-size: 0.9rem;
    }

    .btn-detail:hover {
        background: linear-gradient(135deg, #0052a3, #0077cc);
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 102, 204, 0.4);
    }
    .back-section {
        margin-top: 40px;
        text-align: center;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 35px;
        background: linear-gradient(135deg, #0066cc, #0099ff);
        color: #fff;
        border: none;
        border-radius: 50px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 102, 204, 0.2);
    }

    .btn-back:hover {
        background: linear-gradient(135deg, #0052a3, #0077cc);
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 102, 204, 0.4);
    }
    .empty-state {
        text-align: center;
        padding: 80px 20px;
    }

    .empty-state i {
        font-size: 5rem;
        color: #e0e0e0;
        margin-bottom: 20px;
    }

    .empty-state h4 {
        color: #666;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #999;
        font-size: 1rem;
    }
    @media (max-width: 768px) {
        .hero h2 {
            font-size: 2.5rem;
        }

        .hero p {
            font-size: 1rem;
        }

        .rekap-table-wrapper {
            padding: 20px;
            overflow-x: auto;
        }

        .rekap-table {
            min-width: 900px;
        }

        .count-badge {
            width: 50px;
            height: 50px;
            font-size: 1.2rem;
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
                <h2 data-aos="fade-up">Rekap Semua Event</h2>
                <p data-aos="fade-up" data-aos-delay="100">Rekapitulasi statistik seluruh event kejuaraan yang telah dilaksanakan</p>
            </div>
        </div>
    </div>
</section>
<section class="rekap-section">
    <div class="container">
        <div class="rekap-table-wrapper" data-aos="fade-up">
            <h2 class="table-title">
                <i class="bi bi-calendar-event"></i>
                Daftar Event Kejuaraan
            </h2>

            @if($events->count() > 0)
                <div class="table-responsive">
                    <table class="rekap-table">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>EVENT</th>
                                <th>TOTAL CABOR</th>
                                <th>TOTAL NOMOR</th>
                                <th>TOTAL SPESIALIS</th>
                                <th>TOTAL ATLET</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($events as $index => $event)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="event-info">
                                            <h5>{{ $event->nama_event }}</h5>
                                            <span class="event-id">ID: {{ $event->id }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="count-badge badge-cabor">
                                            {{ $event->total_cabor }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="count-badge badge-nomor">
                                            {{ $event->total_nomor }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="count-badge badge-spesialis">
                                            {{ $event->total_spesialis }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="count-badge badge-atlet">
                                            {{ $event->total_atlet }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('events.report', $event->id) }}" class="btn-detail">
                                            <i class="bi bi-file-text-fill"></i>
                                            Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h4>Belum Ada Data Event</h4>
                    <p>Data event akan ditampilkan di sini setelah ditambahkan oleh administrator</p>
                </div>
            @endif
        </div>
        <div class="back-section" data-aos="fade-up">
            <a href="{{ route('events.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Daftar Event</span>
            </a>
        </div>
    </div>
</section>

@endsection