<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class EventExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $events;
    protected $medalsData; 

    public function __construct($events, $medalsData)
    {
        $this->events = $events;
        $this->medalsData = $medalsData;
    }

    public function collection()
    {
        return $this->events;
    }

    public function headings(): array
    {
        return [
            'No.', 'Nama Event Kejuaraan', 'Jenis/Kategori Event', 
            'Tanggal Mulai', 'Tanggal Selesai', 'Status Waktu Pelaksanaan', 
            'Total Cabor', 'Total Atlet Partisipan', 
            'Rincian Cabor, Nomor, dan Spesialisasi',
            'Rincian Perolehan Medali Atlet',
            'Total Emas', 'Total Perak', 'Total Perunggu',
            'Status Verifikasi'
        ];
    }

    public function map($event): array
    {
        static $no = 1;
        
        $isBerlangsung = Carbon::now()->between($event->tanggal_mulai, $event->tanggal_selesai);
        $isSelesai = Carbon::now()->gt($event->tanggal_selesai);
        
        $statusWaktu = 'Akan Datang';
        if ($isBerlangsung) $statusWaktu = 'Sedang Berlangsung';
        if ($isSelesai) $statusWaktu = 'Selesai';

        $eventCabors = $event->eventCabors ?? collect();
        $groupedEventCabors = $eventCabors->groupBy(function($item) {
            return $item->cabor->nama_cabor ?? 'Lainnya';
        });

        $rincianCabor = "";
        $rincianMedali = "";

        if ($groupedEventCabors->count() > 0) {
            foreach ($groupedEventCabors as $caborName => $groupItems) {
                $rincianCabor .= "CABOR: " . strtoupper($caborName) . "\n";
                $rincianMedali .= "CABOR: " . strtoupper($caborName) . "\n";
                
                foreach ($groupItems as $ec) {
                    if ($ec->nomors) {
                        foreach ($ec->nomors as $nm) {
                            $rincianCabor .= "  -> Nomor: " . ($nm->nomor->no_cabor ?? '-') . "\n";
                            
                            if ($nm->spesialis) {
                                foreach ($nm->spesialis as $sp) {
                                    $rincianCabor .= "       - Kelas: " . ($sp->spesialis->spesialis ?? '-') . "\n";
                                    
                                    $atletsInSpesialis = isset($this->medalsData) ? collect($this->medalsData)->where('event_cabor_nomor_sp_id', $sp->id) : collect();
                                    
                                    if($atletsInSpesialis->count() > 0) {
                                        foreach ($atletsInSpesialis as $pst) {
                                            $namaAtlet = $pst->nama_lengkap ?? 'Atlet ID '.$pst->atlet_id;
                                            $rincianMedali .= "  -> " . ($sp->spesialis->spesialis ?? '-') . ": " . $namaAtlet . " (" . strtoupper($pst->medali) . " | Nilai: ".($pst->nilai ?? '-').")\n";
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                $rincianCabor .= "\n";
                $rincianMedali .= "\n";
            }
        } else {
            $rincianCabor = "- Belum ada data -";
            $rincianMedali = "- Belum ada data -";
        }

        $rincianCabor = trim($rincianCabor);
        $rincianMedali = trim($rincianMedali);

        $eventMedals = isset($this->medalsData) ? collect($this->medalsData)->where('event_id', $event->id) : collect();
        $realTotalPeserta = $eventMedals->count();
        $displayTotalPeserta = $realTotalPeserta > 0 ? $realTotalPeserta : ($event->total_atlet ?? 0);
        $totalEmas      = $eventMedals->where('medali', 'emas')->count();
        $totalPerak     = $eventMedals->where('medali', 'perak')->count();
        $totalPerunggu  = $eventMedals->where('medali', 'perunggu')->count();

        return [
            $no++,
            $event->nama_event,
            $event->jenis->nama_jenis ?? 'Umum',
            $event->tanggal_mulai,
            $event->tanggal_selesai,
            $statusWaktu,
            $groupedEventCabors->count(),
            $displayTotalPeserta,
            $rincianCabor,
            $rincianMedali,
            $totalEmas,
            $totalPerak,
            $totalPerunggu,
            $event->status_verifikasi == 'verified' ? 'Valid' : 'Pending/Ditolak',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'I' => ['alignment' => ['wrapText' => true]], 
            'J' => ['alignment' => ['wrapText' => true]], 
        ];
    }
}