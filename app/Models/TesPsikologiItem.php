<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TesPsikologiItem extends Model
{
    use HasFactory;
    protected $table = 'tes_psikologi_item';
    protected $fillable = ['tes_psikologi_id', 'nama_item'];

    public function kategori()
    {
        return $this->belongsTo(TesPsikologi::class, 'tes_psikologi_id');
    }
}