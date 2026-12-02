<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtletTesPsikologiDetail extends Model
{
    use HasFactory;

    protected $table = 'atlet_tes_psikologi_detail';
    
    protected $fillable = [
        'atlet_tes_psikologi_id', 'tes_psikologi_item_id', 'hasil', 'catatan'
    ];
}