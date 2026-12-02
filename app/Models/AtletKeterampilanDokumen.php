<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtletKeterampilanDokumen extends Model
{
    protected $table = 'atlet_keterampilan_dokumen';
    protected $fillable = ['periode_id', 'atlet_id', 'nama_file', 'file_path', 'keterangan'];

    public function periode() {
        return $this->belongsTo(AtletKeterampilanPeriode::class, 'periode_id');
    }
}