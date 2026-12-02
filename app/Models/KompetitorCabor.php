<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KompetitorCabor extends Model
{
    use HasFactory;

    protected $table = 'kompetitor_cabor';

    protected $fillable = [
        'kompetitor_id',
        'cabor_id',
        'kategori_cabor_id',
        'nomor_cabor_id',
    ];

    public function kompetitor()
    {
        return $this->belongsTo(Kompetitor::class);
    }

    public function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriCabor::class, 'kategori_cabor_id');
    }

    public function nomor()
    {
        return $this->belongsTo(NomorCabor::class, 'nomor_cabor_id');
    }
}
