<?php
// pepey
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PricingPlan extends Model
{
    protected $fillable = [
        'name', 'price', 'currency', 'period', 'features', 
        'button_text', 'button_link', 'is_featured', 'sort_order'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'features' => 'array',
        'is_featured' => 'boolean',
    ];
}