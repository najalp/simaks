<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PengurusExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $pengurus;

    public function __construct($pengurus)
    {
        $this->pengurus = $pengurus;
    }

    public function collection()
    {
        return $this->pengurus;
    }

    public function headings(): array
    {
        return [
            'No.', 'Nama Lengkap Organisasi', 'Singkatan', 
            'Ketua Umum', 'Sekretaris Umum', 'Bendahara Umum', 
            'Email Resmi', 'No. Kontak', 'Alamat Sekretariat', 'Kab/Kota',
            'Nomor SK', 'Tanggal SK', 'Masa Bakti Mulai', 'Masa Bakti Selesai',
            'Total Cabor Binaan', 'Status Akun'
        ];
    }

    public function map($item): array
    {
        static $no = 1;
        $kodeLogin = "63001" . str_pad($item->id, 3, "0", STR_PAD_LEFT);
        $hasAccount = \App\Models\User::where('user_id', $kodeLogin)->exists();

        return [
            $no++,
            $item->nama_lengkap,
            $item->nama_singkat ?? '-',
            $item->ketua_umum ?? '-',
            $item->sekretaris_umum ?? '-',
            $item->bendahara_umum ?? '-',
            $item->email_resmi ?? '-',
            $item->nomor_kontak ?? '-',
            $item->alamat_sekretariat ?? '-',
            $item->regency->nama ?? '-',
            $item->nomor_sk ?? '-',
            $item->tanggal_sk ?? '-',
            $item->masa_bakti_mulai ?? '-',
            $item->masa_bakti_selesai ?? '-',
            $item->cabors->count() . ' Cabor',
            $hasAccount ? 'Aktif' : 'Tidak Ada',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true]],
        ];
    }
}