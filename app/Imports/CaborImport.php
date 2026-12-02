<?php

namespace App\Imports;

use App\Models\Cabor;
use App\Models\PengurusPb;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CaborImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (!isset($row['nama_cabor']) || empty(trim($row['nama_cabor']))) {
            return null;
        }

        $pengurusId = null;
        if (!empty($row['singkatan_pb'])) {
            $pb = PengurusPb::where('nama_singkat', trim($row['singkatan_pb']))->first();
            if ($pb) $pengurusId = $pb->id;
        }

        $cabor = Cabor::where('nama_cabor', trim($row['nama_cabor']))->first();

        $dataCabor = [
            'nama_cabor'      => $row['nama_cabor'],
            'email'           => $row['email_resmi'] ?? null,
            'pengurus_pbs_id' => $pengurusId,
        ];

        if ($cabor) {
            $cabor->update($dataCabor);
        } else {
            $cabor = Cabor::create($dataCabor);
        }

        if (!empty($row['email_resmi'])) {
            $kodeLogin = "63009" . str_pad($cabor->id, 3, "0", STR_PAD_LEFT);
            $user = User::where('user_id', $kodeLogin)->first();
            
            if ($user) {
                $user->update([
                    'name'  => $row['nama_cabor'],
                    'email' => $row['email_resmi'],
                ]);
            } else {
                $user = User::create([
                    'name'     => $row['nama_cabor'],
                    'email'    => $row['email_resmi'],
                    'password' => Hash::make('password123'), 
                    'user_id'  => $kodeLogin
                ]);
                
                if (method_exists($user, 'assignRole')) {
                    try { $user->assignRole('cabor'); } catch (\Throwable $e) {}
                }
            }
        }

        return $cabor;
    }
}