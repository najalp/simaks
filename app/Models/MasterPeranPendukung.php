<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterPeranPendukung extends Model
{
    use HasFactory;

    protected $table = 'master_peran_pendukungs';

    protected $fillable = [
        'kategori_tim',
        'nama_peran',
    ];

    // (Opsional untuk kedepannya) Relasi ke Tenaga Pendukung jika peran_id digunakan
    /*
    public function tenagaPendukungs()
    {
        return $this->hasMany(TenagaPendukung::class, 'peran_id', 'id');
    }
    */
}