<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TesKategoriJenisItem extends Model
{
    use HasFactory;

    protected $table = 'tes_jenis_item';

    protected $fillable = [
        'tes_kategori_jenis_id',
        'nama_item'
    ];

   
    public function jenis()
    {
        return $this->belongsTo(TesKategoriJenis::class, 'tes_kategori_jenis_id');
    }

    public function jenisTes()
    {
        return $this->belongsTo(TesKategoriJenis::class, 'tes_kategori_jenis_id');
    }
}
