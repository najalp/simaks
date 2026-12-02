<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AtletDokumen;
use App\Models\AtletPrestasi;
use App\Models\Cabor;
use App\Models\CaborNomor;
use App\Models\CaborSpesialis;
use App\Models\User;
use App\Models\AtletKategori;
use App\Models\AtletTesKesehatan;
use App\Models\AtletTesPsikologi; 
use App\Models\Pelatih;
use App\Traits\HasVerification;   

class Atlet extends Model
{
    use HasFactory, HasVerification;

    protected $table = 'atlets';

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'email',
        'gender',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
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

        'foto',
        'kode_atlet',
        'tinggi_badan',
        'berat_badan',
        'no_hp',
        'nama_ayah',
        'nama_ibu',
        'asal_sekolah',
        'asal_pembinaan',
        'nama_pembinaan',
        'nisn',
        'bpjs_kesehatan',
        'bpjs_ketenagakerjaan',
        'kategori_atlet_id',
    ];

    public function cabors()
    {
        return $this->belongsToMany(Cabor::class, 'atlet_cabor', 'atlet_id', 'cabor_id');
    }

    public function nomors()
    {
        return $this->belongsToMany(CaborNomor::class, 'atlet_nomor', 'atlet_id', 'cabor_nomor_id');
    }

    public function spesialisasis()
    {
        return $this->belongsToMany(CaborSpesialis::class, 'atlet_spesialis', 'atlet_id', 'cabor_spesialis_id');
    }

    public function pelatihs()
    {
        return $this->belongsToMany(Pelatih::class, 'atlet_pelatih', 'atlet_id', 'pelatih_id');
    }

    public function kategori()
    {
        return $this->belongsTo(AtletKategori::class, 'kategori_atlet_id', 'id');
    }

    public function dokumen()
    {
        return $this->hasMany(AtletDokumen::class, 'atlet_id', 'id');
    }

    public function prestasis()
    {
        return $this->hasMany(AtletPrestasi::class, 'atlet_id', 'id');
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

    public function eventResults()
    {
        return $this->hasMany(EventResult::class, 'atlet_id', 'id');
    }

    public function hasilEvent()
    {
        return $this->hasMany(EventCaborNomorSpesialisAtlet::class, 'atlet_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function tesKesehatan()
    {
        return $this->hasMany(AtletTesKesehatan::class, 'atlet_id')->orderBy('tanggal_tes', 'desc');
    }

    public function tesPsikologi()
    {
        return $this->hasMany(AtletTesPsikologi::class, 'atlet_id')->orderBy('tanggal_tes', 'desc');
    }

    public function keterampilanPeriode()
    {
        return $this->hasMany(AtletKeterampilanPeriode::class, 'atlet_id')->orderBy('tanggal_tes', 'desc');
    }
    
}