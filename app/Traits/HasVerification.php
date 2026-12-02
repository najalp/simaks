<?php

namespace App\Traits;

use App\Models\Verification;
use Illuminate\Support\Facades\Auth;

trait HasVerification
{
    public function verification()
    {
        return $this->morphOne(Verification::class, 'verifiable');
    }

    public function getStatusVerifikasiAttribute()
    {
        return $this->verification ? $this->verification->status : 'pending';
    }

    public function getCatatanVerifikasiAttribute()
    {
        return $this->verification ? $this->verification->catatan : null;
    }

    public function isVerified()
    {
        return $this->status_verifikasi === 'verified';
    }

    public function updateVerification($status, $catatan = null)
    {
        $userId = Auth::check() ? Auth::id() : null;

        $this->verification()->updateOrCreate(
            [], 
            [
                'status'      => $status,
                'catatan'     => $catatan,
                'verified_by' => $userId,
                'verified_at' => $status === 'verified' ? now() : null,
            ]
        );
    }

    public static function bootHasVerification()
    {
        static::created(function ($model) {
            $status = 'pending';
            $verifiedBy = null;
            $verifiedAt = null;

            if (Auth::check() && Auth::user()->hasRole(['admin', 'super-admin'])) {
                $status = 'verified';
                $verifiedBy = Auth::id();
                $verifiedAt = now();
            }
            $model->verification()->create([
                'status'      => $status,
                'verified_by' => $verifiedBy,
                'verified_at' => $verifiedAt,
            ]);
        });
        
        static::deleting(function ($model) {
            $model->verification()->delete();
        });
    }
}