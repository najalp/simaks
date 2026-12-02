<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtletTesPeriodeFisikUmum extends Model
{
    protected $table = 'atlet_tes_periode_fisik_umum';

    protected $fillable = [
        'atlet_id',
        'tanggal_tes',
        'catatan',
    ];

    protected $dates = ['tanggal_tes'];

    public function atlet()
    {
        return $this->belongsTo(Atlet::class, 'atlet_id');
    }

    public function nilai()
    {
        return $this->hasMany(AtletTesFisikUmumNilai::class, 'periode_id');
    }

    public function dokumen()
    {
        return $this->hasMany(AtletTesDokumenFisikUmum::class, 'periode_id');
    }
}
