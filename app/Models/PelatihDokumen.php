<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelatihDokumen extends Model
{
    protected $table = 'pelatih_dokumen';

    protected $fillable = [
        'pelatih_id',
        'tipe_dokumen',
        'level',
        'nama_dokumen',
        'penyelenggara',
        'nomor_dokumen',
        'tanggal_terbit',
        'tmt',
        'tanggal_berakhir',
        'file_path',
    ];

    protected $casts = [
        'tanggal_terbit' => 'date',
        'tmt' => 'date',
        'tanggal_berakhir' => 'date',
    ];

    public function pelatih()
    {
        return $this->belongsTo(Pelatih::class, 'pelatih_id', 'id');
    }
}