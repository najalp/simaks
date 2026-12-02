<?php
// App\Models\HomepageSection.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSection extends Model
{
    protected $table = 'homepage_sections';
    
    protected $fillable = [
        'section_name',
        'title',
        'subtitle',
        'description',
        'button_text',
        'button_link',
        'search_placeholder',
        'image',
        'hero_image',           // TAMBAHAN BARU
        'background_map',       // TAMBAHAN BARU
        'stats_clients',
        'stats_clients_label',
        'stats_projects',
        'stats_projects_label',
        'stats_support',
        'stats_support_label',
        'stats_workers',
        'stats_workers_label',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'stats_clients' => 'integer',
        'stats_projects' => 'integer',
        'stats_support' => 'integer',
        'stats_workers' => 'integer',
    ];
}