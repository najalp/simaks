<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutFeature;
use Illuminate\Http\Request;

class AboutFeatureController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'icon' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        AboutFeature::create($request->all());

        return redirect()->back()->with('success', 'Feature berhasil ditambahkan!');
    }

    public function update(Request $request, AboutFeature $aboutFeature)
    {
        $request->validate([
            'icon' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $aboutFeature->update($request->all());

        return redirect()->back()->with('success', 'Feature berhasil diperbarui!');
    }

    public function destroy(AboutFeature $aboutFeature)
    {
        $aboutFeature->delete();
        return redirect()->back()->with('success', 'Feature berhasil dihapus!');
    }
}