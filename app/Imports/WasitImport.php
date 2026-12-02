<?php

namespace App\Imports;

use App\Models\Wasit;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class WasitImport implements ToModel, WithHeadingRow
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
        $kodeWasitRaw = trim($row['kode_wasit'] ?? '');

        $wasit = null;
        if (!empty($nikRaw)) {
            $wasit = Wasit::where('nik', $nikRaw)->first();
        }
        if (!$wasit && !empty($kodeWasitRaw)) {
            $wasit = Wasit::where('kode_wasit', $kodeWasitRaw)->first();
        }

        $dataWasit = [
            'nama_lengkap'        => $row['nama_lengkap'],
            'gender'              => $gender,
            'agama'               => $row['agama'] ?? null,
            'tempat_lahir'        => $row['tempat_lahir'] ?? null,
            'tanggal_lahir'       => $tanggalLahir,
            'no_hp'               => $row['no_hp_wa'] ?? null,
            'alamat_detail'       => $row['alamat_domisili'] ?? null,
            'ktp_alamat_detail'   => $row['alamat_ktp'] ?? null,
            'pendidikan_terakhir' => $row['pendidikan_terakhir'] ?? null,
        ];

        if ($wasit) {
            $wasit->update($dataWasit);
        } else {
            $dataWasit['nik'] = empty($nikRaw) ? null : $nikRaw;
            $dataWasit['kode_wasit'] = empty($kodeWasitRaw) ? null : $kodeWasitRaw;
            
            $wasit = Wasit::create($dataWasit);
        }

        if (!empty($row['email'])) {
            $user = User::where('email', $row['email'])->first();
            
            if ($user) {
                $user->update([
                    'name'         => $row['nama_lengkap'],
                    'kode_wasit'   => $wasit->kode_wasit ?? $user->kode_wasit
                ]);
            } else {
                $user = User::create([
                    'name'         => $row['nama_lengkap'],
                    'email'        => $row['email'],
                    'password'     => Hash::make('password123'), 
                    'kode_wasit'   => $wasit->kode_wasit ?? null
                ]);
                
                if (method_exists($user, 'assignRole')) {
                    try { $user->assignRole('wasit'); } catch (\Throwable $e) {}
                }
            }

            if ($wasit->user_id !== $user->id) {
                $wasit->update(['user_id' => $user->id]);
            }
        }

        return $wasit;
    }
}