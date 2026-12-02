<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Wilayah;
use App\Traits\HasVerification; 

class Wasit extends Model
{
    use HasFactory, HasVerification; 

    protected $table = 'wasits';

    protected $fillable = [
        'user_id',
        'nik',
        'foto',
        'file_ktp',
        'file_ijazah',
        'nama_lengkap',
        'email',
        'gender',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'no_hp',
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
        'pengalaman_tahun',
        'status_aktif',
        'catatan',
        'kode_wasit',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    protected $with = ['user.roles', 'cabors']; 

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cabors()
    {
        return $this->belongsToMany(Cabor::class, 'wasit_cabor', 'wasit_id', 'cabor_id')
                    ->withPivot(['master_lisensi_id', 'nama_lisensi_spesifik'])
                    ->withTimestamps();
    }

    public function nomors()
    {
        return $this->belongsToMany(CaborNomor::class, 'wasit_nomor', 'wasit_id', 'cabor_nomor_id');
    }

    public function spesialisasis()
    {
        return $this->belongsToMany(CaborSpesialis::class, 'wasit_spesialisasi', 'wasit_id', 'cabor_spesialis_id');
    }

    public function dokumen()
    {
        return $this->hasMany(WasitDokumen::class, 'wasit_id', 'id');
    }

    public function provinsi() { return $this->belongsTo(Wilayah::class, 'provinsi_kode', 'kode'); }
    public function kabupaten() { return $this->belongsTo(Wilayah::class, 'kabupaten_kode', 'kode'); }
    public function kecamatan() { return $this->belongsTo(Wilayah::class, 'kecamatan_kode', 'kode'); }
    public function desa() { return $this->belongsTo(Wilayah::class, 'desa_kode', 'kode'); }

    public function ktpProvinsi() { return $this->belongsTo(Wilayah::class, 'ktp_provinsi_kode', 'kode'); }
    public function ktpKabupaten() { return $this->belongsTo(Wilayah::class, 'ktp_kabupaten_kode', 'kode'); }
    public function ktpKecamatan() { return $this->belongsTo(Wilayah::class, 'ktp_kecamatan_kode', 'kode'); }
    public function ktpDesa() { return $this->belongsTo(Wilayah::class, 'ktp_desa_kode', 'kode'); }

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
        return '-';
    }

    public function getUsiaAttribute()
    {
        $usia = $this->tanggal_lahir ? $this->tanggal_lahir->diffInYears(now()) : 0;
        return (int)$usia . ' Tahun'; 
    }

    public function scopeCariNama($query, $keyword)
    {
        if (!empty($keyword)) {
            $query->where('nama_lengkap', 'like', "%{$keyword}%");
        }
    }
}