<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FisikExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $atlets;
    protected $tahun;
    protected $masterItems;

    public function __construct($atlets, $tahun = null)
    {
        $this->atlets = $atlets;
        $this->tahun = $tahun;

        $atletIds = $atlets->pluck('id')->toArray();
        $queryItemIds = DB::table('atlet_tes_fisik_umum_nilai')
            ->join('atlet_tes_periode_fisik_umum', 'atlet_tes_fisik_umum_nilai.periode_id', '=', 'atlet_tes_periode_fisik_umum.id')
            ->whereIn('atlet_tes_fisik_umum_nilai.atlet_id', $atletIds);

        if ($this->tahun) {
            $queryItemIds->whereYear('atlet_tes_periode_fisik_umum.tanggal_tes', $this->tahun);
        }

        $itemIds = $queryItemIds->pluck('atlet_tes_fisik_umum_nilai.item_id')->unique()->toArray();
        
        $this->masterItems = DB::table('tes_fisik_umum_item')->whereIn('id', $itemIds)->orderBy('id', 'asc')->get();
    }

    public function collection()
    {
        return $this->atlets;
    }

    public function headings(): array
    {
        $headers = ['No', 'Nama Atlet', 'Kode Atlet', 'Cabor / Spesialisasi', 'Tanggal Tes'];
        
        foreach ($this->masterItems as $item) {
            $headers[] = $item->nama_item;
        }
        
        return $headers;
    }

    public function map($atlet): array
    {
        static $no = 0; $no++;

        $queryPeriode = DB::table('atlet_tes_periode_fisik_umum')->where('atlet_id', $atlet->id);
        if ($this->tahun) {
            $queryPeriode->whereYear('tanggal_tes', $this->tahun);
        }
        $periode = $queryPeriode->orderBy('tanggal_tes', 'desc')->first();

        $caborSpesialisasi = '';
        if ($atlet->cabors && $atlet->cabors->count() > 0) {
            $caborSpesialisasi = $atlet->cabors->pluck('nama_cabor')->implode(', ');
        }
        if ($atlet->spesialisasis && $atlet->spesialisasis->count() > 0) {
            $caborSpesialisasi .= ' (' . $atlet->spesialisasis->pluck('spesialis')->implode(' / ') . ')';
        }

        $row = [
            $no,
            $atlet->nama_lengkap,
            $atlet->kode_atlet ?? '-',
            $caborSpesialisasi ?: '-',
            $periode ? \Carbon\Carbon::parse($periode->tanggal_tes)->format('d-m-Y') : '-'
        ];

        $nilaiAtlet = [];
        if ($periode) {
            $records = DB::table('atlet_tes_fisik_umum_nilai')->where('periode_id', $periode->id)->get();
            foreach ($records as $rec) {
                $nilaiAtlet[$rec->item_id] = $rec->nilai . ($rec->satuan ? ' ' . $rec->satuan : '');
            }
        }

        foreach ($this->masterItems as $item) {
            $row[] = isset($nilaiAtlet[$item->id]) ? $nilaiAtlet[$item->id] : '-';
        }

        return $row;
    }

    public function styles(Worksheet $sheet)
    {
        return [ 1 => ['font' => ['bold' => true]] ];
    }
}