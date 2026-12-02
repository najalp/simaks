<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KompetitorTesDokumen extends Model
{
    protected $table = 'kompetitor_tes_dokumen';

    protected $fillable = [
        'periode_id',
        'kategori_id',
        'nama_file',
        'file_path',
        'keterangan'
    ];

    public function periode()
    {
        return $this->belongsTo(KompetitorTesPeriode::class, 'periode_id');
    }
}
