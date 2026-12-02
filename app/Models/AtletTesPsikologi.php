<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtletTesPsikologi extends Model
{
    use HasFactory;

    protected $table = 'atlet_tes_psikologi';
    
    protected $fillable = [
        'atlet_id', 'tanggal_tes', 'pemeriksa', 'total_skor', 
        'persentase', 'rekomendasi', 'kelebihan', 'kekurangan', 'saran_pengembangan'
    ];

    public function atlet()
    {
        return $this->belongsTo(Atlet::class, 'atlet_id');
    }

    public function detail()
    {
        return $this->hasMany(AtletTesPsikologiDetail::class, 'atlet_tes_psikologi_id');
    }
}