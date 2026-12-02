<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParameterTest extends Model
{
    use HasFactory;

    protected $table = 'parameter_tests';

    protected $fillable = [
        'cabor_id',
        'kategori_tes_id',
        'nama_parameter',
        'satuan',
        'tipe_input',
        'opsi',
        'keterangan',
        'urutan',
    ];

    protected $casts = [
        'opsi' => 'array',
    ];

    public function cabor()
    {
        return $this->belongsTo(Cabor::class, 'cabor_id');
    }

    public function kategoriTes()
    {
        return $this->belongsTo(KategoriTes::class, 'kategori_tes_id');
    }
}
