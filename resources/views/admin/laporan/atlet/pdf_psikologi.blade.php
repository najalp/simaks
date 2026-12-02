{{-- resources/views/admin/laporan/atlet/pdf_psikologi.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Tes Psikologi Atlet</title>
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
        <h2 style="margin: 0;">LAPORAN REKAPITULASI HASIL TES PSIKOLOGI ATLET</h2>
        <h3 style="margin: 2px 0;">SIMAKS DISPORA PROVINSI KALIMANTAN SELATAN</h3>
        <p style="margin:0; font-size:10px;">
            @if(!empty($tahun)) Filter Tahun: <b>{{ $tahun }}</b> | @endif 
            Tanggal Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}
        </p>
    </div>

    @php
        if (!function_exists('getLabelPsikologiPdf')) {
            function getLabelPsikologiPdf($skor) {
                switch($skor) {
                    case 1: return 'Kurang';
                    case 2: return 'Cukup';
                    case 3: return 'Cukup Baik';
                    case 4: return 'Baik';
                    default: return '-';
                }
            }
        }
    @endphp

    <table>
        <thead>
            <tr>
                <th style="width: 3%;">No</th>
                <th class="text-start" style="width: 15%;">Profil Atlet</th>
                <th style="width: 15%;">Info Tes & Skor</th>
                <th style="width: 10%;">Rekomendasi</th>
                <th class="text-start" style="width: 20%;">Item Penilaian</th>
                <th style="width: 10%;">Hasil Skor</th>
                <th class="text-start" style="width: 27%;">Evaluasi Psikolog</th>
            </tr>
        </thead>
        <tbody>
            @php $globalNo = 1; @endphp
            @forelse ($atletsExport as $atlet)
                @php
                    $queryPeriode = \Illuminate\Support\Facades\DB::table('atlet_tes_psikologi')->where('atlet_id', $atlet->id);
                    if (!empty($tahun)) { $queryPeriode->whereYear('tanggal_tes', $tahun); }
                    $periode = $queryPeriode->orderBy('tanggal_tes', 'desc')->first();

                    $details = collect();
                    if ($periode) {
                        $details = \Illuminate\Support\Facades\DB::table('atlet_tes_psikologi_detail')
                            ->join('tes_psikologi_item', 'atlet_tes_psikologi_detail.tes_psikologi_item_id', '=', 'tes_psikologi_item.id')
                            ->where('atlet_tes_psikologi_id', $periode->id)
                            ->select('tes_psikologi_item.nama_item', 'atlet_tes_psikologi_detail.hasil', 'atlet_tes_psikologi_detail.catatan')
                            ->orderBy('tes_psikologi_item.id', 'asc')->get();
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
                                    <span style="color:#0d6efd; font-size:8px;">{{ (isset($atlet->cabors) && count($atlet->cabors) > 0) ? $atlet->cabors->pluck('nama_cabor')->implode(', ') : '-' }}</span>
                                </td>
                                <td rowspan="{{ $rowspan }}" class="text-center" style="background-color: #fff;">
                                    {{ \Carbon\Carbon::parse($periode->tanggal_tes)->format('d M Y') }}<br>
                                    <b>Skor: {{ floatval($periode->total_skor) }} ({{ floatval($periode->persentase) }}%)</b><br>
                                    <i style="color:#555; font-size:8px;">{{ $periode->pemeriksa }}</i>
                                </td>
                                <td rowspan="{{ $rowspan }}" class="text-center" style="background-color: #fff;"><b>{{ $periode->rekomendasi ?? '-' }}</b></td>
                            @endif
                            
                            <td class="text-start">{{ $det->nama_item }}</td>
                            <td class="text-center">
                                <b>{{ getLabelPsikologiPdf($det->hasil) }}</b> <span style="color:#777; font-size:8px;">({{ $det->hasil ?? 0 }})</span>
                                @if(!empty($det->catatan)) <br><span class="catatan">({{ $det->catatan }})</span> @endif
                            </td>

                            @if($index == 0)
                                <td rowspan="{{ $rowspan }}" class="text-start" style="background-color: #fff;">
                                    @if(!empty($periode->kelebihan)) <b>Kelebihan:</b><br>{{ $periode->kelebihan }}<br><br> @endif
                                    @if(!empty($periode->kekurangan)) <b>Kekurangan:</b><br>{{ $periode->kekurangan }}<br><br> @endif
                                    @if(!empty($periode->saran_pengembangan)) <b>Saran:</b><br>{{ $periode->saran_pengembangan }} @endif
                                </td>
                            @endif
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td class="text-center">{{ $globalNo++ }}</td>
                        <td><b>{{ $atlet->nama_lengkap }}</b></td>
                        <td class="text-center">-</td>
                        <td class="text-center">-</td>
                        <td colspan="2" class="text-center" style="color: #999; font-style:italic;">Belum ada data tes</td>
                        <td class="text-center">-</td>
                    </tr>
                @endif
            @empty
                <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>