{{-- resources/views/web/events/report.blade.php --}}
@extends('layouts.web')
@section('title', 'Laporan Detail Event - ' . $event->nama_event)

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
    .event-meta-section {
        background: #fff;
        padding: 30px 0;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        margin-bottom: 60px;
    }

    .event-meta {
        display: flex;
        gap: 30px;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #f8f9fa;
        padding: 12px 25px;
        border-radius: 50px;
        border: 2px solid #e8e8e8;
        transition: all 0.3s ease;
    }

    .meta-item:hover {
        border-color: #0066cc;
        transform: translateY(-2px);
    }

    .meta-item i {
        color: #0066cc;
        font-size: 1.3rem;
    }

    .meta-item span {
        color: #1a1a1a;
        font-weight: 600;
        font-size: 0.95rem;
    }
    .report-section {
        padding: 60px 0 80px 0;
        background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 50%, #f8f9fa 100%);
    }
    .report-table-wrapper {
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
    .report-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .report-table thead th {
        background: linear-gradient(135deg, #0066cc, #0099ff);
        color: #fff;
        padding: 18px 20px;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        border: none;
    }

    .report-table thead th:first-child {
        border-radius: 12px 0 0 0;
        text-align: center;
        width: 70px;
    }

    .report-table thead th:last-child {
        border-radius: 0 12px 0 0;
        text-align: center;
        width: 150px;
    }

    .report-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #f0f0f0;
    }

    .report-table tbody tr:hover {
        background: #f8f9fa;
    }

    .report-table tbody td {
        padding: 20px;
        color: #1a1a1a;
        vertical-align: middle;
    }

    .report-table tbody td:first-child {
        text-align: center;
        font-weight: 700;
        color: #666;
    }

    .report-table tbody td:last-child {
        text-align: center;
    }
    .medal-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 20px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: capitalize;
    }

    .medal-badge.emas {
        background: #ffc107;
        color: #fff;
    }

    .medal-badge.perak {
        background: #6c757d;
        color: #fff;
    }

    .medal-badge.perunggu {
        background: #cd7f32;
        color: #fff;
    }

    .medal-badge.none {
        background: #1a1a1a;
        color: #fff;
    }
    .detail-table-wrapper {
        background: #fff;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        margin-bottom: 40px;
        border: 1px solid #e8e8e8;
    }

    .detail-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .detail-table thead th {
        background: linear-gradient(135deg, #0066cc, #0099ff);
        color: #fff;
        padding: 18px 20px;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        border: none;
    }

    .detail-table thead th:first-child {
        border-radius: 12px 0 0 0;
        text-align: center;
        width: 70px;
    }

    .detail-table thead th:last-child {
        border-radius: 0 12px 0 0;
        text-align: center;
        width: 120px;
    }

    .detail-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #f0f0f0;
    }

    .detail-table tbody tr:hover {
        background: #f8f9fa;
    }

    .detail-table tbody td {
        padding: 20px;
        color: #1a1a1a;
        vertical-align: middle;
    }

    .detail-table tbody td:first-child {
        text-align: center;
        font-weight: 700;
        color: #666;
    }
    .cabor-group-header {
        background: linear-gradient(135deg, #e3f2fd, #bbdefb) !important;
        font-weight: 700 !important;
        color: #0066cc !important;
        font-size: 1rem !important;
        padding: 18px 20px !important;
    }

    .cabor-group-header i {
        margin-right: 10px;
        font-size: 1.1rem;
    }
    .atlet-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .atlet-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #e8e8e8;
    }

    .atlet-placeholder {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0066cc, #0099ff);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 700;
        font-size: 1.2rem;
    }

    .atlet-details .atlet-name {
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 5px;
    }

    .atlet-details .atlet-id {
        font-size: 0.85rem;
        color: #999;
    }
    .medal-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.85rem;
    }

    .medal-status.tidak-ada {
        background: #f3f4f6;
        color: #6b7280;
        border: 2px solid #e5e7eb;
    }

    .medal-status i {
        font-size: 1rem;
    }
    .back-section {
        text-align: center;
        margin-top: 40px;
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
    @media (max-width: 768px) {
        .hero h2 {
            font-size: 2.5rem;
        }

        .hero p {
            font-size: 1rem;
        }

        .report-table-wrapper,
        .detail-table-wrapper {
            padding: 20px;
            overflow-x: auto;
        }

        .report-table,
        .detail-table {
            min-width: 700px;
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
                <h2 data-aos="fade-up">Laporan Detail Event</h2>
                <p data-aos="fade-up" data-aos-delay="100">{{ $event->nama_event }}</p>
            </div>
        </div>
    </div>
</section>

<section class="event-meta-section">
    <div class="container">
        <div class="event-meta" data-aos="fade-up">
            <div class="meta-item">
                <i class="bi bi-calendar-range"></i>
                <span>{{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }} - {{ \Carbon\Carbon::parse($event->tanggal_selesai)->format('d M Y') }}</span>
            </div>
            @if($event->jenis)
            <div class="meta-item">
                <i class="bi bi-tag-fill"></i>
                <span>{{ $event->jenis->nama_jenis }}</span>
            </div>
            @endif
        </div>
    </div>
</section>
<section class="report-section">
    <div class="container">
        <div class="report-table-wrapper" data-aos="fade-up">
            <h2 class="table-title">
                <i class="bi bi-file-text-fill"></i>
                Laporan Detail Event
            </h2>

            <div class="table-responsive">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>EVENT</th>
                            <th>PERIODE</th>
                            <th>CABOR</th>
                            <th>ATLET</th>
                            <th>MEDALI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach($event->eventCabors as $eventCabor)
                            @foreach($eventCabor->nomors as $nomor)
                                @foreach($nomor->spesialis as $spesialis)
                                    @if($spesialis->atlets->count() > 0)
                                        @foreach($spesialis->atlets as $atletData)
                                            <tr>
                                                <td>{{ $no++ }}</td>
                                                <td>{{ $event->nama_event }}</td>
                                                <td>
                                                    {{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('Y-m-d') }} s/d 
                                                    {{ \Carbon\Carbon::parse($event->tanggal_selesai)->format('Y-m-d') }}
                                                </td>
                                                <td>{{ $eventCabor->cabor->nama_cabor ?? '-' }}</td>
                                                <td>{{ $atletData->atlet->nama_lengkap ?? '-' }}</td>
                                                <td>
                                                    @if($atletData->medali == 'emas')
                                                        <span class="medal-badge emas">Emas</span>
                                                    @elseif($atletData->medali == 'perak')
                                                        <span class="medal-badge perak">Perak</span>
                                                    @elseif($atletData->medali == 'perunggu')
                                                        <span class="medal-badge perunggu">Perunggu</span>
                                                    @else
                                                        <span class="medal-badge none">None</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td>{{ $no++ }}</td>
                                            <td>{{ $event->nama_event }}</td>
                                            <td>
                                                {{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('Y-m-d') }} s/d 
                                                {{ \Carbon\Carbon::parse($event->tanggal_selesai)->format('Y-m-d') }}
                                            </td>
                                            <td>{{ $eventCabor->cabor->nama_cabor ?? '-' }}</td>
                                            <td>-</td>
                                            <td><span class="medal-badge none">None</span></td>
                                        </tr>
                                    @endif
                                @endforeach
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @foreach($event->eventCabors as $eventCabor)
            <div class="detail-table-wrapper" data-aos="fade-up">
                <div class="table-responsive">
                    <table class="detail-table">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>ATLET</th>
                                <th>CABOR</th>
                                <th>MEDALI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="4" class="cabor-group-header">
                                    <i class="bi bi-trophy-fill"></i>
                                    {{ $eventCabor->cabor->nama_cabor ?? '-' }}
                                </td>
                            </tr>
                            @php 
                                $atletNo = 1;
                                $hasData = false;
                            @endphp
                            
                            @foreach($eventCabor->nomors as $nomor)
                                @foreach($nomor->spesialis as $spesialis)
                                    @if($spesialis->atlets->count() > 0)
                                        @php $hasData = true; @endphp
                                        @foreach($spesialis->atlets as $atletData)
                                            <tr>
                                                <td>{{ $atletNo++ }}</td>
                                                <td>
                                                    <div class="atlet-info">
                                                        @if($atletData->atlet->foto ?? false)
                                                            <img src="{{ asset('storage/' . $atletData->atlet->foto) }}" 
                                                                 alt="{{ $atletData->atlet->nama_lengkap }}" 
                                                                 class="atlet-avatar">
                                                        @else
                                                            <div class="atlet-placeholder">
                                                                {{ strtoupper(substr($atletData->atlet->nama_lengkap ?? 'A', 0, 1)) }}
                                                            </div>
                                                        @endif
                                                        <div class="atlet-details">
                                                            <div class="atlet-name">{{ $atletData->atlet->nama_lengkap ?? '-' }}</div>
                                                            <div class="atlet-id">ID: {{ $atletData->atlet->id ?? '-' }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>{{ $eventCabor->cabor->nama_cabor ?? '-' }}</td>
                                                <td>
                                                    @if($atletData->medali == 'emas')
                                                        <span class="medal-badge emas">Emas</span>
                                                    @elseif($atletData->medali == 'perak')
                                                        <span class="medal-badge perak">Perak</span>
                                                    @elseif($atletData->medali == 'perunggu')
                                                        <span class="medal-badge perunggu">Perunggu</span>
                                                    @else
                                                        <span class="medal-status tidak-ada">
                                                            <i class="bi bi-circle"></i>
                                                            Tidak Ada
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                @endforeach
                            @endforeach
                            @if(!$hasData)
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Belum ada atlet terdaftar untuk cabor ini
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
        <div class="back-section" data-aos="fade-up">
            <a href="{{ route('events.show') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Rekap Event</span>
            </a>
        </div>
    </div>
</section>

@endsection