<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;
use App\Models\MasterLisensi;

class PelatihExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $pelatihs;

    public function __construct($pelatihs)
    {
        $this->pelatihs = $pelatihs;
    }

    public function collection()
    {
        return $this->pelatihs;
    }

    public function headings(): array
    {
        return [
            'No.', 'Nama Lengkap', 'Kode Pelatih', 'NIK', 'Gender', 'Agama', 
            'Tempat Lahir', 'Tanggal Lahir', 'Usia', 
            'Email', 'No. HP / WA', 
            'Alamat Domisili', 'Status KTP', 'Alamat KTP', 'Kab/Kota Asal',
            'Lisensi Kepelatihan', 'Detail Cabor Binaan (PB -> Cabor -> Nomor -> Spesialisasi)', 
            'Pendidikan Terakhir', 'Status Akun'
        ];
    }

    public function map($pelatih): array
    {
        static $no = 1;
        $isKtpSama = ($pelatih->provinsi_kode == $pelatih->ktp_provinsi_kode && 
                      $pelatih->kabupaten_kode == $pelatih->ktp_kabupaten_kode && 
                      $pelatih->kecamatan_kode == $pelatih->ktp_kecamatan_kode && 
                      $pelatih->desa_kode == $pelatih->ktp_desa_kode && 
                      $pelatih->alamat_detail == $pelatih->ktp_alamat_detail) || empty($pelatih->ktp_provinsi_kode);

        $firstPivot = $pelatih->cabors && $pelatih->cabors->first() ? $pelatih->cabors->first()->pivot : null;
        $mID = $firstPivot ? $firstPivot->master_lisensi_id : null;
        $lisensiSpesifik = $firstPivot ? $firstPivot->nama_lisensi_spesifik : null;
        $masterLisensi = $mID ? MasterLisensi::find($mID) : null;
        
        $lisensiString = "";
        if($masterLisensi) $lisensiString .= $masterLisensi->jenjang_level . "\n";
        if($lisensiSpesifik) $lisensiString .= "(" . $lisensiSpesifik . ")";

        $caborString = "";
        
        $mergedCabors = collect();
        if ($pelatih->cabors) { foreach ($pelatih->cabors as $c) { $mergedCabors->push($c); } }
        if ($pelatih->spesialisasis) {
            foreach ($pelatih->spesialisasis as $sp) {
                if ($sp->nomor && $sp->nomor->cabor) { $mergedCabors->push($sp->nomor->cabor); }
            }
        }
        $uniqueCabors = $mergedCabors->unique('id');

        if ($uniqueCabors->count() > 0) {
            foreach ($uniqueCabors as $cabor) {
                $namaPb = $cabor->pengurusPb->nama_singkat ?? 'Tanpa PB';
                $caborString .= "[" . $namaPb . "] " . $cabor->nama_cabor . "\n";
                
                $mergedNomors = collect();
                if($pelatih->nomors) { foreach($pelatih->nomors->where('cabor_id', $cabor->id) as $n) { $mergedNomors->push($n); } }
                if($pelatih->spesialisasis) { foreach($pelatih->spesialisasis as $sp) { if($sp->nomor && $sp->nomor->cabor_id == $cabor->id) { $mergedNomors->push($sp->nomor); } } }
                $uniqueNomors = $mergedNomors->unique('id');
                
                if ($uniqueNomors->count() > 0) {
                    foreach ($uniqueNomors as $nomor) {
                        $caborString .= "      -> " . $nomor->no_cabor . "\n";
                        
                        $relatedSpesialis = $pelatih->spesialisasis ? $pelatih->spesialisasis->where('cabor_nomor_id', $nomor->id)->unique('id') : collect();
                        if ($relatedSpesialis->count() > 0) {
                            foreach ($relatedSpesialis as $spesialis) {
                                $caborString .= "           - " . $spesialis->spesialis . "\n";
                            }
                        }
                    }
                }
                $caborString .= "\n"; 
            }
        } else {
            $caborString = "-";
        }

        $caborString = rtrim($caborString);

        return [
            $no++,
            $pelatih->nama_lengkap,
            $pelatih->kode_pelatih ?? '-',
            "'" . $pelatih->nik, 
            ucfirst($pelatih->gender),
            $pelatih->agama ?? '-',
            $pelatih->tempat_lahir ?? '-',
            $pelatih->tanggal_lahir ? Carbon::parse($pelatih->tanggal_lahir)->format('Y-m-d') : '-',
            $pelatih->tanggal_lahir ? Carbon::parse($pelatih->tanggal_lahir)->age . ' Thn' : '-',
            $pelatih->user->email ?? '-',
            $pelatih->nomor_hp ?? '-',
            $pelatih->alamat_detail . ' (Desa: ' . ($pelatih->desa->nama ?? '-') . ', Kec: ' . ($pelatih->kecamatan->nama ?? '-') . ', Kab/Kota: ' . ($pelatih->kabupaten->nama ?? '-') . ')',
            $isKtpSama ? 'Sama dengan Domisili' : 'Berbeda',
            $isKtpSama ? 'Sesuai domisili' : $pelatih->ktp_alamat_detail,
            $isKtpSama ? 'Sesuai domisili' : ($pelatih->ktpKabupaten->nama ?? '-'),
            $lisensiString ?: '-',
            $caborString, 
            $pelatih->pendidikan_terakhir ?? '-',
            $pelatih->user ? 'Aktif' : 'Tanpa Akun',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true]],
            'P'  => ['alignment' => ['wrapText' => true]], 
            'Q'  => ['alignment' => ['wrapText' => true]], 
        ];
    }
}