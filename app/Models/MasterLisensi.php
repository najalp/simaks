<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterLisensi extends Model
{
    use HasFactory;

    protected $table = 'master_lisensi';

    protected $fillable = [
        'tingkat_skala',
        'jenjang_level',
        'keterangan',
    ];
}