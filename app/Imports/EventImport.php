<?php

namespace App\Imports;

use App\Models\Event;
use App\Models\EventJenis;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;

class EventImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $namaEvent = $row['nama_event_kejuaraan'] ?? $row['nama_event'] ?? null;

        if (empty(trim($namaEvent))) {
            return null;
        }

        $jenisString = $row['jeniskategori_event'] ?? $row['jenis_event'] ?? null;
        $jenisId = null;
        if (!empty($jenisString)) {
            $jenis = EventJenis::where('nama_jenis', trim($jenisString))->first();
            if ($jenis) {
                $jenisId = $jenis->id;
            }
        }

        $tglMulai = null;
        if (!empty($row['tanggal_mulai'])) {
            $tglMulai = is_numeric($row['tanggal_mulai']) 
                ? Date::excelToDateTimeObject($row['tanggal_mulai'])->format('Y-m-d') 
                : date('Y-m-d', strtotime($row['tanggal_mulai']));
        }

        $tglSelesai = null;
        if (!empty($row['tanggal_selesai'])) {
            $tglSelesai = is_numeric($row['tanggal_selesai']) 
                ? Date::excelToDateTimeObject($row['tanggal_selesai'])->format('Y-m-d') 
                : date('Y-m-d', strtotime($row['tanggal_selesai']));
        }

        $event = Event::where('nama_event', trim($namaEvent))->first();

        $dataEvent = [
            'nama_event'      => trim($namaEvent),
            'jenis_event_id'  => $jenisId,
            'tanggal_mulai'   => $tglMulai,
            'tanggal_selesai' => $tglSelesai,
            'deskripsi'       => $row['deskripsi'] ?? ($event ? $event->deskripsi : null),
        ];

        if ($event) {
            $event->update($dataEvent);
            return $event;
        } else {
            return new Event($dataEvent);
        }
    }
}