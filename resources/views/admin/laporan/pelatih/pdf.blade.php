{{-- resources/views/admin/laporan/pelatih/pdf.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pelatih</title>
    <style>
        @page { size: legal landscape; margin: 10mm; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 8px; color: #111; }
        .kop-surat { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 15px; }
        .kop-surat h2 { margin: 0; font-size: 14px; text-transform: uppercase; }
        .kop-surat h3 { margin: 3px 0 0 0; font-size: 11px; color: #444; }
        .kop-surat p { margin: 3px 0 0 0; font-size: 9px; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; table-layout: fixed; word-wrap: break-word; }
        th, td { border: 0.5px solid #555; padding: 5px; overflow: hidden; }
        th { background-color: #e2e8f0; font-weight: bold; text-align: center; font-size: 9px; vertical-align: middle; }
        
        .text-center { text-align: center; }
        .align-middle { vertical-align: middle; }
        .align-top { vertical-align: top; }
        
        .bg-light-gray { background-color: #f8fafc; }

        ul.list-custom { margin: 0; padding-left: 12px; list-style-type: square; }
        ul.list-custom li { margin-bottom: 3px; }
        .ml-2 { margin-left: 8px; font-size: 7.5px; color: #444; margin-top: 1px; }
    </style>
</head>
<body>

    <div class="kop-surat">
        <h2>LAPORAN REKAPITULASI DATA LENGKAP PELATIH</h2>
        <h3>SIMAKS DISPORA PROVINSI KALIMANTAN SELATAN</h3>
        <p>Tanggal Cetak Dokumen: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 2%;">No</th>
                <th style="width: 14%;">Identitas Personal</th>
                <th style="width: 10%;">TTL & Gender</th>
                <th style="width: 13%;">Kontak & Domisili</th>
                <th style="width: 13%;">Lisensi Kepelatihan</th>
                <th style="width: 14%;">Cabang Olahraga</th>
                <th style="width: 20%;">Nomor & Spesialisasi</th>
                <th style="width: 14%;">Pendidikan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pelatihsPdf as $index => $pelatih)
                @php
                    $isKtpSama = ($pelatih->provinsi_kode == $pelatih->ktp_provinsi_kode && 
                                  $pelatih->kabupaten_kode == $pelatih->ktp_kabupaten_kode && 
                                  $pelatih->kecamatan_kode == $pelatih->ktp_kecamatan_kode && 
                                  $pelatih->desa_kode == $pelatih->ktp_desa_kode && 
                                  $pelatih->alamat_detail == $pelatih->ktp_alamat_detail) || empty($pelatih->ktp_provinsi_kode);
                    
                    $mergedCabors = collect();
                    if ($pelatih->cabors) { foreach ($pelatih->cabors as $c) { $mergedCabors->push($c); } }
                    if ($pelatih->spesialisasis) {
                        foreach ($pelatih->spesialisasis as $sp) {
                            if ($sp->nomor && $sp->nomor->cabor) { $mergedCabors->push($sp->nomor->cabor); }
                        }
                    }
                    $uniqueCabors = $mergedCabors->unique('id');
                    $hasCabor = $uniqueCabors->count() > 0;
                    
                    $totalRows = $hasCabor ? $uniqueCabors->count() : 1;
                    $isFirstRow = true;
                    $bgColor = $index % 2 == 0 ? '' : 'bg-light-gray';

                    $firstPivot = $pelatih->cabors && $pelatih->cabors->first() ? $pelatih->cabors->first()->pivot : null;
                    $mID = $firstPivot ? $firstPivot->master_lisensi_id : null;
                    $lisensiSpesifik = $firstPivot ? $firstPivot->nama_lisensi_spesifik : null;
                    $masterLisensi = $mID ? \App\Models\MasterLisensi::find($mID) : null;
                @endphp

                @if(!$hasCabor)
                    <tr class="{{ $bgColor }}">
                        <td class="text-center align-middle">{{ $index + 1 }}</td>
                        <td class="align-top">
                            <strong style="font-size: 9.5px;">{{ $pelatih->nama_lengkap }}</strong><br>
                            Kode: {{ $pelatih->kode_pelatih ?? '-' }}<br>
                            NIK: {{ $pelatih->nik ?? '-' }}<br>
                            Agama: {{ $pelatih->agama ?? '-' }}<br>
                            Akun: <strong>{{ $pelatih->user ? 'Aktif' : 'Tanpa Akun' }}</strong>
                        </td>
                        <td class="align-top">
                            Gender: {{ ucfirst($pelatih->gender) }}<br>
                            TTL: {{ $pelatih->tempat_lahir ?? '-' }}, <br>
                            {{ $pelatih->tanggal_lahir ? date('d/m/Y', strtotime($pelatih->tanggal_lahir)) : '-' }}<br>
                            Usia: {{ $pelatih->tanggal_lahir ? \Carbon\Carbon::parse($pelatih->tanggal_lahir)->age . ' Thn' : '-' }}
                        </td>
                        <td class="align-top">
                            HP: {{ $pelatih->nomor_hp ?? '-' }}<br>
                            <strong>Domisili:</strong><br>
                            {{ $pelatih->alamat_detail ?? '-' }}<br>
                            <i>{{ $pelatih->kabupaten?->nama ?? '' }}</i>
                        </td>
                        <td class="text-center align-middle">
                            @if($masterLisensi || $lisensiSpesifik)
                                @if($masterLisensi) <strong>{{ $masterLisensi->jenjang_level }}</strong><br> @endif
                                @if($lisensiSpesifik) <i>{{ $lisensiSpesifik }}</i> @endif
                            @else
                                -
                            @endif
                        </td>
                        
                        <td colspan="2" class="text-center align-middle" style="color:#555;">
                            <i>Belum ada cabang olahraga binaan</i>
                        </td>
                        
                        <td class="text-center align-middle">
                            {{ $pelatih->pendidikan_terakhir ?? '-' }}
                        </td>
                    </tr>
                @else
                    @foreach($uniqueCabors as $cabor)
                        <tr class="{{ $bgColor }}">
                            @if($isFirstRow)
                                <td class="text-center align-middle" rowspan="{{ $totalRows }}">{{ $index + 1 }}</td>
                                <td class="align-top" rowspan="{{ $totalRows }}">
                                    <strong style="font-size: 9.5px;">{{ $pelatih->nama_lengkap }}</strong><br>
                                    Kode: {{ $pelatih->kode_pelatih ?? '-' }}<br>
                                    NIK: {{ $pelatih->nik ?? '-' }}<br>
                                    Agama: {{ $pelatih->agama ?? '-' }}<br>
                                    Akun: <strong>{{ $pelatih->user ? 'Aktif' : 'Tanpa Akun' }}</strong>
                                </td>
                                <td class="align-top" rowspan="{{ $totalRows }}">
                                    Gender: {{ ucfirst($pelatih->gender) }}<br>
                                    TTL: {{ $pelatih->tempat_lahir ?? '-' }}, <br>
                                    {{ $pelatih->tanggal_lahir ? date('d/m/Y', strtotime($pelatih->tanggal_lahir)) : '-' }}<br>
                                    Usia: {{ $pelatih->tanggal_lahir ? \Carbon\Carbon::parse($pelatih->tanggal_lahir)->age . ' Thn' : '-' }}
                                </td>
                                <td class="align-top" rowspan="{{ $totalRows }}">
                                    HP: {{ $pelatih->nomor_hp ?? '-' }}<br>
                                    <strong>Domisili:</strong><br>
                                    {{ $pelatih->alamat_detail ?? '-' }}<br>
                                    <i>{{ $pelatih->kabupaten?->nama ?? '' }}</i>
                                </td>
                                <td class="text-center align-middle" rowspan="{{ $totalRows }}">
                                    @if($masterLisensi || $lisensiSpesifik)
                                        @if($masterLisensi) <strong>{{ $masterLisensi->jenjang_level }}</strong><br> @endif
                                        @if($lisensiSpesifik) <i>{{ $lisensiSpesifik }}</i> @endif
                                    @else
                                        -
                                    @endif
                                </td>
                            @endif

                            <td class="text-center align-middle">[{{ $cabor->pengurusPb->nama_singkat ?? '-' }}] {{ $cabor->nama_cabor }}</td>

                            <td class="align-top">
                                @php
                                    $mergedNomors = collect();
                                    if($pelatih->nomors) {
                                        foreach($pelatih->nomors->where('cabor_id', $cabor->id) as $n) { $mergedNomors->push($n); }
                                    }
                                    if($pelatih->spesialisasis) {
                                        foreach($pelatih->spesialisasis as $sp) {
                                            if($sp->nomor && $sp->nomor->cabor_id == $cabor->id) { $mergedNomors->push($sp->nomor); }
                                        }
                                    }
                                    $uniqueNomors = $mergedNomors->unique('id');
                                @endphp
                                
                                @if($uniqueNomors->count() > 0)
                                    <ul class="list-custom">
                                        @foreach($uniqueNomors as $nomor)
                                            <li>
                                                <strong>{{ $nomor->no_cabor }}</strong>
                                                @php
                                                    $relatedSpesialis = $pelatih->spesialisasis ? $pelatih->spesialisasis->where('cabor_nomor_id', $nomor->id)->unique('id') : collect();
                                                @endphp
                                                @if($relatedSpesialis->count() > 0)
                                                    <div class="ml-2">
                                                        @foreach($relatedSpesialis as $spesialis)
                                                            - {{ $spesialis->spesialis }}<br>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <div class="text-center" style="color: #777; margin-top: 4px;"><i>-</i></div>
                                @endif
                            </td>

                            @if($isFirstRow)
                                <td class="text-center align-middle" rowspan="{{ $totalRows }}">{{ $pelatih->pendidikan_terakhir ?? '-' }}</td>
                            @endif
                        </tr>
                        @php $isFirstRow = false; @endphp
                    @endforeach
                @endif
                
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 15px; font-size: 10px;">Tidak ada data Pelatih yang sesuai dengan filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>