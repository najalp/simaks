<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenagaPendukungDokumen extends Model
{
    protected $table = 'tenaga_pendukung_dokumen';

    protected $fillable = [
        'tenaga_id',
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

    public function tenaga()
    {
        return $this->belongsTo(TenagaPendukung::class, 'tenaga_id', 'id');
    }
}
