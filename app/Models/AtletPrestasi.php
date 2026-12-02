<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtletPrestasi extends Model
{
    use HasFactory;

    protected $table = 'atlet_prestasis';

    protected $fillable = [
        'atlet_id',
        'rekam_jejak_kejuaraan_id',
        'rekam_jejak_kejuaraan_jenis_id',
        'cabor_id',
        'cabor_nomor_id',
        'cabor_spesialis_id',
        'event',
        'tahun',
        'tempat',
        'prestasi',
        'catatan',
    ];

    public function atlet()
    {
        return $this->belongsTo(Atlet::class);
    }

    public function cabor()
    {
        return $this->belongsTo(Cabor::class, 'cabor_id');
    }

    public function nomorCabor()
    {
        return $this->belongsTo(CaborNomor::class, 'cabor_nomor_id');
    }

    public function spesialisCabor()
    {
        return $this->belongsTo(CaborSpesialis::class, 'cabor_spesialis_id');
    }

    public function kategoriKejuaraan()
    {
        return $this->belongsTo(RekamJejakKejuaraan::class, 'rekam_jejak_kejuaraan_id');
    }

    public function jenisKejuaraan()
    {
        return $this->belongsTo(RekamJejakJenis::class, 'rekam_jejak_kejuaraan_jenis_id');
    }

    public function rekamKejuaraan()
    {
        return $this->belongsTo(RekamJejakKejuaraan::class, 'rekam_jejak_kejuaraan_id');
    }

    public function rekamJenis()
    {
        return $this->belongsTo(RekamJejakJenis::class, 'rekam_jejak_kejuaraan_jenis_id');
    }
}
