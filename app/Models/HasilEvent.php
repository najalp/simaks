<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'atlet_id',
        'kontingen',
        'medali',
        'cabang_nomor',
        'keterangan',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function atlet()
    {
        return $this->belongsTo(Atlet::class);
    }
}
