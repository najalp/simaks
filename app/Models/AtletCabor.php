<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtletCabor extends Model
{
    use HasFactory;

    protected $table = 'atlet_cabor';

    protected $fillable = [
        'atlet_id',
        'cabor_id',
        'kategori_cabor_id',
        'nomor_cabor_id',
    ];

    public function atlet()
    {
        return $this->belongsTo(Atlet::class);
    }

    public function cabor()
    {
        return $this->belongsTo(Cabor::class);
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriCabor::class, 'kategori_cabor_id');
    }

    public function nomor()
    {
        return $this->belongsTo(NomorCabor::class, 'nomor_cabor_id');
    }
}
