<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $table = 'site_settings';
    
    protected $fillable = [
        'site_name',
        'site_description',
        'meta_keywords',
        'logo',
        'show_logo_text',
        'favicon',
        'email',
        'phone',
        'address',
        'facebook_link',
        'twitter_link',
        'instagram_link',
        'linkedin_link',
        'navbar_menus',
        'footer_useful_links',  
        'footer_services', 
    ];

    protected $casts = [
        'navbar_menus' => 'array',
        'footer_useful_links' => 'array',
        'footer_services' => 'array', 
        'show_logo_text' => 'boolean'
    ];

    public static function getSetting()
    {
        return self::firstOrCreate(['id' => 1], [
            'site_name' => 'Logis',
            'site_description' => 'Your Lightning Fast Delivery Partner',
            'email' => 'info@logis.com',
            'show_logo_text' => true,
            'navbar_menus' => self::getDefaultMenus(),
            'footer_useful_links' => self::getDefaultUsefulLinks(), 
            'footer_services' => self::getDefaultServices(), 
        ]);
    }

    public static function getDefaultMenus()
    {
        return [
            [
                'label' => 'Home',
                'url' => '/',
                'is_active' => true,
                'children' => []
            ],
            [
                'label' => 'About',
                'url' => '/about',
                'is_active' => true,
                'children' => []
            ],
            [
                'label' => 'Services',
                'url' => '/services',
                'is_active' => true,
                'children' => []
            ],
            [
                'label' => 'Pricing',
                'url' => '/pricing',
                'is_active' => true,
                'children' => []
            ],
            [
                'label' => 'Contact',
                'url' => '/contact',
                'is_active' => true,
                'children' => []
            ]
        ];
    }

 
    public static function getDefaultUsefulLinks()
    {
        return [
            [
                'label' => 'Home',
                'url' => '/',
                'is_active' => true
            ],
            [
                'label' => 'About us',
                'url' => '/about',
                'is_active' => true
            ],
            [
                'label' => 'Services',
                'url' => '/services',
                'is_active' => true
            ],
            [
                'label' => 'Terms of service',
                'url' => '#',
                'is_active' => true
            ],
            [
                'label' => 'Privacy policy',
                'url' => '#',
                'is_active' => true
            ]
        ];
    }

    public static function getDefaultServices()
    {
        return [
            [
                'label' => 'Web Design',
                'url' => '#',
                'is_active' => true
            ],
            [
                'label' => 'Web Development',
                'url' => '#',
                'is_active' => true
            ],
            [
                'label' => 'Product Management',
                'url' => '#',
                'is_active' => true
            ],
            [
                'label' => 'Marketing',
                'url' => '#',
                'is_active' => true
            ],
            [
                'label' => 'Graphic Design',
                'url' => '#',
                'is_active' => true
            ]
        ];
    }

    public function getActiveMenus()
    {
        if (!$this->navbar_menus) {
            return self::getDefaultMenus();
        }

        return collect($this->navbar_menus)
            ->filter(function ($menu) {
                return $menu['is_active'] ?? true;
            })
            ->values()
            ->toArray();
    }


    public function getActiveUsefulLinks()
    {
        if (!$this->footer_useful_links) {
            return self::getDefaultUsefulLinks();
        }

        return collect($this->footer_useful_links)
            ->filter(function ($link) {
                return $link['is_active'] ?? true;
            })
            ->values()
            ->toArray();
    }


    public function getActiveServices()
    {
        if (!$this->footer_services) {
            return self::getDefaultServices();
        }

        return collect($this->footer_services)
            ->filter(function ($service) {
                return $service['is_active'] ?? true;
            })
            ->values()
            ->toArray();
    }
}