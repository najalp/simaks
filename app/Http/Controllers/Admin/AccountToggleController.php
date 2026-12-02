<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AccountToggleController extends Controller
{
    private function getConfig($type)
    {
        $configs = [
            'pengurus' => [
                'model'          => \App\Models\PengurusPb::class, 
                'role_name'      => 'pemprov',                     
                'name_col'       => 'nama_singkat',                
                'email_col'      => 'email_resmi',                 
                'id_source'      => 'manual_generate',             
                'foreign_key'    => null,                          
            ],
            'atlet' => [
                'model'          => \App\Models\Atlet::class,
                'role_name'      => 'atlet',
                'name_col'       => 'nama_lengkap',
                'email_col'      => 'email',
                'id_source'      => 'kode_atlet',                  
                'foreign_key'    => 'user_id',                     
            ],
            // CONTOH JIKA INGIN NAMBAH PELATIH NANTI:
            /*
            'pelatih' => [
                'model'       => \App\Models\Pelatih::class,
                'role_name'   => 'pelatih',
                'name_col'    => 'nama_lengkap',
                'email_col'   => 'email',
                'id_source'   => 'kode_pelatih',
                'foreign_key' => 'user_id',
            ],
            */
        ];

        return $configs[$type] ?? null;
    }

    public function toggle(Request $request, $type)
    {
        $config = $this->getConfig($type);

        if (!$config) {
            return response()->json(['success' => false, 'message' => 'Tipe akun tidak valid.'], 400);
        }

        $request->validate([
            'id'     => 'required|integer',
            'active' => 'required|boolean'
        ]);

        $modelClass = $config['model'];
        $data = $modelClass::find($request->id);

        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Data induk tidak ditemukan.'], 404);
        }

        $kodeLogin = null;
        if ($config['id_source'] === 'manual_generate') {
            $kodeLogin = '63001' . str_pad($data->id, 3, '0', STR_PAD_LEFT);
        } else {
            $col = $config['id_source'];
            $kodeLogin = $data->$col;
        }

        if (empty($kodeLogin)) {
            return response()->json(['success' => false, 'message' => 'Kode Login (ID) belum tersedia pada data induk. Silakan lengkapi data terlebih dahulu.'], 400);
        }

        DB::beginTransaction();
        try {
            if ($request->active) {
                $existingUser = User::where('user_id', $kodeLogin)->first();

                if (!$existingUser) {
                    $newUser = User::create([
                        'name'     => $data->{$config['name_col']},
                        'email'    => $data->{$config['email_col']} ?? $kodeLogin . '@simaks.id',
                        'password' => Hash::make('password123'),
                        'user_id'  => $kodeLogin,
                        'kode_pemprov' => ($type == 'pengurus') ? $kodeLogin : null,
                        'kode_atlet'   => ($type == 'atlet') ? $kodeLogin : null,
                    ]);

                    $newUser->assignRole($config['role_name']);

                    if ($config['foreign_key']) {
                        $data->{$config['foreign_key']} = $newUser->id;
                        $data->save();
                    }
                }
                $message = "Akun berhasil diaktifkan. User: $kodeLogin | Pass: password123";

            } else {
                $user = User::where('user_id', $kodeLogin)->first();
                
                if ($user) {
                    if ($config['foreign_key']) {
                        $data->{$config['foreign_key']} = null;
                        $data->save();
                    }
                    $user->delete();
                }
                $message = "Akun berhasil dinonaktifkan.";
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => $message]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
}