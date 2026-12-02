<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RekamJejakKejuaraan extends Model
{
    protected $table = 'rekam_jejak_kejuaraan';

    protected $fillable = [
        'nama_kejuaraan',
    ];

    public function jenis(): HasMany
    {
        return $this->hasMany(RekamJejakJenis::class, 'rekam_jejak_kejuaraan_id');
    }
}
