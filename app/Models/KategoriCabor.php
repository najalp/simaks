<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriCabor extends Model
{
    use HasFactory;

    protected $table = 'kategori_cabors';

    protected $fillable = [
        'cabor_id',
        'nama_kategori',
    ];

  
    public function cabor()
    {
        return $this->belongsTo(Cabor::class, 'cabor_id');
    }

    
    public function nomorCabors()
    {
        return $this->hasMany(NomorCabor::class, 'kategori_id');
    }
}
