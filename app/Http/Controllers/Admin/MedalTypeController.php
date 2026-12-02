<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MedalType;
use Illuminate\Http\Request;

class MedalTypeController extends Controller
{
    public function index()
    {
        $medals = MedalType::orderBy('id', 'ASC')->paginate(20);
        return view('admin.event.medals.index', compact('medals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:200|unique:medal_types,name',
        ]);

        MedalType::create([
            'name' => $request->name
        ]);

        return redirect()->route('admin.medal.type.index')
                         ->with('success', 'Jenis medali berhasil ditambahkan.');
    }

    public function update(Request $request, MedalType $medal_type)
    {
        $request->validate([
            'name' => 'required|max:200|unique:medal_types,name,' . $medal_type->id,
        ]);

        $medal_type->update([
            'name' => $request->name
        ]);

        return redirect()->route('admin.medal.type.index')
                         ->with('success', 'Jenis medali berhasil diperbarui.');
    }

    public function destroy(MedalType $medal_type)
    {
        $medal_type->delete();

        return redirect()->route('admin.medal.type.index')
                         ->with('success', 'Jenis medali berhasil dihapus.');
    }
}
