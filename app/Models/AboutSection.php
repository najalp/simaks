<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
    protected $table = 'about_section';
    
    protected $fillable = [
        'title', 'description', 'image', 'video_url'
    ];

    public function features()
    {
        return $this->hasMany(AboutFeature::class, 'about_section_id'); // TAMBAHKAN 'about_section_id'
    }

    public static function getContent()
    {
        return self::first() ?? self::create([
            'title' => 'About Us',
            'description' => 'Your company description here.',
        ]);
    }
}