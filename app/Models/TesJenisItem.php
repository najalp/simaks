<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TesJenisItem extends Model
{
    protected $table = 'tes_jenis_item';

    protected $fillable = [
        'tes_kategori_jenis_id',
        'nama_item',
        'tipe_default',
        'satuan_default',
        'urutan'
    ];

    public function jenis()
    {
        return $this->belongsTo(TesKategoriJenis::class, 'tes_kategori_jenis_id');
    }
}
