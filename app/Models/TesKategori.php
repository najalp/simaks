<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TesKategori extends Model
{
    use HasFactory;

    protected $table = 'tes_kategori';
    protected $fillable = ['nama_kategori'];

    public function jenis()
    {
        return $this->hasMany(TesKategoriJenis::class, 'tes_kategori_id');
    }

}
