<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KompetitorTesPeriodeFisikUmum extends Model
{
    protected $table = 'kompetitor_tes_periode_fisik_umum';

    protected $fillable = [
        'kompetitor_id',
        'tanggal_tes',
        'catatan',
    ];

    protected $dates = ['tanggal_tes'];

    public function kompetitor()
    {
        return $this->belongsTo(Kompetitor::class, 'kompetitor_id');
    }

    public function nilai()
    {
        return $this->hasMany(KompetitorTesFisikUmumNilai::class, 'periode_id');
    }

    public function dokumen()
    {
        return $this->hasMany(KompetitorTesDokumenFisikUmum::class, 'periode_id');
    }
}
