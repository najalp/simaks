<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventCaborNomorSpesialis extends Model
{
    protected $table = 'event_cabor_nomor_spesialis';

    protected $fillable = [
        'event_cabor_nomor_id',
        'cabor_spesialis_id',
    ];

    public function spesialis()
    {
        return $this->belongsTo(CaborSpesialis::class, 'cabor_spesialis_id');
    }

    public function eventCaborNomor()
    {
        return $this->belongsTo(EventCaborNomor::class, 'event_cabor_nomor_id');
    }

    public function atlets()
    {
        return $this->hasMany(
            EventCaborNomorSpesialisAtlet::class,
            'event_cabor_nomor_sp_id'
        );
    }

    public function nomor()
    {
        return $this->hasOneThrough(
            CaborNomor::class,       
            EventCaborNomor::class,  
            'id',                    
            'id',                    
            'event_cabor_nomor_id',  
            'cabor_nomor_id'         
        );
    }
}