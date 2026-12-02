<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;
use App\Models\Wilayah; 

class Pemprov extends Model
{
    use HasFactory;

    protected $table = 'pemprov';
    protected $fillable = [
        'nama',
        'email',
        'password',
        'logo',
        'role_id',
        'remember_token',
        'provinsi_kode',
        'kabupaten_kode',
        'kecamatan_kode',
        'desa_kode',
        'alamat_detail',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
    public function provinsi()
    {
        return $this->belongsTo(Wilayah::class, 'provinsi_kode', 'kode');
    }

    public function kabupaten()
    {
        return $this->belongsTo(Wilayah::class, 'kabupaten_kode', 'kode');
    }

    public function kecamatan()
    {
        return $this->belongsTo(Wilayah::class, 'kecamatan_kode', 'kode');
    }

    public function desa()
    {
        return $this->belongsTo(Wilayah::class, 'desa_kode', 'kode');
    }

    public function getNamaProvinsiAttribute()
    {
        return $this->provinsi ? $this->provinsi->nama : null;
    }

    public function getNamaKabupatenAttribute()
    {
        return $this->kabupaten ? $this->kabupaten->nama : null;
    }

    public function getNamaKecamatanAttribute()
    {
        return $this->kecamatan ? $this->kecamatan->nama : null;
    }

    public function getNamaDesaAttribute()
    {
        return $this->desa ? $this->desa->nama : null;
    }
}
