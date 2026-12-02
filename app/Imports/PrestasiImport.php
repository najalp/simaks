<?php

namespace App\Imports;

use App\Models\Atlet;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PrestasiImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (empty(trim($row['nama_event_kejuaraan'])) || empty(trim($row['prestasi_medali']))) {
            return null;
        }

        $nikRaw = str_replace("'", "", trim($row['nik'] ?? ''));
        $kodeAtletRaw = trim($row['kode_atlet'] ?? '');

        $atlet = null;
        if (!empty($nikRaw)) $atlet = Atlet::where('nik', $nikRaw)->first();
        if (!$atlet && !empty($kodeAtletRaw)) $atlet = Atlet::where('kode_atlet', $kodeAtletRaw)->first();

        if ($atlet) {
            DB::table('atlet_prestasis')->insert([
                'atlet_id'   => $atlet->id,
                'event'      => $row['nama_event_kejuaraan'],
                'tahun'      => $row['tahun'] ?? date('Y'),
                'tempat'     => $row['tempat'] ?? null,
                'prestasi'   => $row['prestasi_medali'],
                'catatan'    => $row['catatan'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return null;
    }
}