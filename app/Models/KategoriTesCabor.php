<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriTesCabor extends Model
{
    use HasFactory;

    protected $table = 'kategori_tes_cabor';

    protected $fillable = [
        'cabor_id',
        'kategori_tes_id',
    ];

    public function cabor()
    {
        return $this->belongsTo(Cabor::class, 'cabor_id');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriTes::class, 'kategori_tes_id');
    }
}
