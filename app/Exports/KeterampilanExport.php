<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class KeterampilanExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles, WithEvents
{
    protected $atlets;
    protected $tahun;
    
    protected $mergeCells = [];
    protected $totalRows = 2; 

    public function __construct($atlets, $tahun = null)
    {
        $this->atlets = $atlets;
        $this->tahun = $tahun;
    }

    public function headings(): array
    {
        return [
            ['No', 'Profil Atlet', 'Cabor / Spesialisasi', 'Tanggal Tes', 'Detail Hasil Tes Keterampilan Cabor', '', '', 'Dokumen Lampiran'],
            ['', '', '', '', 'Item Keterampilan', 'Nilai', 'Satuan', '']
        ];
    }

    public function array(): array
    {
        $rows = [];
        $currentRow = 3; 
        $no = 1;

        foreach ($this->atlets as $atlet) {
            $queryPeriode = DB::table('atlet_keterampilan_periode')->where('atlet_id', $atlet->id);
            if ($this->tahun) {
                $queryPeriode->whereYear('tanggal_tes', $this->tahun);
            }
            $periode = $queryPeriode->orderBy('tanggal_tes', 'desc')->first();

            $hasilTes = collect();
            $dokCount = 0;

            if ($periode) {
                $hasilTes = DB::table('atlet_hasil_keterampilan')
                    ->join('tes_keterampilan', 'atlet_hasil_keterampilan.item_id', '=', 'tes_keterampilan.id')
                    ->where('atlet_hasil_keterampilan.periode_id', $periode->id)
                    ->select('tes_keterampilan.nama_keterampilan', 'tes_keterampilan.satuan', 'atlet_hasil_keterampilan.nilai')
                    ->get();
                $dokCount = DB::table('atlet_keterampilan_dokumen')->where('periode_id', $periode->id)->count();
            }

            $rowCount = $hasilTes->count() > 0 ? $hasilTes->count() : 1;

            if ($rowCount > 1) {
                $endRow = $currentRow + $rowCount - 1;
                $this->mergeCells[] = "A{$currentRow}:A{$endRow}"; 
                $this->mergeCells[] = "B{$currentRow}:B{$endRow}"; 
                $this->mergeCells[] = "C{$currentRow}:C{$endRow}"; 
                $this->mergeCells[] = "D{$currentRow}:D{$endRow}"; 
                $this->mergeCells[] = "H{$currentRow}:H{$endRow}"; 
            }

            $caborStr = $atlet->cabors->pluck('nama_cabor')->implode(', ');
            $spesStr = $atlet->spesialisasis->pluck('spesialis')->implode(' / ');
            $caborFull = $caborStr ?: '-';
            if ($spesStr) $caborFull .= "\n(" . $spesStr . ")";

            $tglTes = $periode ? \Carbon\Carbon::parse($periode->tanggal_tes)->format('d-m-Y') : '-';
            $profil = $atlet->nama_lengkap . "\nID: " . ($atlet->kode_atlet ?? '-');
            $dokStr = $dokCount > 0 ? 'Ada' : '-';

            if ($hasilTes->count() > 0) {
                foreach ($hasilTes as $index => $tes) {
                    $satuan = $tes->satuan ?: '-';
                    
                    if ($index == 0) {
                        $rows[] = [$no++, $profil, $caborFull, $tglTes, $tes->nama_keterampilan, $tes->nilai, $satuan, $dokStr];
                    } else {
                        $rows[] = ['', '', '', '', $tes->nama_keterampilan, $tes->nilai, $satuan, ''];
                    }
                }
            } else {
                $rows[] = [$no++, $profil, $caborFull, $tglTes, '-', '-', '-', $dokStr];
            }

            $currentRow += $rowCount;
            $this->totalRows = $currentRow - 1;
        }

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            2 => ['font' => ['bold' => true]],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->mergeCells('A1:A2'); 
                $sheet->mergeCells('B1:B2'); 
                $sheet->mergeCells('C1:C2'); 
                $sheet->mergeCells('D1:D2'); 
                $sheet->mergeCells('E1:G1'); 
                $sheet->mergeCells('H1:H2'); 

                $sheet->getStyle('A1:H2')->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER);

                foreach ($this->mergeCells as $mergeRange) {
                    $sheet->mergeCells($mergeRange);
                }

                if ($this->totalRows >= 3) {
                    $sheet->getStyle("A3:H{$this->totalRows}")->getAlignment()
                        ->setVertical(Alignment::VERTICAL_TOP); 
                    
                    $sheet->getStyle("A3:A{$this->totalRows}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("D3:D{$this->totalRows}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("F3:H{$this->totalRows}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("B3:C{$this->totalRows}")->getAlignment()->setWrapText(true);
                }

                $sheet->getStyle("A1:H{$this->totalRows}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['argb' => 'FF000000'],
                        ],
                    ],
                ]);
            },
        ];
    }
}