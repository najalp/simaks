<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekamJejakJenis extends Model
{
    protected $table = 'rekam_jejak_jenis';

    protected $fillable = [
        'rekam_jejak_kejuaraan_id',
        'nama_jenis',
    ];

    public function kejuaraan(): BelongsTo
    {
        return $this->belongsTo(RekamJejakKejuaraan::class, 'rekam_jejak_kejuaraan_id');
    }
}
