<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KompetitorTesKesehatan extends Model
{
    use HasFactory;

    protected $table = 'kompetitor_tes_kesehatan';

    protected $fillable = [
        'kompetitor_id',
        'tanggal_tes',
        'pemeriksa',
        'catatan',
        'rekomendasi',
        'anjuran'
    ];

    public function kompetitor()
    {
        return $this->belongsTo(Kompetitor::class, 'kompetitor_id');
    }
}