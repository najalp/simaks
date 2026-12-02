<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\KompetitorDokumen;
use App\Models\KompetitorPrestasi;
use App\Models\Cabor;
use App\Models\CaborNomor;
use App\Models\CaborSpesialis;
use App\Models\AtletKategori; 
use App\Models\KompetitorTesKesehatan;
use App\Models\KompetitorTesPsikologi; 
use App\Models\Pelatih;
use App\Traits\HasVerification;   

class Kompetitor extends Model
{
    use HasFactory, HasVerification;

    protected $table = 'kompetitors';

    protected $fillable = [
        'nama_lengkap',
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
        'kode_kompetitor',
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
        'kategori_kompetitor_id',
    ];

    public function cabors()
    {
        return $this->belongsToMany(Cabor::class, 'kompetitor_cabor', 'kompetitor_id', 'cabor_id');
    }

    public function nomors()
    {
        return $this->belongsToMany(CaborNomor::class, 'kompetitor_nomor', 'kompetitor_id', 'cabor_nomor_id');
    }

    public function spesialisasis()
    {
        return $this->belongsToMany(CaborSpesialis::class, 'kompetitor_spesialis', 'kompetitor_id', 'cabor_spesialis_id');
    }

    public function pelatihs()
    {
        return $this->belongsToMany(Pelatih::class, 'kompetitor_pelatih', 'kompetitor_id', 'pelatih_id');
    }

    public function kategori()
    {
        return $this->belongsTo(AtletKategori::class, 'kategori_kompetitor_id', 'id');
    }

    public function dokumen()
    {
        return $this->hasMany(KompetitorDokumen::class, 'kompetitor_id', 'id');
    }

    public function prestasis()
    {
        return $this->hasMany(KompetitorPrestasi::class, 'kompetitor_id', 'id');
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
        return $this->hasMany(EventResult::class, 'kompetitor_id', 'id');
    }

    public function hasilEvent()
    {
        return $this->hasMany(EventCaborNomorSpesialisAtlet::class, 'kompetitor_id');
    }

    public function tesKesehatan()
    {
        return $this->hasMany(KompetitorTesKesehatan::class, 'kompetitor_id')->orderBy('tanggal_tes', 'desc');
    }

    public function tesPsikologi()
    {
        return $this->hasMany(KompetitorTesPsikologi::class, 'kompetitor_id')->orderBy('tanggal_tes', 'desc');
    }

    public function keterampilanPeriode()
    {
        return $this->hasMany(KompetitorKeterampilanPeriode::class, 'kompetitor_id')->orderBy('tanggal_tes', 'desc');
    }
}