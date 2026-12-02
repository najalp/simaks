<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KompetitorHasilTes extends Model
{
    protected $table = 'kompetitor_hasil_tes';

    protected $fillable = [
        'periode_id',
        'kompetitor_id',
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
        return $this->belongsTo(KompetitorTesPeriode::class, 'periode_id');
    }

    public function item()
    {
        return $this->belongsTo(TesJenisItem::class, 'item_id');
    }
}
