<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CallToAction extends Model
{
    protected $table = 'call_to_action';
    
    protected $fillable = [
        'title', 'description', 'button_text', 'button_link', 'background_image'
    ];

    public static function getContent()
    {
        return self::first() ?? self::create([
            'title' => 'Call To Action',
            'description' => 'Your CTA description here.',
            'button_text' => 'Call To Action',
            'button_link' => '#'
        ]);
    }
}