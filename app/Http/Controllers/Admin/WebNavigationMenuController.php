<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebNavigationMenu;
use Illuminate\Http\Request;

class WebNavigationMenuController extends Controller
{
    public function index()
    {
        return view('admin.menu.index', [
            'menus' => WebNavigationMenu::whereNull('parent_id')
                        ->orderBy('ordering')
                        ->with('children.children')
                        ->get()
        ]);
    }

    public function create()
    {
        return view('admin.menu.create', [
            'parents' => WebNavigationMenu::orderBy('name')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'url'       => 'nullable|string|max:500',
            'parent_id' => 'nullable|exists:web_navigation_menus,id',
            'ordering'  => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        WebNavigationMenu::create([
            'name'      => $request->name,
            'url'       => $request->url,
            'parent_id' => $request->parent_id,
            'ordering'  => $request->ordering ?? 0,
            'is_active' => $request->is_active ?? 1,
        ]);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    public function edit($id)
    {
        return view('admin.menu.edit', [
            'menu'    => WebNavigationMenu::findOrFail($id),
            'parents' => WebNavigationMenu::where('id', '!=', $id)->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $menu = WebNavigationMenu::findOrFail($id);

        $request->validate([
            'name'      => 'required|string|max:255',
            'url'       => 'nullable|string|max:500',
            'parent_id' => 'nullable|exists:web_navigation_menus,id',
            'ordering'  => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $menu->update([
            'name'      => $request->name,
            'url'       => $request->url,
            'parent_id' => $request->parent_id,
            'ordering'  => $request->ordering ?? 0,
            'is_active' => $request->is_active ?? 1,
        ]);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil diperbarui!');
    }

    public function destroy($id)
    {
        WebNavigationMenu::findOrFail($id)->delete();
        return back()->with('success', 'Menu berhasil dihapus!');
    }
}
