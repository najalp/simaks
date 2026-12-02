<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NomorCabor extends Model
{
    use HasFactory;

    protected $table = 'nomor_cabors';

    protected $fillable = [
        'kategori_id',
        'nama_nomor',
        'keterangan',
    ];

    /**
     * Relasi: Nomor Cabor milik satu Kategori Cabor.
     */
    public function kategori()
    {
        return $this->belongsTo(KategoriCabor::class, 'kategori_id');
    }
}
