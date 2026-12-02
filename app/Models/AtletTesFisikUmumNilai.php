<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtletTesFisikUmumNilai extends Model
{
    protected $table = 'atlet_tes_fisik_umum_nilai';

    protected $fillable = [
        'periode_id',
        'atlet_id',
        'tes_fisik_umum_id',
        'item_id',
        'nilai',
        'satuan',
        'catatan',
        'tipe_nilai',
    ];

    public function periode()
    {
        return $this->belongsTo(AtletTesPeriodeFisikUmum::class, 'periode_id');
    }

    public function item()
    {
        return $this->belongsTo(TesFisikUmumItem::class, 'item_id');
    }

    public function kategori()
    {
        return $this->belongsTo(TesFisikUmum::class, 'tes_fisik_umum_id');
    }
}
