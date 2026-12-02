<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventCaborNomorSpesialisAtlet extends Model
{
    use HasFactory;

    protected $table = 'event_cabor_nomor_spesialis_atlet';

    protected $fillable = [
        'event_id',
        'event_cabor_id',
        'event_cabor_nomor_id',
        'event_cabor_nomor_sp_id',
        'atlet_id',
        'medali',
        'nilai'
    ];

 
    public function atlet()
    {
        return $this->belongsTo(Atlet::class, 'atlet_id');
    }


    public function eventCaborNomorSpesialis()
    {
        return $this->belongsTo(EventCaborNomorSpesialis::class, 'event_cabor_nomor_sp_id');
    }

    public function spesialis()
    {
        return $this->belongsTo(EventCaborNomorSpesialis::class, 'event_cabor_nomor_sp_id');
    }

    public function eventCaborNomor()
    {
        return $this->belongsTo(EventCaborNomor::class, 'event_cabor_nomor_id');
    }

    public function eventCabor()
    {
        return $this->belongsTo(EventCabor::class, 'event_cabor_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}