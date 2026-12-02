<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Verification extends Model
{
    use HasFactory;

    protected $table = 'verifications';

    protected $fillable = [
        'verifiable_type',
        'verifiable_id',
        'status',
        'catatan',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    
    public function verifiable()
    {
        return $this->morphTo();
    }

    
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}