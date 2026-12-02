<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KompetitorKeterampilanPeriode extends Model
{
    use HasFactory;

    protected $table = 'kompetitor_keterampilan_periode';

    protected $fillable = [
        'kompetitor_id',
        'tanggal_tes',
        'catatan'
    ];

    public function kompetitor()
    {
        return $this->belongsTo(Kompetitor::class, 'kompetitor_id');
    }
}