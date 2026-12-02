<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KompetitorTesPsikologi extends Model
{
    use HasFactory;

    protected $table = 'kompetitor_tes_psikologi';

    protected $fillable = [
        'kompetitor_id',
        'tanggal_tes',
        'pemeriksa',
        'total_skor',
        'persentase',
        'rekomendasi',
        'kelebihan',
        'kekurangan',
        'saran_pengembangan'
    ];

    public function kompetitor()
    {
        return $this->belongsTo(Kompetitor::class, 'kompetitor_id');
    }
}