<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtletTesKesehatanDetail extends Model
{
    use HasFactory;

    protected $table = 'atlet_tes_kesehatan_detail';
    
    protected $fillable = [
        'atlet_tes_kesehatan_id', 'tes_kesehatan_item_id', 'hasil', 'catatan'
    ];

    public function header()
    {
        return $this->belongsTo(AtletTesKesehatan::class, 'atlet_tes_kesehatan_id');
    }

    public function item()
    {
        return $this->belongsTo(TesKesehatanItem::class, 'tes_kesehatan_item_id');
    }
}