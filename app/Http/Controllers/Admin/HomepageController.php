<?php
// app/Http/Controllers/Admin/HomepageController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class HomepageController extends Controller
{
    public function index()
    {
        $hero = HomepageSection::where('section_name', 'hero')->first();
        if (!$hero) {
            $hero = HomepageSection::create([
                'section_name' => 'hero',
                'title' => 'Your Lightning Fast Delivery Partner',
                'description' => 'Facere distinctio molestiae nisi fugit tenetur repellat non praesentium nesciunt optio quis sit odio nemo quisquam.',
                'search_placeholder' => 'Your ZIP code or City. e.g. New York',
                'stats_clients' => 232,
                'stats_clients_label' => 'Clients',
                'stats_projects' => 521,
                'stats_projects_label' => 'Projects',
                'stats_support' => 1453,
                'stats_support_label' => 'Support',
                'stats_workers' => 32,
                'stats_workers_label' => 'Workers',
            ]);
        }
        
        return view('admin.homepage.index', compact('hero'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',          // TAMBAHAN BARU
            'background_map' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',      // TAMBAHAN BARU
            'search_placeholder' => 'nullable|string|max:255',
            'stats_clients' => 'nullable|integer',
            'stats_clients_label' => 'nullable|string|max:100',
            'stats_projects' => 'nullable|integer',
            'stats_projects_label' => 'nullable|string|max:100',
            'stats_support' => 'nullable|integer',
            'stats_support_label' => 'nullable|string|max:100',
            'stats_workers' => 'nullable|integer',
            'stats_workers_label' => 'nullable|string|max:100',
        ]);

        $hero = HomepageSection::where('section_name', 'hero')->first();

        // Handle Hero Image Upload
        if ($request->hasFile('hero_image')) {
            // Hapus gambar lama jika ada dan bukan default
            if ($hero->hero_image && File::exists(public_path('web/assets/img/' . $hero->hero_image))) {
                File::delete(public_path('web/assets/img/' . $hero->hero_image));
            }

            $heroImageFile = $request->file('hero_image');
            $heroImageName = 'hero-img-' . time() . '.' . $heroImageFile->getClientOriginalExtension();
            $heroImageFile->move(public_path('web/assets/img'), $heroImageName);
            $hero->hero_image = $heroImageName;
        }

        // Handle Background Map Upload
        if ($request->hasFile('background_map')) {
            // Hapus gambar lama jika ada dan bukan default
            if ($hero->background_map && File::exists(public_path('web/assets/img/' . $hero->background_map))) {
                File::delete(public_path('web/assets/img/' . $hero->background_map));
            }

            $bgMapFile = $request->file('background_map');
            $bgMapName = 'world-map-' . time() . '.' . $bgMapFile->getClientOriginalExtension();
            $bgMapFile->move(public_path('web/assets/img'), $bgMapName);
            $hero->background_map = $bgMapName;
        }

        // Update data lainnya
        $data = $request->except(['hero_image', 'background_map']);
        $hero->update($data);

        return redirect()->back()->with('success', 'Konten Hero berhasil diperbarui!');
    }
}