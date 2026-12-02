<?php

namespace App\Imports;

use App\Models\Pelatih;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class PelatihImport implements ToModel, WithHeadingRow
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
        $kodePelatihRaw = trim($row['kode_pelatih'] ?? '');

        $pelatih = null;
        if (!empty($nikRaw)) {
            $pelatih = Pelatih::where('nik', $nikRaw)->first();
        }
        if (!$pelatih && !empty($kodePelatihRaw)) {
            $pelatih = Pelatih::where('kode_pelatih', $kodePelatihRaw)->first();
        }

        $dataPelatih = [
            'nama_lengkap'        => $row['nama_lengkap'],
            'gender'              => $gender,
            'agama'               => $row['agama'] ?? null,
            'tempat_lahir'        => $row['tempat_lahir'] ?? null,
            'tanggal_lahir'       => $tanggalLahir,
            'nomor_hp'            => $row['no_hp_wa'] ?? null,
            'alamat_detail'       => $row['alamat_domisili'] ?? null,
            'ktp_alamat_detail'   => $row['alamat_ktp'] ?? null,
            'pendidikan_terakhir' => $row['pendidikan_terakhir'] ?? null,
        ];

        if ($pelatih) {
            $pelatih->update($dataPelatih);
        } else {
            $dataPelatih['nik'] = empty($nikRaw) ? null : $nikRaw;
            $dataPelatih['kode_pelatih'] = empty($kodePelatihRaw) ? null : $kodePelatihRaw;
            
            $pelatih = Pelatih::create($dataPelatih);
        }

        if (!empty($row['email'])) {
            $user = User::where('email', $row['email'])->first();
            
            if ($user) {
                $user->update([
                    'name'         => $row['nama_lengkap'],
                    'kode_pelatih' => $pelatih->kode_pelatih ?? $user->kode_pelatih
                ]);
            } else {
                $user = User::create([
                    'name'         => $row['nama_lengkap'],
                    'email'        => $row['email'],
                    'password'     => Hash::make('password123'), 
                    'kode_pelatih' => $pelatih->kode_pelatih ?? null
                ]);
                
                if (method_exists($user, 'assignRole')) {
                    try { $user->assignRole('pelatih'); } catch (\Throwable $e) {}
                }
            }

            if ($pelatih->user_id !== $user->id) {
                $pelatih->update(['user_id' => $user->id]);
            }
        }

        return $pelatih;
    }
}