<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PsikologiExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $atlets;
    protected $tahun;
    protected $masterItems;

    public function __construct($atlets, $tahun = null)
    {
        $this->atlets = $atlets;
        $this->tahun = $tahun;

        $atletIds = $atlets->pluck('id')->toArray();
        
        $queryItemIds = DB::table('atlet_tes_psikologi_detail')
            ->join('atlet_tes_psikologi', 'atlet_tes_psikologi_detail.atlet_tes_psikologi_id', '=', 'atlet_tes_psikologi.id')
            ->whereIn('atlet_tes_psikologi.atlet_id', $atletIds);

        if ($this->tahun) { 
            $queryItemIds->whereYear('atlet_tes_psikologi.tanggal_tes', $this->tahun); 
        }

        $itemIds = $queryItemIds->pluck('atlet_tes_psikologi_detail.tes_psikologi_item_id')->unique()->toArray();
        $this->masterItems = DB::table('tes_psikologi_item')->whereIn('id', $itemIds)->orderBy('id', 'asc')->get();
    }

    public function collection() { 
        return $this->atlets; 
    }

    public function headings(): array
    {
        $headers = ['No', 'Nama Atlet', 'Cabor', 'Tanggal Tes', 'Pemeriksa', 'Total Skor', 'Persentase (%)', 'Rekomendasi'];
        foreach ($this->masterItems as $item) { 
            $headers[] = $item->nama_item; 
        }
        array_push($headers, 'Kelebihan', 'Kekurangan', 'Saran Pengembangan');
        
        return $headers;
    }

    private function getLabel($skor) {
        switch($skor) {
            case 1: return 'Kurang';
            case 2: return 'Cukup';
            case 3: return 'Cukup Baik';
            case 4: return 'Baik';
            default: return '';
        }
    }

    public function map($atlet): array
    {
        static $no = 0; $no++;

        $queryPeriode = DB::table('atlet_tes_psikologi')->where('atlet_id', $atlet->id);
        if ($this->tahun) { 
            $queryPeriode->whereYear('tanggal_tes', $this->tahun); 
        }
        $periode = $queryPeriode->orderBy('tanggal_tes', 'desc')->first();

        $cabor = (isset($atlet->cabors) && count($atlet->cabors) > 0) ? $atlet->cabors->pluck('nama_cabor')->implode(', ') : '-';

        $row = [
            $no, 
            $atlet->nama_lengkap, 
            $cabor,
            $periode ? \Carbon\Carbon::parse($periode->tanggal_tes)->format('d-m-Y') : '-',
            $periode ? ($periode->pemeriksa ?? '-') : '-',
            $periode ? ($periode->total_skor ? floatval($periode->total_skor) : '-') : '-',
            $periode ? ($periode->persentase ? floatval($periode->persentase) . '%' : '-') : '-',
            $periode ? ($periode->rekomendasi ?? '-') : '-'
        ];

        $nilaiAtlet = [];
        if ($periode) {
            $records = DB::table('atlet_tes_psikologi_detail')->where('atlet_tes_psikologi_id', $periode->id)->get();
            foreach ($records as $rec) {
                $label = $this->getLabel($rec->hasil);
                $teks = $label . ' (' . $rec->hasil . ')';
                
                if (!empty($rec->catatan)) {
                    $teks .= " \nCatatan: " . $rec->catatan;
                }
                
                $nilaiAtlet[$rec->tes_psikologi_item_id] = $teks;
            }
        }

        foreach ($this->masterItems as $item) {
            $row[] = $nilaiAtlet[$item->id] ?? '-';
        }

        array_push(
            $row, 
            $periode ? ($periode->kelebihan ?? '-') : '-', 
            $periode ? ($periode->kekurangan ?? '-') : '-', 
            $periode ? ($periode->saran_pengembangan ?? '-') : '-'
        );

        return $row;
    }

    public function styles(Worksheet $sheet) { 
        $sheet->getStyle('1:1')->getFont()->setBold(true);
        $sheet->getStyle('I:ZZ')->getAlignment()->setWrapText(true); 
        return [];
    }
}