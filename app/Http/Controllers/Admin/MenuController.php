<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('roles')->orderBy('order', 'asc')->paginate(13);
        
        $roles = Role::orderBy('name', 'asc')->get(); 

        $menuEdit = null; 

        return view('admin.menus.index', compact('menus', 'menuEdit', 'roles'));
    }

    public function edit($id)
    {
        $menus = Menu::with('roles')->orderBy('order', 'asc')->paginate(13);
        $roles = Role::orderBy('name', 'asc')->get(); 
        
        $menuEdit = Menu::with('roles')->findOrFail($id);

        return view('admin.menus.index', compact('menus', 'menuEdit', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'roles' => 'required|array', 
            'order' => 'required|integer',
        ]);

        $data = $request->all();

        if (!$request->is_section) {
            $permName = 'menu_' . Str::slug($request->name, '_');
            $data['permission_name'] = $permName;
            Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
        }

        $menu = Menu::create($data);

        $menu->roles()->sync($request->roles);

        return redirect()->route('admin.menus.index')
                         ->with('success', 'Menu berhasil dibuat & Hak Akses Role disimpan!');
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'roles' => 'array', 
            'order' => 'required|integer',
        ]);

        $menu->update($request->all());

        if($request->has('roles')){
            $menu->roles()->sync($request->roles);
        }

        return redirect()->route('admin.menus.index')
                         ->with('success', 'Menu diperbarui!');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete(); 

        return redirect()->route('admin.menus.index')
                         ->with('success', 'Menu dihapus!');
    }

    public function create()
    {
        return redirect()->route('admin.menus.index');
    }
}