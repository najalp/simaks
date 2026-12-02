<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutFeature extends Model
{
    protected $fillable = [
        'about_section_id', 
        'icon', 
        'title', 
        'description', 
        'sort_order'
    ];
    public function aboutSection()
    {
        return $this->belongsTo(AboutSection::class);
    }
}