<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaborNomor extends Model
{
    use HasFactory;

    protected $table = 'cabor_nomors';

    protected $fillable = [
        'cabor_id',
        'no_cabor',
    ];

    public function cabor()
    {
        return $this->belongsTo(Cabor::class, 'cabor_id');
    }

    public function spesialis()
    {
        return $this->hasMany(CaborSpesialis::class, 'cabor_nomor_id');
    }
}
