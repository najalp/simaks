<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AtletExport implements FromCollection, WithHeadings, WithMapping
{
    protected $atlets;

    public function __construct($atlets)
    {
        $this->atlets = $atlets;
    }

    public function collection()
    {
        return $this->atlets;
    }

    public function headings(): array
    {
        return [
            'Nama Lengkap', 'Kode Atlet', 'NIK', 'Gender', 'Agama', 'Tempat Lahir', 'Tanggal Lahir', 'Usia',
            'Tinggi (cm)', 'Berat (kg)', 'Email', 'No. HP', 'Alamat Domisili', 'Status KTP', 'Alamat KTP',
            'Kab/Kota Asal', 'Nama Ayah', 'Nama Ibu', 'Asal Sekolah', 'NISN', 'Cabor', 'Nomor Tanding',
            'Kategori', 'Asal Pembinaan', 'BPJS Kesehatan', 'BPJS Ketenagakerjaan'
        ];
    }

    public function map($atlet): array
    {
        $isKtpSama = ($atlet->provinsi_kode == $atlet->ktp_provinsi_kode && $atlet->alamat_detail == $atlet->ktp_alamat_detail) || empty($atlet->ktp_provinsi_kode);

        return [
            $atlet->nama_lengkap,
            $atlet->kode_atlet,
            "'" . $atlet->nik, 
            ucfirst($atlet->gender),
            $atlet->agama,
            $atlet->tempat_lahir,
            $atlet->tanggal_lahir,
            \Carbon\Carbon::parse($atlet->tanggal_lahir)->age . ' Thn',
            $atlet->tinggi_badan,
            $atlet->berat_badan,
            $atlet->user->email ?? '-',
            $atlet->no_hp,
            $atlet->alamat_detail,
            $isKtpSama ? 'Sama dengan Domisili' : 'Berbeda',
            $isKtpSama ? $atlet->alamat_detail : $atlet->ktp_alamat_detail,
            $isKtpSama ? ($atlet->kabupaten->nama ?? '-') : ($atlet->ktpKabupaten->nama ?? '-'),
            $atlet->nama_ayah,
            $atlet->nama_ibu,
            $atlet->asal_sekolah,
            $atlet->nisn,
            $atlet->cabors->pluck('nama_cabor')->implode(', '),
            $atlet->nomors->pluck('no_cabor')->implode(', '),
            $atlet->kategori->nama_kategori ?? '-',
            $atlet->asal_pembinaan,
            $atlet->bpjs_kesehatan,
            $atlet->bpjs_ketenagakerjaan,
        ];
    }
}