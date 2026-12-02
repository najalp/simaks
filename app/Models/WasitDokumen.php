<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WasitDokumen extends Model
{
    use HasFactory;

    protected $table = 'wasit_dokumen';

    protected $fillable = [
        'wasit_id',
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
        'tanggal_terbit'      => 'date',
        'tmt'                  => 'date',
        'tanggal_berakhir'     => 'date',
    ];

    public function wasit()
    {
        return $this->belongsTo(Wasit::class, 'wasit_id', 'id');
    }

    public function getFileUrlAttribute()
    {
        return $this->file_path
            ? asset('storage/' . $this->file_path)
            : asset('admin/assets/img/no-file.png');
    }
}
