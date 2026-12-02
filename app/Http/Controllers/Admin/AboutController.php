<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use App\Models\AboutFeature;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $about = AboutSection::with('features')->first();
        
        if (!$about) {
            $about = AboutSection::create([
                'title' => 'About Us',
                'description' => 'Your company description here.',
            ]);
        }
        
        return view('admin.about.index', compact('about'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $about = AboutSection::first();
        if ($request->hasFile('image')) {
            if ($about->image && file_exists(public_path('web/assets/img/' . $about->image))) {
                unlink(public_path('web/assets/img/' . $about->image));
            }

            $imageFile = $request->file('image');
            $imageName = 'about_' . time() . '.' . $imageFile->getClientOriginalExtension();
            $imageFile->move(public_path('web/assets/img'), $imageName);
            $about->image = $imageName;
        }

        $about->update($request->except('image'));

        return redirect()->back()->with('success', 'About Section berhasil diperbarui!');
    }
}