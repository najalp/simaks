<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TesKesehatanItem extends Model
{
    use HasFactory;

    protected $table = 'tes_kesehatan_item';

    protected $fillable = [
        'tes_kesehatan_id',
        'nama_item',
        'satuan', 
        'tipe_input', 
        'auto_logic',  
    ];

    public function kategori()
    {
        return $this->belongsTo(TesKesehatan::class, 'tes_kesehatan_id');
    }
}