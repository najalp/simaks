<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedalType extends Model
{
    protected $fillable = ['name'];

    public function results()
    {
        return $this->hasMany(EventResult::class);
    }
}
