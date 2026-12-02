<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TesFisikCabor extends Model
{
    protected $table = 'tes_fisik_cabor';

    protected $fillable = [
        'cabor_id',
        'gender',
        'nama_fisik',
        'satuan',
    ];

    public function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }
}
