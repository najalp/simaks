<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventCaborNomor extends Model
{
    protected $table = 'event_cabor_nomor';

    protected $fillable = [
        'event_cabor_id',
        'cabor_nomor_id'
    ];

    public function eventCabor()
    {
        return $this->belongsTo(EventCabor::class, 'event_cabor_id');
    }

    public function nomor()
    {
        return $this->belongsTo(CaborNomor::class, 'cabor_nomor_id')
                    ->withDefault([
                        'nama_nomor' => '-',
                        'no_cabor' => '-' 
                    ]);
    }

    public function spesialis()
    {
        return $this->hasMany(
            EventCaborNomorSpesialis::class,
            'event_cabor_nomor_id'
        );
    }

    public function peserta()
    {
        return $this->hasManyThrough(
            EventCaborNomorSpesialisAtlet::class,
            EventCaborNomorSpesialis::class,
            'event_cabor_nomor_id',    
            'event_cabor_nomor_sp_id',  
            'id',                        
            'id'                        
        );
    }
}