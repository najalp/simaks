<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'atlet_id',
        'parameter_test_id',
        'tanggal_tes',
        'nilai',
        'catatan',
        'penguji',
    ];

    public function atlet()
    {
        return $this->belongsTo(Atlet::class);
    }

    public function parameterTest()
    {
        return $this->belongsTo(ParameterTest::class, 'parameter_test_id');
    }
}
