<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    protected $fillable = [
        'title', 'description', 'image', 'items', 'image_position', 'sort_order'
    ];

    protected $casts = [
        'items' => 'array',
    ];
}