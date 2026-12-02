<?php

namespace App\Imports;

use App\Models\Atlet;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class AtletImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (!isset($row['nama_lengkap']) || empty(trim($row['nama_lengkap']))) {
            return null;
        }

        $tanggalLahir = null;
        if (!empty($row['tanggal_lahir'])) {
            if (is_numeric($row['tanggal_lahir'])) {
                $tanggalLahir = Date::excelToDateTimeObject($row['tanggal_lahir'])->format('Y-m-d');
            } else {
                $tanggalLahir = date('Y-m-d', strtotime($row['tanggal_lahir']));
            }
        }

        $genderRaw = strtolower(trim($row['gender'] ?? ''));
        $gender = in_array($genderRaw, ['p', 'putri', 'perempuan', 'wanita']) ? 'putri' : 'putra';

        $nikRaw = str_replace("'", "", trim($row['nik'] ?? ''));
        $kodeAtletRaw = trim($row['kode_atlet'] ?? '');

        $atlet = null;
        if (!empty($nikRaw)) {
            $atlet = Atlet::where('nik', $nikRaw)->first();
        }
        if (!$atlet && !empty($kodeAtletRaw)) {
            $atlet = Atlet::where('kode_atlet', $kodeAtletRaw)->first();
        }

        $dataAtlet = [
            'nama_lengkap'         => $row['nama_lengkap'],
            'gender'               => $gender,
            'agama'                => $row['agama'] ?? null,
            'tempat_lahir'         => $row['tempat_lahir'] ?? null,
            'tanggal_lahir'        => $tanggalLahir,
            'tinggi_badan'         => $row['tinggi_cm'] ?? null,
            'berat_badan'          => $row['berat_kg'] ?? null,
            'no_hp'                => $row['no_hp'] ?? null,
            'alamat_detail'        => $row['alamat_domisili'] ?? null,
            'ktp_alamat_detail'    => $row['alamat_ktp'] ?? null,
            'nama_ayah'            => $row['nama_ayah'] ?? null,
            'nama_ibu'             => $row['nama_ibu'] ?? null,
            'asal_sekolah'         => $row['asal_sekolah'] ?? null,
            'nisn'                 => $row['nisn'] ?? null,
            'asal_pembinaan'       => $row['asal_pembinaan'] ?? null,
            'bpjs_kesehatan'       => $row['bpjs_kesehatan'] ?? null,
            'bpjs_ketenagakerjaan' => $row['bpjs_ketenagakerjaan'] ?? null,
        ];

        if ($atlet) {
            $atlet->update($dataAtlet);
        } else {
            $dataAtlet['nik'] = empty($nikRaw) ? null : $nikRaw;
            $dataAtlet['kode_atlet'] = empty($kodeAtletRaw) ? null : $kodeAtletRaw;
            $dataAtlet['status_verifikasi'] = 'pending'; 
            
            $atlet = Atlet::create($dataAtlet);
        }

        if (!empty($row['email'])) {
            $user = User::where('email', $row['email'])->first();
            
            if ($user) {
                $user->update([
                    'name' => $row['nama_lengkap'],
                    'kode_atlet' => $atlet->kode_atlet ?? $user->kode_atlet
                ]);
            } else {
                $user = User::create([
                    'name'       => $row['nama_lengkap'],
                    'email'      => $row['email'],
                    'password'   => Hash::make('password123'), 
                    'kode_atlet' => $atlet->kode_atlet ?? null
                ]);
                
                if (method_exists($user, 'assignRole')) {
                    try { $user->assignRole('atlet'); } catch (\Throwable $e) {}
                }
            }

            if ($atlet->user_id !== $user->id) {
                $atlet->update(['user_id' => $user->id]);
            }
        }

        return $atlet;
    }
}