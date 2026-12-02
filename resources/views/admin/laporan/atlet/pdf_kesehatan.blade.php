{{-- resources/views/admin/laporan/atlet/pdf_kesehatan.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Tes Kesehatan Atlet</title>
    <style>
        @page { size: legal landscape; margin: 10mm; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 9px; color: #111; }
        .kop-surat { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 0.5px solid #555; padding: 5px; vertical-align: middle; }
        th { background-color: #e2e8f0; font-weight: bold; text-align: center; }
        .text-center { text-align: center; }
        .text-start { text-align: left; }
        tbody tr:nth-child(even) { background-color: #f8fafc; }
        .catatan { color: #d32f2f; font-style: italic; font-size: 8px; }
    </style>
</head>
<body>
    <div class="kop-surat">
        <h2 style="margin: 0;">LAPORAN REKAPITULASI HASIL TES KESEHATAN ATLET</h2>
        <h3 style="margin: 2px 0;">SIMAKS DISPORA PROVINSI KALIMANTAN SELATAN</h3>
        <p style="margin:0; font-size:10px;">
            @if(!empty($tahun)) Filter Tahun: <b>{{ $tahun }}</b> | @endif 
            Tanggal Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 3%;">No</th>
                <th class="text-start" style="width: 18%;">Profil Atlet</th>
                <th style="width: 10%;">Tanggal Tes</th>
                <th style="width: 12%;">Rekomendasi</th>
                <th class="text-start" style="width: 20%;">Item Pemeriksaan</th>
                <th style="width: 15%;">Hasil & Catatan</th>
                <th class="text-start" style="width: 22%;">Anjuran / Dokter</th>
            </tr>
        </thead>
        <tbody>
            @php $globalNo = 1; @endphp
            @forelse ($atletsExport as $atlet)
                @php
                    $queryPeriode = \Illuminate\Support\Facades\DB::table('atlet_tes_kesehatan')->where('atlet_id', $atlet->id);
                    if (!empty($tahun)) { $queryPeriode->whereYear('tanggal_tes', $tahun); }
                    $periode = $queryPeriode->orderBy('tanggal_tes', 'desc')->first();

                    // Ambil detail tes (sekitar 30 item per atlet)
                    $details = collect();
                    if ($periode) {
                        $details = \Illuminate\Support\Facades\DB::table('atlet_tes_kesehatan_detail')
                            ->join('tes_kesehatan_item', 'atlet_tes_kesehatan_detail.tes_kesehatan_item_id', '=', 'tes_kesehatan_item.id')
                            ->where('atlet_tes_kesehatan_id', $periode->id)
                            ->select('tes_kesehatan_item.nama_item', 'atlet_tes_kesehatan_detail.hasil', 'atlet_tes_kesehatan_detail.catatan')
                            ->orderBy('tes_kesehatan_item.id', 'asc')
                            ->get();
                    }
                    
                    $rowspan = $details->count() > 0 ? $details->count() : 1;
                @endphp

                @if($details->count() > 0)
                    @foreach($details as $index => $det)
                        <tr>
                            @if($index == 0)
                                <td rowspan="{{ $rowspan }}" class="text-center" style="background-color: #fff;">{{ $globalNo++ }}</td>
                                <td rowspan="{{ $rowspan }}" style="background-color: #fff;">
                                    <b>{{ $atlet->nama_lengkap }}</b><br>
                                    <span style="color:#555; font-size:8px;">{{ $atlet->kode_atlet ?? '-' }}</span><br>
                                    <span style="color:#0d6efd; font-size:8px;">
                                        @if(isset($atlet->cabors) && count($atlet->cabors) > 0)
                                            {{ $atlet->cabors->pluck('nama_cabor')->implode(', ') }}
                                        @else
                                            -
                                        @endif
                                    </span>
                                </td>
                                <td rowspan="{{ $rowspan }}" class="text-center" style="background-color: #fff;">{{ \Carbon\Carbon::parse($periode->tanggal_tes)->format('d M Y') }}</td>
                                <td rowspan="{{ $rowspan }}" class="text-center" style="background-color: #fff;"><b>{{ $periode->rekomendasi ?? '-' }}</b></td>
                            @endif
                            
                            <td class="text-start">{{ $det->nama_item }}</td>
                            <td class="text-center">
                                <b>{{ $det->hasil ?: '-' }}</b>
                                @if(!empty($det->catatan))
                                    <br><span class="catatan">({{ $det->catatan }})</span>
                                @endif
                            </td>

                            @if($index == 0)
                                <td rowspan="{{ $rowspan }}" class="text-start" style="background-color: #fff;">
                                    @if(!empty($periode->anjuran)) <b>Anjuran:</b> <br>{{ $periode->anjuran }}<br><br> @endif
                                    <i style="color:#555;">Dr: {{ $periode->pemeriksa ?? '-' }}</i>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td class="text-center">{{ $globalNo++ }}</td>
                        <td>
                            <b>{{ $atlet->nama_lengkap }}</b><br>
                            <span style="color:#555; font-size:8px;">{{ $atlet->kode_atlet ?? '-' }}</span><br>
                            <span style="color:#0d6efd; font-size:8px;">
                                @if(isset($atlet->cabors) && count($atlet->cabors) > 0)
                                    {{ $atlet->cabors->pluck('nama_cabor')->implode(', ') }}
                                @else
                                    -
                                @endif
                            </span>
                        </td>
                        <td class="text-center">-</td>
                        <td class="text-center">-</td>
                        <td colspan="2" class="text-center" style="color: #999; font-style:italic;">Belum ada rekam tes kesehatan</td>
                        <td class="text-center">-</td>
                    </tr>
                @endif
            @empty
                <tr>
                    <td colspan="7" class="text-center">Pencarian tidak ditemukan / Belum ada data atlet</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>