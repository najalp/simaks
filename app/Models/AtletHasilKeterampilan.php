<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtletHasilKeterampilan extends Model
{
    protected $table = 'atlet_hasil_keterampilan';
    
    protected $fillable = [
        'periode_id',
        'atlet_id',
        'item_id',     
        'tipe_nilai',
        'nilai',
        'satuan',
        'catatan'
    ];

    public function periode()
    {
        return $this->belongsTo(AtletKeterampilanPeriode::class, 'periode_id');
    }

    public function item()
    {
        return $this->belongsTo(TesKeterampilan::class, 'item_id');
    }
}