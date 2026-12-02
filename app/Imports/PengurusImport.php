<?php

namespace App\Imports;

use App\Models\PengurusPb;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class PengurusImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (!isset($row['nama_lengkap_organisasi']) || empty(trim($row['nama_lengkap_organisasi']))) {
            return null;
        }

        $tanggalSk = null;
        if (!empty($row['tanggal_sk'])) {
            if (is_numeric($row['tanggal_sk'])) {
                $tanggalSk = Date::excelToDateTimeObject($row['tanggal_sk'])->format('Y-m-d');
            } else {
                $tanggalSk = date('Y-m-d', strtotime($row['tanggal_sk']));
            }
        }

        $pengurus = PengurusPb::where('nama_lengkap', trim($row['nama_lengkap_organisasi']))->first();

        $dataPengurus = [
            'nama_lengkap'       => $row['nama_lengkap_organisasi'],
            'nama_singkat'       => $row['singkatan'] ?? null,
            'ketua_umum'         => $row['ketua_umum'] ?? null,
            'sekretaris_umum'    => $row['sekretaris_umum'] ?? null,
            'bendahara_umum'     => $row['bendahara_umum'] ?? null,
            'email_resmi'        => $row['email_resmi'] ?? null,
            'nomor_kontak'       => $row['no_kontak'] ?? null,
            'alamat_sekretariat' => $row['alamat_sekretariat'] ?? null,
            'nomor_sk'           => $row['nomor_sk'] ?? null,
            'tanggal_sk'         => $tanggalSk,
            'masa_bakti_mulai'   => $row['masa_bakti_mulai'] ?? null,
            'masa_bakti_selesai' => $row['masa_bakti_selesai'] ?? null,
        ];

        if ($pengurus) {
            $pengurus->update($dataPengurus);
            return $pengurus;
        } else {
            return new PengurusPb($dataPengurus);
        }
    }
}