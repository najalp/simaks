{{-- resources/views/admin/laporan/atlet/pdf.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Lengkap Atlet</title>
    <style>
        @page { size: legal landscape; margin: 10mm; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 7.5px; color: #111; }
        .kop-surat { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 15px; }
        .kop-surat h2 { margin: 0; font-size: 14px; text-transform: uppercase; }
        .kop-surat h3 { margin: 3px 0 0 0; font-size: 11px; color: #444; }
        .kop-surat p { margin: 3px 0 0 0; font-size: 9px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; table-layout: fixed; word-wrap: break-word; }
        th, td { border: 0.5px solid #555; padding: 4px; vertical-align: top; overflow: hidden; }
        th { background-color: #e2e8f0; font-weight: bold; text-align: center; font-size: 8px; }
        .text-center { text-align: center; }
        tbody tr:nth-child(even) { background-color: #f1f5f9; }
    </style>
</head>
<body>

    <div class="kop-surat">
        <h2>LAPORAN REKAPITULASI DATA LENGKAP ATLET</h2>
        <h3>SIMAKS DISPORA PROVINSI KALIMANTAN SELATAN</h3>
        <p>Tanggal Cetak Dokumen: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 2%;">No</th>
                <th style="width: 10%;">Identitas Diri</th>
                <th style="width: 8%;">Biodata & Fisik</th>
                <th style="width: 12%;">Kontak & Domisili</th>
                <th style="width: 10%;">Alamat KTP</th>
                <th style="width: 10%;">Keluarga & Pendidikan</th>
                <th style="width: 10%;">Cabang Olahraga</th>
                <th style="width: 8%;">Pembinaan</th>
                <th style="width: 8%;">BPJS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($atletsPdf as $index => $atlet)
                @php
                    $isKtpSama = ($atlet->provinsi_kode == $atlet->ktp_provinsi_kode && $atlet->alamat_detail == $atlet->ktp_alamat_detail) || empty($atlet->ktp_provinsi_kode);
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    
                    <td>
                        <strong style="font-size: 8.5px;">{{ $atlet->nama_lengkap }}</strong><br>
                        ID: {{ $atlet->kode_atlet ?? '-' }}<br>
                        NIK: {{ $atlet->nik ?? '-' }}<br>
                        Gender: {{ ucfirst($atlet->gender) }}
                    </td>
                    
                    <td>
                        Agama: {{ $atlet->agama ?? '-' }}<br>
                        TTL: {{ $atlet->tempat_lahir ?? '-' }}, {{ $atlet->tanggal_lahir ? date('d/m/Y', strtotime($atlet->tanggal_lahir)) : '-' }}<br>
                        Usia: {{ $atlet->tanggal_lahir ? \Carbon\Carbon::parse($atlet->tanggal_lahir)->age . ' thn' : '-' }}<br>
                        Fisik: {{ $atlet->tinggi_badan ?? '-' }}cm / {{ $atlet->berat_badan ?? '-' }}kg
                    </td>
                    
                    <td>
                        HP: {{ $atlet->no_hp ?? '-' }}<br>
                        Email: {{ $atlet->user?->email ?? '-' }}<br>
                        <strong>Domisili:</strong><br>
                        {{ $atlet->alamat_detail ?? '-' }}<br>
                        <i>{{ $atlet->desa?->nama ?? '' }}, {{ $atlet->kecamatan?->nama ?? '' }}, {{ $atlet->kabupaten?->nama ?? '' }}</i>
                    </td>
                    
                    <td>
                        @if($isKtpSama)
                            <i style="color: #666;">[Sama dengan Domisili]</i>
                        @else
                            {{ $atlet->ktp_alamat_detail ?? '-' }}<br>
                            <i>{{ $atlet->ktpKabupaten?->nama ?? '-' }}</i>
                        @endif
                    </td>

                    <td>
                        Ayah: {{ $atlet->nama_ayah ?? '-' }}<br>
                        Ibu: {{ $atlet->nama_ibu ?? '-' }}<br>
                        Sekolah: {{ $atlet->asal_sekolah ?? '-' }}<br>
                        NISN: {{ $atlet->nisn ?? '-' }}
                    </td>

                    <td>
                        <strong>Cabor:</strong> {{ $atlet->cabors && $atlet->cabors->count() > 0 ? $atlet->cabors->pluck('nama_cabor')->implode(', ') : '-' }}<br>
                        <strong>Nomor:</strong> {{ $atlet->nomors && $atlet->nomors->count() > 0 ? $atlet->nomors->pluck('no_cabor')->implode(', ') : '-' }}<br>
                        <strong>Kat:</strong> {{ $atlet->kategori?->nama_kategori ?? 'Umum' }}
                    </td>

                    <td class="text-center">
                        {{ $atlet->asal_pembinaan ?? '-' }}
                    </td>

                    <td>
                        <strong>Kes:</strong> {{ $atlet->bpjs_kesehatan ?? '-' }}<br>
                        <strong>TK:</strong> {{ $atlet->bpjs_ketenagakerjaan ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 15px; font-size: 10px;">Tidak ada data atlet yang sesuai dengan filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>