<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtletKeterampilanPeriode extends Model
{
    protected $table = 'atlet_keterampilan_periode';
    
    protected $fillable = [
        'atlet_id',
        'cabor_id',
        'tanggal_tes',
        'catatan'
    ];

    protected $casts = [
        'tanggal_tes' => 'date',
    ];

    public function atlet()
    {
        return $this->belongsTo(Atlet::class, 'atlet_id');
    }

    public function cabor()
    {
        return $this->belongsTo(Cabor::class, 'cabor_id');
    }

    public function hasilTes()
    {
        return $this->hasMany(AtletHasilKeterampilan::class, 'periode_id');
    }

    public function dokumen() 
    {
        return $this->hasMany(AtletKeterampilanDokumen::class, 'periode_id');
    }
}