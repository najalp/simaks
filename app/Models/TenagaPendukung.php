<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasVerification;

class TenagaPendukung extends Model
{
    use HasFactory, HasVerification;

    protected $table = 'tenaga_pendukung';

    protected $fillable = 
    [
        'user_id',
        'nik',
        'file_ktp',
        'nama_lengkap',
        'email',
        'gender',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'nomor_hp',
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
        'peran',
        'sertifikasi',
        'foto',
        'status',
        'kode_pendukung',
        'cabor_utama_id',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    protected $with = ['user.roles', 'dokumen'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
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

    public function dokumen()
    {
        return $this->hasMany(TenagaPendukungDokumen::class, 'tenaga_id', 'id');
    }

    public function cabors()
    {
        return $this->belongsToMany(Cabor::class, 'tenaga_pendukung_cabor', 'tenaga_pendukung_id', 'cabor_id');
    }

    public function nomors()
    {
        return $this->belongsToMany(CaborNomor::class, 'tenaga_pendukung_nomor', 'tenaga_pendukung_id', 'cabor_nomor_id');
    }

    public function spesialisasis()
    {
        return $this->belongsToMany(CaborSpesialis::class, 'tenaga_pendukung_spesialis', 'tenaga_pendukung_id', 'cabor_spesialis_id');
    }

    public function getFotoUrlAttribute()
    {
        return $this->foto
            ? asset('storage/' . $this->foto)
            : asset('admin/assets/img/iconuser.png');
    }

    public function getUsiaAttribute()
    {
        return $this->tanggal_lahir
            ? $this->tanggal_lahir->age  
            : null;
    }
}