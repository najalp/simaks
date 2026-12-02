<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KompetitorDokumen extends Model
{
    use HasFactory;

    protected $table = 'kompetitor_documents';

    protected $fillable = [
        'kompetitor_id',
        'jenis',
        'file_path',
    ];

    public function kompetitor()
    {
        return $this->belongsTo(Kompetitor::class, 'kompetitor_id');
    }
}
