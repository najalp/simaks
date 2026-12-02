{{-- resources/views/admin/laporan/atlet/pdf_fisik.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Tes Fisik Umum</title>
    <style>
        @page { size: legal landscape; margin: 10mm; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 9px; color: #111; }
        .kop-surat { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 0.5px solid #555; padding: 5px; vertical-align: middle; }
        th { background-color: #e2e8f0; font-weight: bold; text-align: center; }
        .text-center { text-align: center; }
        tbody tr:nth-child(even) { background-color: #f8fafc; }
    </style>
</head>
<body>
    <div class="kop-surat">
        <h2 style="margin: 0;">LAPORAN REKAPITULASI TES FISIK UMUM ATLET</h2>
        <h3 style="margin: 2px 0;">SIMAKS DISPORA PROVINSI KALIMANTAN SELATAN</h3>
        <p style="margin:0; font-size:10px;">
            @if(request('tahun_fisik')) Filter Tahun: <b>{{ request('tahun_fisik') }}</b> | @endif 
            Tanggal Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}
        </p>
    </div>

    @php
        $atletIds = $atletsExport->pluck('id')->toArray();
        $queryItemIds = \Illuminate\Support\Facades\DB::table('atlet_tes_fisik_umum_nilai')
                    ->join('atlet_tes_periode_fisik_umum', 'atlet_tes_fisik_umum_nilai.periode_id', '=', 'atlet_tes_periode_fisik_umum.id')
                    ->whereIn('atlet_tes_fisik_umum_nilai.atlet_id', $atletIds);
                    
        if (request('tahun_fisik')) { $queryItemIds->whereYear('atlet_tes_periode_fisik_umum.tanggal_tes', request('tahun_fisik')); }
        
        $itemIds = $queryItemIds->pluck('atlet_tes_fisik_umum_nilai.item_id')->unique()->toArray();
        $masterItems = \Illuminate\Support\Facades\DB::table('tes_fisik_umum_item')->whereIn('id', $itemIds)->orderBy('id', 'asc')->get();
    @endphp

    <table>
        <thead>
            <tr>
                <th rowspan="2" style="width: 3%;">No</th>
                <th rowspan="2" style="width: 15%; text-align:left;">Profil Atlet</th>
                <th rowspan="2" style="width: 15%; text-align:left;">Cabor / Spesialisasi</th>
                <th rowspan="2" style="width: 10%;">Tanggal Tes</th>
                @if($masterItems->count() > 0)
                    <th colspan="{{ $masterItems->count() }}">Detail Hasil Tes Fisik (Nilai)</th>
                @else
                    <th rowspan="2">Detail Hasil Tes Fisik (Nilai)</th>
                @endif
            </tr>
            <tr>
                @if($masterItems->count() > 0)
                    @foreach($masterItems as $item)
                        <th>{{ $item->nama_item }}</th>
                    @endforeach
                @endif
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @forelse ($atletsExport as $atlet)
                @php
                    $queryPeriode = \Illuminate\Support\Facades\DB::table('atlet_tes_periode_fisik_umum')->where('atlet_id', $atlet->id);
                    if (request('tahun_fisik')) { $queryPeriode->whereYear('tanggal_tes', request('tahun_fisik')); }
                    $periode = $queryPeriode->orderBy('tanggal_tes', 'desc')->first();

                    $nilaiAtlet = [];
                    if ($periode) {
                        $records = \Illuminate\Support\Facades\DB::table('atlet_tes_fisik_umum_nilai')->where('periode_id', $periode->id)->get();
                        foreach($records as $rec) {
                            $nilaiAtlet[$rec->item_id] = $rec->nilai . ($rec->satuan ? ' '.$rec->satuan : '');
                        }
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $no++ }}</td>
                    <td>
                        <b>{{ $atlet->nama_lengkap }}</b><br>
                        <span style="color:#555; font-size:8px;">{{ $atlet->kode_atlet ?? '-' }}</span>
                    </td>
                    <td>
                        @if($atlet->cabors && $atlet->cabors->count() > 0)
                            <b>{{ $atlet->cabors->pluck('nama_cabor')->implode(', ') }}</b>
                        @else
                            -
                        @endif
                        <br><i style="color:#555; font-size:8px;">{{ $atlet->spesialisasis->pluck('spesialis')->implode(' / ') }}</i>
                    </td>
                    <td class="text-center">{{ $periode ? \Carbon\Carbon::parse($periode->tanggal_tes)->format('d-m-Y') : '-' }}</td>
                    
                    @if($masterItems->count() > 0)
                        @foreach($masterItems as $item)
                            <td class="text-center fw-bold">
                                {{ isset($nilaiAtlet[$item->id]) ? $nilaiAtlet[$item->id] : '-' }}
                            </td>
                        @endforeach
                    @else
                        <td class="text-center">-</td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 4 + $masterItems->count() }}" class="text-center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>