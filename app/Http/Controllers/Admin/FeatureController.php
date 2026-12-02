<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use Illuminate\Http\Request;

class FeatureController extends Controller
{
    public function index()
    {
        $features = Feature::orderBy('sort_order')->get();
        return view('admin.features.index', compact('features'));
    }

    public function create()
    {
        return view('admin.features.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'items' => 'nullable|string',
            'image_position' => 'required|in:left,right',
        ]);

        $data = $request->all();
        if ($request->items) {
            $data['items'] = array_filter(array_map('trim', explode("\n", $request->items)));
        }
        if ($request->hasFile('image')) {
            $imageFile = $request->file('image');
            $imageName = 'feature_' . time() . '.' . $imageFile->getClientOriginalExtension();
            $imageFile->move(public_path('web/assets/img'), $imageName);
            $data['image'] = $imageName;
        }

        Feature::create($data);

        return redirect()->route('admin.features.index')
            ->with('success', 'Feature berhasil ditambahkan!');
    }

    public function edit(Feature $feature)
    {
        return view('admin.features.edit', compact('feature'));
    }

    public function update(Request $request, Feature $feature)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'items' => 'nullable|string',
            'image_position' => 'required|in:left,right',
        ]);

        $data = $request->except('image');
        if ($request->items) {
            $data['items'] = array_filter(array_map('trim', explode("\n", $request->items)));
        }
        if ($request->hasFile('image')) {
            if ($feature->image && file_exists(public_path('web/assets/img/' . $feature->image))) {
                unlink(public_path('web/assets/img/' . $feature->image));
            }

            $imageFile = $request->file('image');
            $imageName = 'feature_' . time() . '.' . $imageFile->getClientOriginalExtension();
            $imageFile->move(public_path('web/assets/img'), $imageName);
            $data['image'] = $imageName;
        }

        $feature->update($data);

        return redirect()->route('admin.features.index')
            ->with('success', 'Feature berhasil diperbarui!');
    }

    public function destroy(Feature $feature)
    {
        if ($feature->image && file_exists(public_path('web/assets/img/' . $feature->image))) {
            unlink(public_path('web/assets/img/' . $feature->image));
        }
        
        $feature->delete();
        return redirect()->route('admin.features.index')
            ->with('success', 'Feature berhasil dihapus!');
    }
}