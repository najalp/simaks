<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TesKeterampilan extends Model
{
    protected $table = 'tes_keterampilan';

    protected $fillable = [
        'cabor_id',
        'gender',
        'nama_keterampilan',
        'satuan',
        
    ];

    public function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }
}
