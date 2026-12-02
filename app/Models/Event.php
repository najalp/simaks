<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasVerification; 

class Event extends Model
{
    use HasVerification; 

    protected $table = 'events';

    protected $fillable = [
        'user_id', 
        'nama_event',
        'rekam_jejak_jenis_id',
        'gambar_event',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function cabors()
    {   
        return $this->hasMany(EventCabor::class, 'event_id');
    }

    public function jenis()
    {
        return $this->belongsTo(\App\Models\RekamJejakJenis::class, 'rekam_jejak_jenis_id');
    }

    public function eventCabors()
    {
        return $this->hasMany(EventCabor::class, 'event_id');
    }

    public function getTotalCaborAttribute()
    {
        return $this->eventCabors->count();
    }

    public function getTotalNomorAttribute()
    {
        return $this->eventCabors
            ->flatMap(fn($c) => $c->nomors)
            ->count();
    }

    public function getTotalSpesialisAttribute()
    {
        return $this->eventCabors
            ->flatMap(fn($c) => $c->nomors)
            ->flatMap(fn($n) => $n->spesialis)
            ->count();
    }

    public function getTotalAtletAttribute()
    {
        return $this->eventCabors
            ->flatMap(fn($c) => $c->nomors)
            ->flatMap(fn($n) => $n->spesialis)
            ->flatMap(fn($s) => $s->atlets)
            ->count();
    }
}