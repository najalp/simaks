<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TesKategoriJenis extends Model
{
    use HasFactory;

    protected $table = 'tes_kategori_jenis';
    protected $fillable = ['tes_kategori_id','nama_jenis'];

    public function kategori()
    {
        return $this->belongsTo(TesKategori::class, 'tes_kategori_id');
    }

    public function items()
    {
        return $this->hasMany(TesJenisItem::class, 'tes_kategori_jenis_id');
    }
    
}
