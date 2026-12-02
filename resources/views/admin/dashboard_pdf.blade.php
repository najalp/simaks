{{-- resources/views/admin/dashboard_pdf.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Fact Sheet - Laporan Eksekutif Olahraga</title>
    <style>
        @page { size: A4 portrait; margin: 15mm; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 11px; color: #222; line-height: 1.4; }
        .header { text-align: center; border-bottom: 3px solid #1572e8; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 18px; color: #111; text-transform: uppercase; }
        .header p { margin: 5px 0 0 0; color: #555; }
        
        .section-title { background-color: #1572e8; color: #fff; padding: 5px 10px; font-size: 12px; font-weight: bold; margin-bottom: 10px; margin-top: 20px; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background-color: #f4f6f9; font-weight: bold; color: #333; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        .box-container { width: 100%; clear: both; margin-bottom: 10px; }
        .box { float: left; width: 23%; background: #f8f9fa; border: 1px solid #eee; padding: 10px; text-align: center; margin-right: 2%; box-sizing: border-box; border-radius: 4px; }
        .box.last { margin-right: 0; }
        .box h2 { margin: 0 0 5px 0; font-size: 20px; color: #1572e8; }
        .box p { margin: 0; font-size: 9px; text-transform: uppercase; color: #666; font-weight: bold; }
        
        .clearfix::after { content: ""; clear: both; display: table; }
    </style>
</head>
<body>

    <div class="header">
        <h1>FACT SHEET & LAPORAN EKSEKUTIF OLAHRAGA</h1>
        <p>Ringkasan Ekosistem Pembinaan & Prestasi (Diperbarui: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }})</p>
    </div>

    <div class="box-container clearfix">
        <div class="box"><h2>{{ $totalSDM }}</h2><p>Total SDM</p></div>
        <div class="box"><h2>{{ $totalCabor }}</h2><p>Cabor Binaan</p></div>
        <div class="box"><h2>{{ $totalEvent }}</h2><p>Event Digelar</p></div>
        <div class="box last" style="background:#fff3cd; border-color:#ffe69c;"><h2>{{ $totalMedali }}</h2><p>Total Medali</p></div>
    </div>

    <div class="section-title">1. KEKUATAN SUMBER DAYA MANUSIA (SDM)</div>
    <table>
        <tr>
            <th style="width: 30%;">Kategori SDM</th>
            <th style="width: 20%;" class="text-center">Total</th>
            <th style="width: 50%;">Keterangan & Rincian</th>
        </tr>
        <tr>
            <td>Atlet</td>
            <td class="text-center"><strong>{{ $totalAtlet }}</strong></td>
            <td>Aktif: {{ $atletAktif }} | Pasif: {{ $atletPasif }}<br>Rasio Pembinaan: 1 Pelatih menangani {{ $rasioPelatihAtlet }} Atlet.</td>
        </tr>
        <tr>
            <td>Pelatih</td>
            <td class="text-center"><strong>{{ $totalPelatih }}</strong></td>
            <td rowspan="2" style="vertical-align: top;">
                <strong>Kualitas Lisensi (Pelatih & Wasit):</strong><br>
                - Internasional: {{ $licInter }}<br>
                - Nasional: {{ $licNas }}<br>
                - Daerah: {{ $licDaerah }}<br>
                - Belum Berlisensi: {{ $licNone }}
            </td>
        </tr>
        <tr>
            <td>Wasit & Juri</td>
            <td class="text-center"><strong>{{ $totalWasit }}</strong></td>
        </tr>
        <tr>
            <td>Tenaga Pendukung</td>
            <td class="text-center"><strong>{{ $totalTp }}</strong></td>
            <td>Tim Medis, Mekanik, Masseuse, dll.</td>
        </tr>
    </table>

    <div class="section-title">2. KESEHATAN ORGANISASI & EVENT</div>
    <table>
        <tr>
            <th style="width: 50%;">Kesehatan Organisasi Pengurus (PB)</th>
            <th style="width: 50%;">Produktivitas Event Olahraga</th>
        </tr>
        <tr>
            <td style="vertical-align: top;">
                Total Pengurus PB: <strong>{{ $totalPengurus }}</strong><br><br>
                <strong>Status Legalitas SK:</strong><br>
                - SK Masih Aktif / Valid: <span style="color: green; font-weight: bold;">{{ $skAktif }} PB</span><br>
                - SK Habis Masa Bakti (Expired): <span style="color: red; font-weight: bold;">{{ $skExpired }} PB</span>
            </td>
            <td style="vertical-align: top;">
                Total Penyelenggaraan Event: <strong>{{ $totalEvent }}</strong><br><br>
                <strong>Status Pelaksanaan:</strong><br>
                - Event Telah Selesai: {{ $eventSelesai }}<br>
                - Sedang Berlangsung (Live): {{ $eventLive }}<br>
                - Persiapan (Akan Datang): {{ $eventUpcoming }}
            </td>
        </tr>
    </table>

    <div class="section-title">3. INSIGHT KESIMPULAN (LEADERBOARDS)</div>
    <table>
        <tr>
            <th style="width: 50%;">Top 5 Wilayah Penyumbang Atlet</th>
            <th style="width: 50%;">Top 5 Cabor Pendulang Medali Prestasi</th>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 0;">
                <table style="border: none; margin: 0;">
                    @forelse($topWilayah as $index => $wil)
                        <tr>
                            <td style="border: none; border-bottom: 1px solid #eee;">{{ $index+1 }}. {{ $wil->nama_kabupaten }}</td>
                            <td style="border: none; border-bottom: 1px solid #eee;" class="text-right"><strong>{{ $wil->jumlah }}</strong></td>
                        </tr>
                    @empty
                        <tr><td style="border: none;">Data belum tersedia</td></tr>
                    @endforelse
                </table>
            </td>
            <td style="vertical-align: top; padding: 0;">
                <table style="border: none; margin: 0;">
                    @forelse($topCaborMedali as $index => $cm)
                        <tr>
                            <td style="border: none; border-bottom: 1px solid #eee;">{{ $index+1 }}. {{ $cm->nama_cabor }}</td>
                            <td style="border: none; border-bottom: 1px solid #eee; font-size: 9px;">
                                E:{{ $cm->emas }} | P:{{ $cm->perak }} | Pr:{{ $cm->perunggu }}
                            </td>
                        </tr>
                    @empty
                        <tr><td style="border: none;">Data belum tersedia</td></tr>
                    @endforelse
                </table>
            </td>
        </tr>
    </table>

</body>
</html>