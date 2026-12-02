<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TesFisikUmum extends Model
{
    protected $table = 'tes_fisik_umum';

    protected $fillable = [
        'nama_kategori',
    ];

    public function items()
    {
        return $this->hasMany(TesFisikUmumItem::class, 'tes_fisik_umum_id');
    }

    public function nilai()
    {
        return $this->hasMany(AtletTesFisikUmumNilai::class, 'tes_fisik_umum_id');
    }

    public function dokumen()
    {
        return $this->hasMany(AtletTesDokumenFisikUmum::class, 'kategori_id');
    }
}
