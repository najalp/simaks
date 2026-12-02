<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CaborExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $cabors;

    public function __construct($cabors)
    {
        $this->cabors = $cabors;
    }

    public function collection()
    {
        return $this->cabors;
    }

    public function headings(): array
    {
        return [
            'No.', 'Nama Cabor', 'Email Resmi', 
            'Nama Organisasi Induk (PB)', 'Singkatan PB', 
            'Daftar Nomor Tanding & Spesialisasi', 'Status Akun'
        ];
    }

    public function map($cabor): array
    {
        static $no = 1;
        $kodeLogin = "63009" . str_pad($cabor->id, 3, "0", STR_PAD_LEFT);
        $hasAccount = \App\Models\User::where('user_id', $kodeLogin)->exists();

        $nomorString = "";
        if ($cabor->nomors->count() > 0) {
            foreach ($cabor->nomors as $index => $nomor) {
                $nomorString .= ($index+1) . ". " . $nomor->no_cabor . "\n";
                foreach ($nomor->spesialis as $sp) {
                    $nomorString .= "    - " . $sp->spesialis . "\n";
                }
            }
        } else {
            $nomorString = "-";
        }
        $nomorString = rtrim($nomorString);

        return [
            $no++,
            $cabor->nama_cabor,
            $cabor->email ?? '-',
            $cabor->pengurusPb->nama_lengkap ?? '-',
            $cabor->pengurusPb->nama_singkat ?? '-',
            $nomorString,
            $hasAccount ? 'Aktif' : 'Tidak Ada',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true]],
            'F'  => ['alignment' => ['wrapText' => true]], 
        ];
    }
}