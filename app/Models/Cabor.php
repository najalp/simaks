<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasVerification;

class Cabor extends Model
{
    use HasFactory, HasVerification;

    protected $table = 'cabors';

    protected $fillable = [
        'nama_cabor',
        'pengurus_pbs_id',
        'gambar',
        'email',
        'user_id',
    ];

    public function pengurusPb()
    {
        return $this->belongsTo(PengurusPb::class, 'pengurus_pbs_id', 'id');
    }

    public function user()
    {
        return $this->hasOne(User::class, 'kode_cabor', 'id');
    }

    public function nomors()
    {
        return $this->hasMany(CaborNomor::class, 'cabor_id');
    }

    public function atlets()
    {
        return $this->belongsToMany(Atlet::class, 'atlet_cabor', 'cabor_id', 'atlet_id');
    }

    public function eventResults()
    {
        return $this->hasManyThrough(EventResult::class, Atlet::class, 'cabor_id', 'atlet_id', 'id', 'id');
    }

    public function tenagaPendukung()
    {
        return $this->belongsToMany(TenagaPendukung::class, 'tenaga_pendukung_cabor', 'cabor_id', 'tenaga_pendukung_id');
    }

    public function wasits()
    {
        return $this->belongsToMany(Wasit::class, 'wasit_cabor', 'cabor_id', 'wasit_id');
    }

    public function pelatih()
    {
        return $this->belongsToMany(
            Pelatih::class,
            'pelatih_cabor',
            'cabor_id',
            'pelatih_id'
        );
    }
}