<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DashboardExport implements WithMultipleSheets
{
    use Exportable;
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        return [
            new DashboardSDMSheet($this->data),
            new DashboardOrganisasiSheet($this->data),
            new DashboardWilayahSheet($this->data['topWilayah'])
        ];
    }
}

class DashboardSDMSheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    protected $data;
    public function __construct($data) { $this->data = $data; }

    public function collection()
    {
        return collect([
            ['Total Seluruh SDM', $this->data['totalSDM']],
            ['Total Atlet', $this->data['totalAtlet'] . ' (Aktif: '.$this->data['atletAktif'].' / Pasif: '.$this->data['atletPasif'].')'],
            ['Total Pelatih', $this->data['totalPelatih']],
            ['Total Wasit & Juri', $this->data['totalWasit']],
            ['Total Tenaga Pendukung', $this->data['totalTp']],
            ['', ''],
            ['Rasio Gender Keseluruhan', 'Laki-laki: '.$this->data['sdmPutra'] . ' | Perempuan: '.$this->data['sdmPutri']],
            ['Rasio Binaan Pelatih', '1 Pelatih rata-rata menangani '.$this->data['rasioPelatihAtlet'].' Atlet'],
            ['', ''],
            ['KUALITAS LISENSI (PELATIH & WASIT)', ''],
            ['Lisensi Internasional', $this->data['licInter']],
            ['Lisensi Nasional', $this->data['licNas']],
            ['Lisensi Daerah', $this->data['licDaerah']],
            ['Belum Berlisensi', $this->data['licNone']],
        ]);
    }

    public function headings(): array { return ['Indikator Kekuatan SDM', 'Jumlah / Keterangan']; }
    public function title(): string { return '1. Ringkasan SDM'; }
    public function styles(Worksheet $sheet) { return [ 1 => ['font' => ['bold' => true]], 10 => ['font' => ['bold' => true]] ]; }
}

class DashboardOrganisasiSheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    protected $data;
    public function __construct($data) { $this->data = $data; }

    public function collection()
    {
        return collect([
            ['KESEHATAN ORGANISASI', ''],
            ['Total Pengurus Cabang Olahraga (PB)', $this->data['totalPengurus']],
            ['SK Pengurus Masih Aktif', $this->data['skAktif']],
            ['SK Pengurus Expired / Mati', $this->data['skExpired'] . ' (Perlu Perpanjangan)'],
            ['Total Cabor Dipertandingkan', $this->data['totalCabor']],
            ['Cabor Memiliki Atlet Aktif', $this->data['totalCaborAktif']],
            ['', ''],
            ['PRODUKTIVITAS EVENT', ''],
            ['Total Seluruh Event', $this->data['totalEvent']],
            ['Event Selesai', $this->data['eventSelesai']],
            ['Event Sedang Berlangsung (Live)', $this->data['eventLive']],
            ['Event Akan Datang', $this->data['eventUpcoming']],
            ['', ''],
            ['PEROLEHAN MEDALI KESELURUHAN', ''],
            ['Total Medali Emas', $this->data['totalEmas']],
            ['Total Medali Perak', $this->data['totalPerak']],
            ['Total Medali Perunggu', $this->data['totalPerunggu']],
            ['Total Keseluruhan Medali', $this->data['totalMedali']],
        ]);
    }

    public function headings(): array { return ['Indikator Organisasi & Produktivitas', 'Jumlah / Keterangan']; }
    public function title(): string { return '2. Organisasi & Event'; }
    public function styles(Worksheet $sheet) { return [ 1=>['font'=>['bold'=>true]], 2=>['font'=>['bold'=>true]], 9=>['font'=>['bold'=>true]], 15=>['font'=>['bold'=>true]] ]; }
}

class DashboardWilayahSheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    protected $wilayah;
    public function __construct($wilayah) { $this->wilayah = $wilayah; }

    public function collection()
    {
        $data = collect();
        $rank = 1;
        foreach($this->wilayah as $wil) {
            $data->push([
                $rank++,
                $wil->nama_kabupaten,
                $wil->jumlah . ' Atlet'
            ]);
        }
        return $data;
    }

    public function headings(): array { return ['Peringkat', 'Nama Kabupaten / Kota', 'Total Atlet Disumbangkan']; }
    public function title(): string { return '3. Peta Sebaran Wilayah'; }
    public function styles(Worksheet $sheet) { return [ 1 => ['font' => ['bold' => true]] ]; }
}