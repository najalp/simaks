<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasVerification;

class PengurusPb extends Model
{
    use HasFactory, HasVerification;

    protected $table = 'pengurus_pbs';

    protected $fillable = [
        'nama_singkat',
        'nama_lengkap',
        'ketua_umum',
        'sekretaris_umum',
        'bendahara_umum',
        'alamat_sekretariat',
        'province_id',
        'regency_id',
        'district_id',
        'village_id',
        'nomor_kontak',
        'email_resmi',
        'nomor_sk',
        'tanggal_sk',
        'masa_bakti_mulai',
        'masa_bakti_selesai',
        'logo',
        'file_sk',
    ];

    public function cabors()
    {
        return $this->hasMany(Cabor::class, 'pengurus_pbs_id', 'id');
    }

    public function getStatusSkAttribute()
    {
        if (!$this->masa_bakti_selesai) return 'Tidak Diketahui';
        return date('Y') > $this->masa_bakti_selesai ? 'Kadaluwarsa' : 'Aktif';
    }

    public function province() { return $this->belongsTo(Wilayah::class, 'province_id', 'kode'); }
    public function regency() { return $this->belongsTo(Wilayah::class, 'regency_id', 'kode'); }
    public function district() { return $this->belongsTo(Wilayah::class, 'district_id', 'kode'); }
    public function village() { return $this->belongsTo(Wilayah::class, 'village_id', 'kode'); }
}