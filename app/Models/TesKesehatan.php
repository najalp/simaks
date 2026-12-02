<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TesKesehatan extends Model
{
    use HasFactory;

    protected $table = 'tes_kesehatan';

    protected $fillable = [
        'nama_kategori',
    ];

    public function items()
    {
        return $this->hasMany(TesKesehatanItem::class, 'tes_kesehatan_id');
    }
}