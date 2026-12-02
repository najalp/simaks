<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasVerification;

class Pelatih extends Model
{
    use HasFactory, HasVerification;

    protected $table = 'pelatih';
    
    protected $fillable = [
        'user_id',
        'nik', 
        'file_ktp', 
        'foto',
        'nama_lengkap',
        'email', 
        'gender',
        'tempat_lahir',
        'tanggal_lahir',
        'nomor_hp', 
        'agama',
        'provinsi_kode',
        'kabupaten_kode',
        'kecamatan_kode',
        'desa_kode',
        'alamat_detail',
        'ktp_provinsi_kode',
        'ktp_kabupaten_kode',
        'ktp_kecamatan_kode',
        'ktp_desa_kode',
        'ktp_alamat_detail',
        'pendidikan_terakhir', 
        'file_ijazah', 
        'cabor_id', 
        'kode_pelatih',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    protected $with = ['user.roles', 'cabors']; 

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cabor()
    {
        return $this->belongsTo(Cabor::class, 'cabor_id', 'id');
    }

    public function cabors()
    {
        return $this->belongsToMany(Cabor::class, 'pelatih_cabor', 'pelatih_id', 'cabor_id')
                    ->withPivot('master_lisensi_id', 'nama_lisensi_spesifik');
    }

    public function nomors()
    {
        return $this->belongsToMany(CaborNomor::class, 'pelatih_nomor', 'pelatih_id', 'cabor_nomor_id');
    }

    public function spesialisasis()
    {
        return $this->belongsToMany(CaborSpesialis::class, 'pelatih_spesialisasi', 'pelatih_id', 'cabor_spesialis_id');
    }

    public function dokumen()
    {
        return $this->hasMany(PelatihDokumen::class, 'pelatih_id', 'id');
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

    public function ktpProvinsi()
    {
        return $this->belongsTo(Wilayah::class, 'ktp_provinsi_kode', 'kode');
    }

    public function ktpKabupaten()
    {
        return $this->belongsTo(Wilayah::class, 'ktp_kabupaten_kode', 'kode');
    }

    public function ktpKecamatan()
    {
        return $this->belongsTo(Wilayah::class, 'ktp_kecamatan_kode', 'kode');
    }

    public function ktpDesa()
    {
        return $this->belongsTo(Wilayah::class, 'ktp_desa_kode', 'kode');
    }

    public function getFotoUrlAttribute()
    {
        return $this->foto
            ? asset('storage/' . $this->foto)
            : asset('admin/assets/img/default-avatar.png');
    }
    
    public function getCaborLabelAttribute()
    {
        if ($this->cabors->count() > 0) {
            return $this->cabors->pluck('nama_cabor')->implode(', ');
        }
        return $this->cabor?->nama_cabor ?? '-';
    }

    public function getUsiaAttribute()
    {
        $usia = $this->tanggal_lahir ? $this->tanggal_lahir->diffInYears(now()) : 0;
        return (int)$usia . ' Tahun'; 
    }
}