<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PrestasiExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $atlets;

    public function __construct($atlets)
    {
        $this->atlets = $atlets;
    }

    public function collection()
    {
        $atletIds = $this->atlets->pluck('id');

        return DB::table('atlet_prestasis')
            ->join('atlets', 'atlet_prestasis.atlet_id', '=', 'atlets.id')
            ->leftJoin('rekam_jejak_kejuaraan', 'atlet_prestasis.rekam_jejak_kejuaraan_id', '=', 'rekam_jejak_kejuaraan.id')
            ->leftJoin('rekam_jejak_jenis', 'atlet_prestasis.rekam_jejak_kejuaraan_jenis_id', '=', 'rekam_jejak_jenis.id')
            ->leftJoin('cabors', 'atlet_prestasis.cabor_id', '=', 'cabors.id')
            ->leftJoin('cabor_nomors', 'atlet_prestasis.cabor_nomor_id', '=', 'cabor_nomors.id')
            ->leftJoin('cabor_spesialis', 'atlet_prestasis.cabor_spesialis_id', '=', 'cabor_spesialis.id')
            ->whereIn('atlet_prestasis.atlet_id', $atletIds)
            ->select(
                'atlets.nama_lengkap', 'atlets.kode_atlet', 'atlets.nik',
                'atlet_prestasis.*',
                'rekam_jejak_kejuaraan.nama_kejuaraan',
                'rekam_jejak_jenis.nama_jenis',
                'cabors.nama_cabor',
                'cabor_nomors.no_cabor',
                'cabor_spesialis.spesialis as nama_spesialis'
            )
            ->orderBy('atlets.nama_lengkap', 'asc')
            ->orderBy('atlet_prestasis.tahun', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No', 'Nama Atlet', 'Kode Atlet', 'NIK', 'Tingkat Kejuaraan', 'Jenis Kejuaraan', 
            'Nama Event / Kejuaraan', 'Tahun', 'Tempat', 'Cabor', 'Nomor Tanding', 
            'Spesialis', 'Prestasi / Medali', 'Catatan'
        ];
    }

    public function map($row): array
    {
        static $no = 0; $no++;
        return [
            $no,
            $row->nama_lengkap,
            $row->kode_atlet ?? '-',
            "'" . $row->nik, 
            $row->nama_kejuaraan ?? '-',
            $row->nama_jenis ?? '-',
            $row->event,
            $row->tahun,
            $row->tempat ?? '-',
            $row->nama_cabor ?? '-',
            $row->no_cabor ?? '-',
            $row->nama_spesialis ?? '-',
            $row->prestasi,
            $row->catatan ?? '-'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [ 1 => ['font' => ['bold' => true, 'size' => 12]] ];
    }
}