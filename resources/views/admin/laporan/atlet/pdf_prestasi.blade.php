{{-- resources/views/admin/laporan/atlet/pdf_prestasi.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Prestasi Atlet</title>
    <style>
        @page { size: legal landscape; margin: 10mm; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 9px; color: #111; }
        .kop-surat { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 15px; }
        .kop-surat h2, .kop-surat h3 { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 0.5px solid #555; padding: 5px; text-align: left; vertical-align: top; }
        th { background-color: #e2e8f0; font-weight: bold; text-align: center; }
        .text-center { text-align: center; }
        tbody tr:nth-child(even) { background-color: #f1f5f9; }
    </style>
</head>
<body>
    <div class="kop-surat">
        <h2>LAPORAN REKAPITULASI PRESTASI ATLET</h2>
        <h3>SIMAKS DISPORA PROVINSI KALIMANTAN SELATAN</h3>
        <p style="margin:0; font-size:10px;">Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 3%;">No</th>
                <th style="width: 15%;">Nama Atlet</th>
                <th style="width: 10%;">ID / NIK</th>
                <th style="width: 20%;">Nama Kejuaraan / Event</th>
                <th style="width: 5%;">Tahun</th>
                <th style="width: 12%;">Tempat</th>
                <th style="width: 20%;">Cabor & Nomor Tanding</th>
                <th style="width: 15%;">Prestasi / Medali</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prestasis as $index => $p)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><b>{{ $p->nama_lengkap }}</b></td>
                    <td>{{ $p->kode_atlet ?? '-' }}</td>
                    <td>
                        <b>{{ $p->event }}</b><br>
                        <i style="color:#555; font-size:8px;">{{ $p->nama_kejuaraan ?? '-' }} - {{ $p->nama_jenis ?? '-' }}</i>
                    </td>
                    <td class="text-center">{{ $p->tahun }}</td>
                    <td>{{ $p->tempat ?? '-' }}</td>
                    <td>
                        {{ $p->nama_cabor ?? 'Umum' }}<br>
                        <i style="color:#555; font-size:8px;">{{ collect([$p->no_cabor, $p->nama_spesialis])->filter()->implode(' - ') }}</i>
                    </td>
                    <td>
                        <b>{{ $p->prestasi }}</b><br>
                        <span style="color:#555; font-size:8px;">{{ $p->catatan }}</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>