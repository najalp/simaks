<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtletHasilTes extends Model
{
    protected $table = 'atlet_hasil_tes';
    
    protected $fillable = [
        'periode_id',
        'atlet_id',
        'kategori_id', 
        'jenis_id',    
        'item_id',     
        'tipe_nilai',
        'nilai',
        'satuan',
        'catatan'
    ];

    public function periode()
    {
        return $this->belongsTo(AtletTesPeriode::class, 'periode_id');
    }

    public function tesFisikCabor()
    {
        return $this->belongsTo(TesFisikCabor::class, 'item_id');
    }

    public function item()
    {
        return $this->belongsTo(TesFisikCabor::class, 'item_id');
    }
}