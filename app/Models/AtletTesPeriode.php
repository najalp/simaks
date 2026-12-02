<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtletTesPeriode extends Model
{
    protected $table = 'atlet_tes_periode';
    
    protected $fillable = [
        'atlet_id',
        'tanggal_tes',
        'catatan',
        'cabor_id' 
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
        return $this->hasMany(AtletHasilTes::class, 'periode_id');
    }

    public function dokumen()
    {
        return $this->hasMany(AtletTesDokumen::class, 'periode_id');
    }
}