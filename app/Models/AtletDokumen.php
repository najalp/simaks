<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtletDokumen extends Model
{
    use HasFactory;

    protected $table = 'atlet_documents';

    protected $fillable = [
        'atlet_id',
        'jenis',
        'file_path',
    ];

    public function atlet()
    {
        return $this->belongsTo(Atlet::class, 'atlet_id');
    }
}
