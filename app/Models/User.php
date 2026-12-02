<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'password',
        'kode_admin',
        'kode_pemprov',
        'kode_atlet',
        'kode_pelatih',
        'kode_wasit',
        'kode_pendukung',
        'kode_cabor', 
        'avatar_path',
        'cover_path',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function cabor()
    {
        return $this->belongsTo(Cabor::class, 'kode_cabor', 'id');
    }
    
    protected static function boot()
    {
        parent::boot();

        $setUserId = function ($user) {
            $foundCode = null;

            $attributes = $user->getAttributes();

            foreach ($attributes as $key => $value) {
                if (str_starts_with($key, 'kode_') && !empty($value)) {
                    $foundCode = $value;
                }
            }

            $user->user_id = $foundCode ?? $user->id;
        };

        static::creating($setUserId);
        static::updating($setUserId);
    }
}