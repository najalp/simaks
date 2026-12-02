<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtletTesKesehatan extends Model
{
    use HasFactory;

    protected $table = 'atlet_tes_kesehatan';
    
    protected $fillable = [
        'atlet_id', 'tanggal_tes', 'pemeriksa', 'catatan', 'rekomendasi', 'anjuran'
    ];

    public function atlet()
    {
        return $this->belongsTo(Atlet::class, 'atlet_id');
    }

    public function detail()
    {
        return $this->hasMany(AtletTesKesehatanDetail::class, 'atlet_tes_kesehatan_id');
    }
}