{{-- resources/views/admin/laporan/tp/pdf.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Tenaga Pendukung</title>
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
        <h2>LAPORAN REKAPITULASI DATA LENGKAP TENAGA PENDUKUNG</h2>
        <h3>SIMAKS DISPORA PROVINSI KALIMANTAN SELATAN</h3>
        <p>Tanggal Cetak Dokumen: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 2%;">No</th>
                <th style="width: 14%;">Identitas Personal</th>
                <th style="width: 10%;">TTL & Gender</th>
                <th style="width: 12%;">Kontak & Domisili</th>
                <th style="width: 11%;">Peran / Profesi</th>
                <th style="width: 10%;">Pengurus Besar</th>
                <th style="width: 12%;">Cabang Olahraga</th>
                <th style="width: 16%;">Nomor & Spesialisasi</th>
                <th style="width: 13%;">Pend. & Sertifikasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tpPdf as $index => $tp)
                @php
                    $isKtpSama = ($tp->provinsi_kode == $tp->ktp_provinsi_kode && 
                                  $tp->kabupaten_kode == $tp->ktp_kabupaten_kode && 
                                  $tp->kecamatan_kode == $tp->ktp_kecamatan_kode && 
                                  $tp->desa_kode == $tp->ktp_desa_kode && 
                                  $tp->alamat_detail == $tp->ktp_alamat_detail) || empty($tp->ktp_provinsi_kode);
                    
                    $hasCabor = $tp->cabors && $tp->cabors->count() > 0;
                    $totalRows = $hasCabor ? $tp->cabors->count() : 1;
                    
                    $isFirstTpRow = true;
                    
                    $bgColor = $index % 2 == 0 ? '' : 'bg-light-gray';
                @endphp

                @if(!$hasCabor)
                    <tr class="{{ $bgColor }}">
                        <td class="text-center align-middle">{{ $index + 1 }}</td>
                        <td class="align-top">
                            <strong style="font-size: 9.5px;">{{ $tp->nama_lengkap }}</strong><br>
                            Kode: {{ $tp->kode_pendukung ?? '-' }}<br>
                            NIK: {{ $tp->nik ?? '-' }}<br>
                            Agama: {{ $tp->agama ?? '-' }}<br>
                            Akun: <strong>{{ ucfirst($tp->status) }}</strong>
                        </td>
                        <td class="align-top">
                            Gender: {{ ucfirst($tp->gender) }}<br>
                            TTL: {{ $tp->tempat_lahir ?? '-' }}, <br>
                            {{ $tp->tanggal_lahir ? date('d/m/Y', strtotime($tp->tanggal_lahir)) : '-' }}<br>
                            Usia: {{ $tp->tanggal_lahir ? \Carbon\Carbon::parse($tp->tanggal_lahir)->age . ' Thn' : '-' }}
                        </td>
                        <td class="align-top">
                            HP: {{ $tp->nomor_hp ?? '-' }}<br>
                            <strong>Domisili:</strong><br>
                            {{ $tp->alamat_detail ?? '-' }}<br>
                            <i>{{ $tp->kabupaten?->nama ?? '' }}</i>
                        </td>
                        <td class="text-center align-middle">
                            <strong>{{ $tp->peran }}</strong>
                        </td>
                        
                        <td colspan="3" class="text-center align-middle" style="color:#555;">
                            <i>Berlaku Umum (Semua Pengurus Besar & Cabor)</i>
                        </td>
                        
                        <td class="align-top">
                            <strong>Pend:</strong> {{ $tp->pendidikan_terakhir ?? '-' }}<br><br>
                            <strong>Sertifikasi:</strong><br>
                            {{ $tp->sertifikasi ?? '-' }}
                        </td>
                    </tr>
                @else
                    @php
                        $groupedByPB = $tp->cabors->groupBy('pengurus_pbs_id');
                    @endphp

                    @foreach($groupedByPB as $pbId => $caborsInPb)
                        @php $caborLoopIndex = 0; @endphp
                        
                        @foreach($caborsInPb as $cabor)
                            <tr class="{{ $bgColor }}">
                                
                                @if($isFirstTpRow)
                                    <td class="text-center align-middle" rowspan="{{ $totalRows }}">{{ $index + 1 }}</td>
                                    
                                    <td class="align-top" rowspan="{{ $totalRows }}">
                                        <strong style="font-size: 9.5px;">{{ $tp->nama_lengkap }}</strong><br>
                                        Kode: {{ $tp->kode_pendukung ?? '-' }}<br>
                                        NIK: {{ $tp->nik ?? '-' }}<br>
                                        Agama: {{ $tp->agama ?? '-' }}<br>
                                        Akun: <strong>{{ ucfirst($tp->status) }}</strong>
                                    </td>
                                    
                                    <td class="align-top" rowspan="{{ $totalRows }}">
                                        Gender: {{ ucfirst($tp->gender) }}<br>
                                        TTL: {{ $tp->tempat_lahir ?? '-' }}, <br>
                                        {{ $tp->tanggal_lahir ? date('d/m/Y', strtotime($tp->tanggal_lahir)) : '-' }}<br>
                                        Usia: {{ $tp->tanggal_lahir ? \Carbon\Carbon::parse($tp->tanggal_lahir)->age . ' Thn' : '-' }}
                                    </td>
                                    
                                    <td class="align-top" rowspan="{{ $totalRows }}">
                                        HP: {{ $tp->nomor_hp ?? '-' }}<br>
                                        <strong>Domisili:</strong><br>
                                        {{ $tp->alamat_detail ?? '-' }}<br>
                                        <i>{{ $tp->kabupaten?->nama ?? '' }}</i>
                                    </td>
                                    
                                    <td class="text-center align-middle" rowspan="{{ $totalRows }}">
                                        <strong>{{ $tp->peran }}</strong>
                                    </td>
                                @endif

                                @if($caborLoopIndex == 0)
                                    <td class="text-center align-middle" rowspan="{{ $caborsInPb->count() }}">
                                        <strong>{{ $cabor->pengurusPb->nama_singkat ?? 'Tanpa PB' }}</strong>
                                    </td>
                                @endif

                                <td class="text-center align-middle">{{ $cabor->nama_cabor }}</td>

                                <td class="align-top">
                                    @php
                                        $relatedNomors = $tp->nomors ? $tp->nomors->where('cabor_id', $cabor->id) : collect();
                                    @endphp
                                    @if($relatedNomors->count() > 0)
                                        <ul class="list-custom">
                                            @foreach($relatedNomors as $nomor)
                                                <li>
                                                    <strong>{{ $nomor->no_cabor }}</strong>
                                                    @php
                                                        $relatedSpesialis = $tp->spesialisasis ? $tp->spesialisasis->where('cabor_nomor_id', $nomor->id) : collect();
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
                                        <div class="text-center" style="color: #777; margin-top: 4px;"><i>Semua Nomor</i></div>
                                    @endif
                                </td>

                                @if($isFirstTpRow)
                                    <td class="align-top" rowspan="{{ $totalRows }}">
                                        <strong>Pend:</strong> {{ $tp->pendidikan_terakhir ?? '-' }}<br><br>
                                        <strong>Sertifikasi:</strong><br>
                                        {{ $tp->sertifikasi ?? '-' }}
                                    </td>
                                @endif

                            </tr>
                            @php 
                                $isFirstTpRow = false; 
                                $caborLoopIndex++;
                            @endphp
                        @endforeach
                    @endforeach
                @endif
                
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 15px; font-size: 10px;">Tidak ada data Tenaga Pendukung yang sesuai dengan filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>