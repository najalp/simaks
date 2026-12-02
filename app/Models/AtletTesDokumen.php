<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtletTesDokumen extends Model
{
    protected $table = 'atlet_tes_dokumen';
    
    protected $fillable = ['periode_id', 'atlet_id', 'kategori_id', 'nama_file', 'file_path', 'keterangan'];

    public function periode()
    {
        return $this->belongsTo(AtletTesPeriode::class, 'periode_id');
    }

    public function atlet()
    {
        return $this->belongsTo(Atlet::class, 'atlet_id');
    }
    
    public function kategori()
    {
        return $this->belongsTo(TesKategori::class, 'kategori_id');
    }
}