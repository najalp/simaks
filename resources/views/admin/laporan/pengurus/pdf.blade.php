{{-- resources/views/admin/laporan/pengurus/pdf.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pengurus PB</title>
    <style>
        @page { size: legal landscape; margin: 10mm; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 9px; color: #111; }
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
        <h2>LAPORAN REKAPITULASI DATA PENGURUS CABANG OLAHRAGA (PB)</h2>
        <h3>SIMAKS DISPORA PROVINSI KALIMANTAN SELATAN</h3>
        <p>Tanggal Cetak Dokumen: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 3%;">No</th>
                <th style="width: 17%;">Identitas Organisasi</th>
                <th style="width: 18%;">Struktur Pimpinan</th>
                <th style="width: 25%;">Kontak & Alamat Sekretariat</th>
                <th style="width: 17%;">Legalitas & SK</th>
                <th style="width: 10%;">Total Cabor</th>
                <th style="width: 10%;">Status Akun</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengurusPdf as $index => $item)
                @php
                    $bgColor = $index % 2 == 0 ? '' : 'bg-light-gray';
                    $kodeLogin = "63001" . str_pad($item->id, 3, "0", STR_PAD_LEFT);
                    $hasAccount = \App\Models\User::where('user_id', $kodeLogin)->exists();
                @endphp
                <tr class="{{ $bgColor }}">
                    <td class="text-center align-middle">{{ $index + 1 }}</td>
                    <td class="align-top">
                        <strong>{{ $item->nama_lengkap }}</strong><br>
                        Singkatan: {{ $item->nama_singkat ?? '-' }}
                    </td>
                    <td class="align-top">
                        Ketua: {{ $item->ketua_umum ?? '-' }}<br>
                        Sekretaris: {{ $item->sekretaris_umum ?? '-' }}<br>
                        Bendahara: {{ $item->bendahara_umum ?? '-' }}
                    </td>
                    <td class="align-top">
                        Email: {{ $item->email_resmi ?? '-' }}<br>
                        HP: {{ $item->nomor_kontak ?? '-' }}<br>
                        Alamat: {{ $item->alamat_sekretariat ?? '-' }}, Kab/Kota {{ $item->regency->nama ?? '-' }}
                    </td>
                    <td class="align-top">
                        No. SK: {{ $item->nomor_sk ?? '-' }}<br>
                        Tgl SK: {{ $item->tanggal_sk ? \Carbon\Carbon::parse($item->tanggal_sk)->format('d/m/Y') : '-' }}<br>
                        Masa Bakti: {{ $item->masa_bakti_mulai ?? '-' }} s/d {{ $item->masa_bakti_selesai ?? '-' }}
                    </td>
                    <td class="text-center align-middle">
                        {{ $item->cabors->count() }} Cabor Binaan
                    </td>
                    <td class="text-center align-middle">
                        @if($hasAccount) Aktif <br> <small>(ID: {{ $kodeLogin }})</small> @else Tanpa Akun @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 15px;">Tidak ada data Pengurus PB yang sesuai dengan filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>