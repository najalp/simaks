<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;
use App\Models\MasterLisensiWasit;

class WasitExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $wasits;

    public function __construct($wasits)
    {
        $this->wasits = $wasits;
    }

    public function collection()
    {
        return $this->wasits;
    }

    public function headings(): array
    {
        return [
            'No.', 'Nama Lengkap', 'Kode Wasit', 'NIK', 'Gender', 'Agama', 
            'Tempat Lahir', 'Tanggal Lahir', 'Usia', 
            'Email', 'No. HP / WA', 
            'Alamat Domisili', 'Status KTP', 'Alamat KTP', 'Kab/Kota Asal',
            'Lisensi & Level', 'Detail Cabor Binaan (PB -> Cabor -> Nomor -> Spesialisasi)', 
            'Pendidikan Terakhir', 'Status Akun'
        ];
    }

    public function map($wasit): array
    {
        static $no = 1;
        $isKtpSama = ($wasit->provinsi_kode == $wasit->ktp_provinsi_kode && 
                      $wasit->kabupaten_kode == $wasit->ktp_kabupaten_kode && 
                      $wasit->kecamatan_kode == $wasit->ktp_kecamatan_kode && 
                      $wasit->desa_kode == $wasit->ktp_desa_kode && 
                      $wasit->alamat_detail == $wasit->ktp_alamat_detail) || empty($wasit->ktp_provinsi_kode);

        $firstPivot = $wasit->cabors && $wasit->cabors->first() ? $wasit->cabors->first()->pivot : null;
        $mID = $firstPivot ? $firstPivot->master_lisensi_id : null;
        $lisensiSpesifik = $firstPivot ? $firstPivot->nama_lisensi_spesifik : null;
        $masterLisensi = $mID ? MasterLisensiWasit::find($mID) : null;
        
        $lisensiString = "";
        if($masterLisensi) $lisensiString .= $masterLisensi->jenjang_level . "\n";
        if($lisensiSpesifik) $lisensiString .= "(" . $lisensiSpesifik . ")";

        $caborString = "";
        
        $mergedCabors = collect();
        if ($wasit->cabors) { foreach ($wasit->cabors as $c) { $mergedCabors->push($c); } }
        if ($wasit->nomors) { foreach ($wasit->nomors as $n) { if ($n->cabor) { $mergedCabors->push($n->cabor); } } }
        if ($wasit->spesialisasis) {
            foreach ($wasit->spesialisasis as $sp) {
                if ($sp->nomor && $sp->nomor->cabor) { $mergedCabors->push($sp->nomor->cabor); }
            }
        }
        $uniqueCabors = $mergedCabors->unique('id');

        if ($uniqueCabors->count() > 0) {
            foreach ($uniqueCabors as $cabor) {
                $namaPb = $cabor->pengurusPb->nama_singkat ?? 'Tanpa PB';
                $caborString .= "[" . $namaPb . "] " . $cabor->nama_cabor . "\n";
                
                $mergedNomors = collect();
                if($wasit->nomors) { foreach($wasit->nomors->where('cabor_id', $cabor->id) as $n) { $mergedNomors->push($n); } }
                if($wasit->spesialisasis) { foreach($wasit->spesialisasis as $sp) { if($sp->nomor && $sp->nomor->cabor_id == $cabor->id) { $mergedNomors->push($sp->nomor); } } }
                $uniqueNomors = $mergedNomors->unique('id');
                
                if ($uniqueNomors->count() > 0) {
                    foreach ($uniqueNomors as $nomor) {
                        $caborString .= "      -> " . $nomor->no_cabor . "\n";
                        
                        $relatedSpesialis = $wasit->spesialisasis ? $wasit->spesialisasis->where('cabor_nomor_id', $nomor->id)->unique('id') : collect();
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
            $wasit->nama_lengkap,
            $wasit->kode_wasit ?? '-',
            "'" . $wasit->nik, 
            ucfirst($wasit->gender),
            $wasit->agama ?? '-',
            $wasit->tempat_lahir ?? '-',
            $wasit->tanggal_lahir ? Carbon::parse($wasit->tanggal_lahir)->format('Y-m-d') : '-',
            $wasit->tanggal_lahir ? Carbon::parse($wasit->tanggal_lahir)->age . ' Thn' : '-',
            $wasit->user->email ?? $wasit->email ?? '-',
            $wasit->no_hp ?? '-',
            $wasit->alamat_detail . ' (Desa: ' . ($wasit->desa->nama ?? '-') . ', Kec: ' . ($wasit->kecamatan->nama ?? '-') . ', Kab/Kota: ' . ($wasit->kabupaten->nama ?? '-') . ')',
            $isKtpSama ? 'Sama dengan Domisili' : 'Berbeda',
            $isKtpSama ? 'Sesuai domisili' : $wasit->ktp_alamat_detail,
            $isKtpSama ? 'Sesuai domisili' : ($wasit->ktpKabupaten->nama ?? '-'),
            $lisensiString ?: '-',
            $caborString, 
            $wasit->pendidikan_terakhir ?? '-',
            $wasit->user ? 'Aktif' : 'Tanpa Akun',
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