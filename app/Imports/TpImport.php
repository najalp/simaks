<?php

namespace App\Imports;

use App\Models\TenagaPendukung;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class TpImport implements ToModel, WithHeadingRow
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
        $kodeTpRaw = trim($row['kode_pendukung'] ?? '');

        $tp = null;
        if (!empty($nikRaw)) {
            $tp = TenagaPendukung::where('nik', $nikRaw)->first();
        }
        if (!$tp && !empty($kodeTpRaw)) {
            $tp = TenagaPendukung::where('kode_pendukung', $kodeTpRaw)->first();
        }

        $dataTp = [
            'nama_lengkap'        => $row['nama_lengkap'],
            'gender'              => $gender,
            'agama'               => $row['agama'] ?? null,
            'tempat_lahir'        => $row['tempat_lahir'] ?? null,
            'tanggal_lahir'       => $tanggalLahir,
            'nomor_hp'            => $row['no_hp_wa'] ?? null,
            'alamat_detail'       => $row['alamat_domisili'] ?? null,
            'ktp_alamat_detail'   => $row['alamat_ktp'] ?? null,
            'peran'               => $row['peran_profesi'] ?? null,
            'pendidikan_terakhir' => $row['pendidikan_terakhir'] ?? null,
            'sertifikasi'         => $row['sertifikasi'] ?? null,
            'status'              => strtolower(trim($row['status_akun'] ?? 'aktif')) == 'nonaktif' ? 'nonaktif' : 'aktif',
        ];

        if ($tp) {
            $tp->update($dataTp);
        } else {
            $dataTp['nik'] = empty($nikRaw) ? null : $nikRaw;
            $dataTp['kode_pendukung'] = empty($kodeTpRaw) ? null : $kodeTpRaw;
            
            $tp = TenagaPendukung::create($dataTp);
        }

        if (!empty($row['email'])) {
            $user = User::where('email', $row['email'])->first();
            
            if ($user) {
                $user->update([
                    'name'           => $row['nama_lengkap'],
                    'kode_pendukung' => $tp->kode_pendukung ?? $user->kode_pendukung
                ]);
            } else {
                $user = User::create([
                    'name'           => $row['nama_lengkap'],
                    'email'          => $row['email'],
                    'password'       => Hash::make('password123'), 
                    'kode_pendukung' => $tp->kode_pendukung ?? null
                ]);
                
                if (method_exists($user, 'assignRole')) {
                    try { $user->assignRole('pendukung'); } catch (\Throwable $e) {}
                }
            }

            if ($tp->user_id !== $user->id) {
                $tp->update(['user_id' => $user->id]);
            }
        }

        return $tp;
    }
}