<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtletTesDokumenFisikUmum extends Model
{
    protected $table = 'atlet_tes_dokumen_fisik_umum';

    protected $fillable = [
        'periode_id',
        'kategori_id',
        'nama_file',
        'file_path',
        'keterangan',
    ];

    public function periode()
    {
        return $this->belongsTo(AtletTesPeriodeFisikUmum::class, 'periode_id');
    }

    public function kategori()
    {
        return $this->belongsTo(TesFisikUmum::class, 'kategori_id');
    }
}
