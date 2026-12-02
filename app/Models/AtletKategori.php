<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtletKategori extends Model
{
    protected $table = 'atlet_kategoris';

    protected $fillable = [
        'nama_kategori',
    ];

    public function atlets()
    {
        return $this->hasMany(Atlet::class, 'kategori_atlet_id');
    }
}
