<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TesFisikUmumItem extends Model
{
    protected $table = 'tes_fisik_umum_item';

    protected $fillable = [
        'tes_fisik_umum_id',
        'nama_item',
        'tipe_nilai',   
        'satuan',
    ];

    public function kategori()
    {
        return $this->belongsTo(TesFisikUmum::class, 'tes_fisik_umum_id');
    }

    public function nilai()
    {
        return $this->hasMany(AtletTesFisikUmumNilai::class, 'item_id');
    }
}
