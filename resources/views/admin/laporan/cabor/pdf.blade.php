{{-- resources/views/admin/laporan/cabor/pdf.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Cabang Olahraga</title>
    <style>
        @page { size: legal portrait; margin: 10mm; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 10px; color: #111; }
        .kop-surat { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 15px; }
        .kop-surat h2 { margin: 0; font-size: 14px; text-transform: uppercase; }
        .kop-surat h3 { margin: 3px 0 0 0; font-size: 11px; color: #444; }
        .kop-surat p { margin: 3px 0 0 0; font-size: 9px; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; word-wrap: break-word; }
        th, td { border: 0.5px solid #555; padding: 6px; overflow: hidden; }
        th { background-color: #e2e8f0; font-weight: bold; text-align: center; font-size: 10px; vertical-align: middle; }
        
        .text-center { text-align: center; }
        .align-middle { vertical-align: middle; }
        .align-top { vertical-align: top; }
        .bg-light-gray { background-color: #f8fafc; }
    </style>
</head>
<body>

    <div class="kop-surat">
        <h2>LAPORAN REKAPITULASI CABANG OLAHRAGA (CABOR)</h2>
        <h3>SIMAKS DISPORA PROVINSI KALIMANTAN SELATAN</h3>
        <p>Tanggal Cetak Dokumen: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 25%;">Nama Cabor & Email</th>
                <th style="width: 25%;">Organisasi Induk (PB)</th>
                <th style="width: 35%;">Daftar Nomor & Spesialisasi</th>
                <th style="width: 10%;">Akun</th>
            </tr>
        </thead>
        <tbody>
            @forelse($caborPdf as $index => $cabor)
                @php
                    $bgColor = $index % 2 == 0 ? '' : 'bg-light-gray';
                    $kodeLogin = "63009" . str_pad($cabor->id, 3, "0", STR_PAD_LEFT);
                    $hasAccount = \App\Models\User::where('user_id', $kodeLogin)->exists();
                @endphp
                <tr class="{{ $bgColor }}">
                    <td class="text-center align-middle">{{ $index + 1 }}</td>
                    <td class="align-top">
                        <strong>{{ $cabor->nama_cabor }}</strong><br>
                        Email: {{ $cabor->email ?? '-' }}
                    </td>
                    <td class="align-top">
                        {{ $cabor->pengurusPb->nama_lengkap ?? '-' }}<br>
                        <strong>({{ $cabor->pengurusPb->nama_singkat ?? '-' }})</strong>
                    </td>
                    <td class="align-top">
                        @if($cabor->nomors->count() > 0)
                            @foreach($cabor->nomors as $nomor)
                                <strong>{{ $loop->iteration }}. {{ $nomor->no_cabor }}</strong><br>
                                @foreach($nomor->spesialis as $sp)
                                    <span style="margin-left: 10px; color: #555;">- {{ $sp->spesialis }}</span><br>
                                @endforeach
                            @endforeach
                        @else
                            <i>- Belum ada nomor -</i>
                        @endif
                    </td>
                    <td class="text-center align-middle">
                        @if($hasAccount) Aktif <br> <small>(ID: {{ $kodeLogin }})</small> @else Tanpa Akun @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding: 15px;">Tidak ada data Cabang Olahraga.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>