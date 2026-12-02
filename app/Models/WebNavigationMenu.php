<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebNavigationMenu extends Model
{
    protected $table = 'web_navigation_menus';
    protected $guarded = ['id'];

    public function children()
    {
        return $this->hasMany(WebNavigationMenu::class, 'parent_id')
                    ->orderBy('ordering');
    }
}
