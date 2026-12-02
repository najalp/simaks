<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterLisensiWasit extends Model
{
    use HasFactory;

    protected $table = 'master_lisensi_wasit';

    protected $fillable = [
        'tingkat_skala',
        'jenjang_level',
        'keterangan'
    ];
}