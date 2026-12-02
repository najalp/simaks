<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriTes extends Model
{
    use HasFactory;

    protected $table = 'kategori_tes';

    protected $fillable = [
        'nama_kategori',
        'keterangan',
        'urutan',
    ];
}
