<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventCabor extends Model
{
    protected $table = 'event_cabor';

    protected $fillable = [
        'event_id',
        'cabor_id'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function cabor()
    {
        return $this->belongsTo(Cabor::class, 'cabor_id');
    }

    public function nomors()
    {
        return $this->hasMany(EventCaborNomor::class, 'event_cabor_id');
    }

    public function spesialis()
    {
        return $this->hasManyThrough(
            EventCaborNomorSpesialis::class,
            EventCaborNomor::class,
            'event_cabor_id',
            'event_cabor_nomor_id',
            'id',
            'id'
        );
    }
    
}
