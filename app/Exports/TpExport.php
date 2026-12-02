<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class TpExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $tenagaPendukungs;

    public function __construct($tenagaPendukungs)
    {
        $this->tenagaPendukungs = $tenagaPendukungs;
    }

    public function collection()
    {
        return $this->tenagaPendukungs;
    }

    public function headings(): array
    {
        return [
            'No.', 'Nama Lengkap', 'Kode Pendukung', 'NIK', 'Gender', 'Agama', 
            'Tempat Lahir', 'Tanggal Lahir', 'Usia', 
            'Email', 'No. HP / WA', 
            'Alamat Domisili', 'Status KTP', 'Alamat KTP', 'Kab/Kota Asal',
            'Peran / Profesi', 'Detail Cabor Binaan (PB -> Cabor -> Nomor -> Spesialisasi)', 
            'Pendidikan Terakhir', 'Sertifikasi', 'Status Akun'
        ];
    }

    public function map($tp): array
    {
        static $no = 1;
        $isKtpSama = ($tp->provinsi_kode == $tp->ktp_provinsi_kode && 
                      $tp->kabupaten_kode == $tp->ktp_kabupaten_kode && 
                      $tp->kecamatan_kode == $tp->ktp_kecamatan_kode && 
                      $tp->desa_kode == $tp->ktp_desa_kode && 
                      $tp->alamat_detail == $tp->ktp_alamat_detail) || empty($tp->ktp_provinsi_kode);

        $caborString = "";
        
        if ($tp->cabors && $tp->cabors->count() > 0) {
            $groupedByPB = $tp->cabors->groupBy('pengurus_pbs_id');
            
            foreach ($groupedByPB as $pbId => $caborsDiPbIni) {
                $namaPb = $caborsDiPbIni->first()->pengurusPb->nama_singkat ?? 'Tanpa PB';
                $caborString .= "[" . $namaPb . "]\n";
                
                foreach ($caborsDiPbIni as $cabor) {
                    $caborString .= "  • " . $cabor->nama_cabor . "\n";
                    
                    $relatedNomors = $tp->nomors ? $tp->nomors->where('cabor_id', $cabor->id) : collect();
                    
                    if ($relatedNomors->count() > 0) {
                        foreach ($relatedNomors as $nomor) {
                            $caborString .= "      -> " . $nomor->no_cabor . "\n";
                            
                            $relatedSpesialis = $tp->spesialisasis ? $tp->spesialisasis->where('cabor_nomor_id', $nomor->id) : collect();
                            if ($relatedSpesialis->count() > 0) {
                                foreach ($relatedSpesialis as $spesialis) {
                                    $caborString .= "           - " . $spesialis->spesialis . "\n";
                                }
                            }
                        }
                    } else {
                        $caborString .= "      -> Semua Nomor\n";
                    }
                }
                $caborString .= "\n"; 
            }
        } else {
            $caborString = "Berlaku Umum (Seluruh Pengurus Besar & Cabor)";
        }

        $caborString = rtrim($caborString);

        return [
            $no++,
            $tp->nama_lengkap,
            $tp->kode_pendukung ?? '-',
            "'" . $tp->nik, 
            ucfirst($tp->gender),
            $tp->agama ?? '-',
            $tp->tempat_lahir ?? '-',
            $tp->tanggal_lahir ? Carbon::parse($tp->tanggal_lahir)->format('Y-m-d') : '-',
            $tp->tanggal_lahir ? Carbon::parse($tp->tanggal_lahir)->age . ' Thn' : '-',
            $tp->user->email ?? '-',
            $tp->nomor_hp ?? '-',
            $tp->alamat_detail . ' (Desa: ' . ($tp->desa->nama ?? '-') . ', Kec: ' . ($tp->kecamatan->nama ?? '-') . ', Kab/Kota: ' . ($tp->kabupaten->nama ?? '-') . ')',
            $isKtpSama ? 'Sama dengan Domisili' : 'Berbeda',
            $isKtpSama ? 'Sesuai domisili' : $tp->ktp_alamat_detail,
            $isKtpSama ? 'Sesuai domisili' : ($tp->ktpKabupaten->nama ?? '-'),
            $tp->peran,
            $caborString, 
            $tp->pendidikan_terakhir ?? '-',
            $tp->sertifikasi ?? '-',
            ucfirst($tp->status),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true]],
            'Q'  => ['alignment' => ['wrapText' => true]], 
        ];
    }
}