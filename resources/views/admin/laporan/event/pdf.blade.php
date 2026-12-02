{{-- resources/views/admin/laporan/event/pdf.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Lengkap Data Event Kejuaraan</title>
    <style>
        @page { size: legal landscape; margin: 10mm; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 8px; color: #111; }
        .kop-surat { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 15px; }
        .kop-surat h2 { margin: 0; font-size: 14px; text-transform: uppercase; }
        .kop-surat h3 { margin: 3px 0 0 0; font-size: 11px; color: #444; }
        .kop-surat p { margin: 3px 0 0 0; font-size: 9px; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; word-wrap: break-word; }
        th, td { border: 0.5px solid #555; padding: 4px; overflow: hidden; vertical-align: top; }
        th { background-color: #e2e8f0; font-weight: bold; text-align: center; font-size: 9px; vertical-align: middle; }
        
        .text-center { text-align: center; }
        .align-middle { vertical-align: middle; }
        
        .bg-light-gray { background-color: #f8fafc; }
        .bg-cabor-header { background-color: #e9ecef; font-weight: bold; padding: 4px;}

        ul.list-custom { margin: 0; padding-left: 12px; list-style-type: disc; }
        ul.list-custom li { margin-bottom: 2px; }
        
        .sub-table { width: 100%; border-collapse: collapse; margin-top: 3px; font-size: 7.5px; }
        .sub-table th, .sub-table td { border: 0.5px solid #ccc; padding: 3px; }
        .sub-table th { background-color: #f0f0f0; font-size: 8px; }
    </style>
</head>
<body>

    <div class="kop-surat">
        <h2>LAPORAN REKAPITULASI EVENT KEJUARAAN OLAHRAGA</h2>
        <h3>SIMAKS DISPORA PROVINSI KALIMANTAN SELATAN</h3>
        <p>Tanggal Cetak Dokumen: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 2%;">No</th>
                <th style="width: 15%;">Identitas Event</th>
                <th style="width: 12%;">Pelaksanaan</th>
                <th style="width: 5%;">Cabor</th>
                <th style="width: 50%;">Rincian Cabang Olahraga, Spesialisasi & Peserta</th>
                <th style="width: 10%;">Rekap Medali</th>
                <th style="width: 6%;">Verifikasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($eventsPdf as $index => $event)
                @php
                    $isBerlangsung = \Carbon\Carbon::now()->between($event->tanggal_mulai, $event->tanggal_selesai);
                    $isSelesai = \Carbon\Carbon::now()->gt($event->tanggal_selesai);
                    
                    $statusWaktu = 'Akan Datang';
                    if ($isBerlangsung) $statusWaktu = 'Sedang Berlangsung';
                    if ($isSelesai) $statusWaktu = 'Telah Selesai';

                    $eventCabors = $event->eventCabors ?? collect();
                    $groupedEventCabors = $eventCabors->groupBy(function($item) {
                        return $item->cabor->nama_cabor ?? 'Lainnya';
                    });
                    $totalCaborUnik = $groupedEventCabors->count();

                    $eventMedals = isset($medalsData) ? collect($medalsData)->where('event_id', $event->id) : collect();
                    
                    $realTotalPeserta = $eventMedals->count();
                    $displayTotalPeserta = $realTotalPeserta > 0 ? $realTotalPeserta : ($event->total_atlet ?? 0);
                    $totalEmas      = $eventMedals->where('medali', 'emas')->count();
                    $totalPerak     = $eventMedals->where('medali', 'perak')->count();
                    $totalPerunggu  = $eventMedals->where('medali', 'perunggu')->count();
                @endphp

                <tr style="border-bottom: 2px solid #000;">
                    <td class="text-center align-middle">{{ $index + 1 }}</td>
                    
                    <td>
                        <strong style="font-size: 9px;">{{ $event->nama_event }}</strong><br>
                        Jenis: {{ $event->jenis->nama_jenis ?? 'Umum' }}
                    </td>
                    
                    <td class="text-center align-middle">
                        {{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }}<br>
                        s/d<br>
                        {{ \Carbon\Carbon::parse($event->tanggal_selesai)->format('d M Y') }}<br>
                        <em>({{ $statusWaktu }})</em>
                    </td>
                    
                    <td class="text-center align-middle">
                        <strong>{{ $totalCaborUnik }}</strong><br>Cabor
                    </td>
                    
                    <td>
                        @if($groupedEventCabors->count() > 0)
                            @foreach($groupedEventCabors as $caborName => $groupItems)
                                <div class="bg-cabor-header">
                                    > Cabor: {{ $caborName }}
                                </div>
                                
                                <table class="sub-table mb-2">
                                    <thead>
                                        <tr>
                                            <th style="width: 25%">Nomor Tanding</th>
                                            <th style="width: 25%">Spesialisasi</th>
                                            <th style="width: 30%">Nama Atlet (Kontingen)</th>
                                            <th style="width: 20%">Medali & Nilai</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $hasData = false; @endphp
                                        @foreach($groupItems as $ec)
                                            @if($ec->nomors)
                                                @foreach($ec->nomors as $nm)
                                                    @if($nm->spesialis)
                                                        @foreach($nm->spesialis as $sp)
                                                            @php
                                                                $atletsInSpesialis = isset($medalsData) ? collect($medalsData)->where('event_cabor_nomor_sp_id', $sp->id) : collect();
                                                            @endphp

                                                            @if($atletsInSpesialis->count() > 0)
                                                                @php $hasData = true; @endphp
                                                                @foreach($atletsInSpesialis as $atletData)
                                                                    <tr>
                                                                        <td>{{ $nm->nomor->no_cabor ?? '-' }}</td>
                                                                        <td>{{ $sp->spesialis->spesialis ?? '-' }}</td>
                                                                        <td>
                                                                            <strong>{{ $atletData->nama_lengkap ?? 'Atlet ID '.$atletData->atlet_id }}</strong><br>
                                                                            <span style="color:#555;">{{ $atletData->nama_kabupaten ?? 'Umum' }}</span>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            @if($atletData->medali == 'emas') Emas
                                                                            @elseif($atletData->medali == 'perak') Perak
                                                                            @elseif($atletData->medali == 'perunggu') Perunggu
                                                                            @else - @endif
                                                                            
                                                                            @if($atletData->nilai) <br> (Nilai: {{ $atletData->nilai }}) @endif
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                @endforeach
                                            @endif
                                        @endforeach

                                        @if(!$hasData)
                                            <tr>
                                                <td colspan="4" class="text-center" style="font-style: italic;">Belum ada peserta yang didaftarkan.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            @endforeach
                        @else
                            <i style="color:#777;">- Belum ada Cabor dipertandingkan -</i>
                        @endif
                    </td>

                    <td class="text-center align-middle">
                        <strong>{{ $displayTotalPeserta }} Atlet</strong><br>
                        Emas: {{ $totalEmas }}<br>
                        Perak: {{ $totalPerak }}<br>
                        Perunggu: {{ $totalPerunggu }}
                    </td>

                    <td class="text-center align-middle">
                        {{ $event->status_verifikasi == 'verified' ? 'Valid' : 'Pending' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 15px;">Tidak ada data Event.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>