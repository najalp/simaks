<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KompetitorTesPeriode extends Model
{
    protected $table = 'kompetitor_tes_periode';

    protected $fillable = [
        'kompetitor_id',
        'tanggal_tes',
        'catatan'
    ];

    protected $dates = ['tanggal_tes'];

    public function kompetitor()
    {
        return $this->belongsTo(\App\Models\Kompetitor::class, 'kompetitor_id');
    }

    public function hasil()
    {
        return $this->hasMany(KompetitorHasilTes::class, 'periode_id');
    }

    public function dokumen()
    {
        return $this->hasMany(KompetitorTesDokumen::class, 'periode_id');
    }
}
