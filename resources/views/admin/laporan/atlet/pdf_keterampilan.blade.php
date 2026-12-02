{{-- resources/views/admin/laporan/atlet/pdf_keterampilan.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Tes Keterampilan Cabor</title>
    <style>
        @page { size: legal landscape; margin: 10mm; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 10px; color: #111; }
        .kop-surat { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 0.5px solid #555; padding: 5px; vertical-align: middle; }
        th { background-color: #e2e8f0; font-weight: bold; text-align: center; }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
    </style>
</head>
<body>
    <div class="kop-surat">
        <h2 style="margin: 0;">LAPORAN REKAPITULASI TES KETERAMPILAN CABOR ATLET</h2>
        <h3 style="margin: 2px 0;">SIMAKS DISPORA PROVINSI KALIMANTAN SELATAN</h3>
        <p style="margin:0; font-size:10px;">
            @if(request('tahun_keterampilan')) Filter Tahun: <b>{{ request('tahun_keterampilan') }}</b> | @endif 
            Tanggal Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th rowspan="2" style="width: 3%;">No</th>
                <th rowspan="2" style="width: 20%;" class="text-left">Profil Atlet</th>
                <th rowspan="2" style="width: 15%;" class="text-left">Cabor / Spesialisasi</th>
                <th rowspan="2" style="width: 10%;">Tanggal Tes</th>
                <th colspan="3">Detail Hasil Tes Keterampilan</th>
                <th rowspan="2" style="width: 10%;">Dokumen</th>
            </tr>
            <tr>
                <th style="width: 22%;">Item Tes</th>
                <th style="width: 10%;">Nilai</th>
                <th style="width: 10%;">Satuan</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @forelse ($atletsExport as $atlet)
                @php
                    $queryPeriode = \Illuminate\Support\Facades\DB::table('atlet_keterampilan_periode')->where('atlet_id', $atlet->id);
                    if (request('tahun_keterampilan')) { $queryPeriode->whereYear('tanggal_tes', request('tahun_keterampilan')); }
                    $periode = $queryPeriode->orderBy('tanggal_tes', 'desc')->first();

                    $hasilTes = collect();
                    $dokCount = 0;
                    if ($periode) {
                        $hasilTes = \Illuminate\Support\Facades\DB::table('atlet_hasil_keterampilan')
                            ->join('tes_keterampilan', 'atlet_hasil_keterampilan.item_id', '=', 'tes_keterampilan.id')
                            ->where('atlet_hasil_keterampilan.periode_id', $periode->id)
                            ->select('tes_keterampilan.nama_keterampilan', 'tes_keterampilan.satuan', 'atlet_hasil_keterampilan.nilai')
                            ->get();
                        
                        $dokCount = \Illuminate\Support\Facades\DB::table('atlet_keterampilan_dokumen')->where('periode_id', $periode->id)->count();
                    }
                    $rowCount = $hasilTes->count() > 0 ? $hasilTes->count() : 1;
                @endphp

                <tr>
                    <td class="text-center" rowspan="{{ $rowCount }}">{{ $no++ }}</td>
                    <td rowspan="{{ $rowCount }}">
                        <b>{{ $atlet->nama_lengkap }}</b><br>
                        <span style="color:#555; font-size:8px;">{{ $atlet->kode_atlet ?? '-' }}</span>
                    </td>
                    <td rowspan="{{ $rowCount }}">
                        @if($atlet->cabors && $atlet->cabors->count() > 0)
                            <b>{{ $atlet->cabors->pluck('nama_cabor')->implode(', ') }}</b>
                        @else
                            -
                        @endif
                        <br><i style="color:#555; font-size:8px;">{{ $atlet->spesialisasis->pluck('spesialis')->implode(' / ') }}</i>
                    </td>
                    <td class="text-center" rowspan="{{ $rowCount }}">{{ $periode ? \Carbon\Carbon::parse($periode->tanggal_tes)->format('d-m-Y') : '-' }}</td>
                    
                    @if($hasilTes->count() > 0)
                        <td>{{ $hasilTes[0]->nama_keterampilan }}</td>
                        <td class="text-center fw-bold">{{ $hasilTes[0]->nilai }}</td>
                        <td class="text-center" style="color:#555;">{{ $hasilTes[0]->satuan ?: '-' }}</td>
                    @else
                        <td colspan="3" class="text-center">-</td>
                    @endif

                    <td class="text-center" rowspan="{{ $rowCount }}">{{ $dokCount > 0 ? 'Ada ('.$dokCount.')' : '-' }}</td>
                </tr>

                @if($hasilTes->count() > 1)
                    @for($i = 1; $i < $hasilTes->count(); $i++)
                        <tr>
                            <td>{{ $hasilTes[$i]->nama_keterampilan }}</td>
                            <td class="text-center fw-bold">{{ $hasilTes[$i]->nilai }}</td>
                            <td class="text-center" style="color:#555;">{{ $hasilTes[$i]->satuan ?: '-' }}</td>
                        </tr>
                    @endfor
                @endif
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>