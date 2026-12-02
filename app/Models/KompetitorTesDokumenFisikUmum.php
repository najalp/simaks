<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KompetitorTesDokumenFisikUmum extends Model
{
    protected $table = 'kompetitor_tes_dokumen_fisik_umum';

    protected $fillable = [
        'periode_id',
        'kategori_id',
        'nama_file',
        'file_path',
        'keterangan',
    ];

    public function periode()
    {
        return $this->belongsTo(KompetitorTesPeriodeFisikUmum::class, 'periode_id');
    }

    public function kategori()
    {
        return $this->belongsTo(TesFisikUmum::class, 'kategori_id');
    }
}
