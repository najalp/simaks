<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaborSpesialis extends Model
{
    use HasFactory;

    protected $table = 'cabor_spesialis';

    protected $fillable = [
        'cabor_nomor_id',
        'spesialis',
    ];

    public function nomor()
    {
        return $this->belongsTo(CaborNomor::class, 'cabor_nomor_id');
    }
}
