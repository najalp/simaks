<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeaturedService;
use Illuminate\Http\Request;

class FeaturedServiceController extends Controller
{
    public function index()
    {
        $services = FeaturedService::orderBy('sort_order')->get();
        return view('admin.featured-services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.featured-services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'icon' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'link' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        FeaturedService::create($request->all());

        return redirect()->route('admin.featured-services.index')
            ->with('success', 'Featured Service berhasil ditambahkan!');
    }

    public function edit(FeaturedService $featuredService)
    {
        return view('admin.featured-services.edit', compact('featuredService'));
    }

    public function update(Request $request, FeaturedService $featuredService)
    {
        $request->validate([
            'icon' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'link' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        $featuredService->update($request->all());

        return redirect()->route('admin.featured-services.index')
            ->with('success', 'Featured Service berhasil diperbarui!');
    }

    public function destroy(FeaturedService $featuredService)
    {
        $featuredService->delete();
        return redirect()->route('admin.featured-services.index')
            ->with('success', 'Featured Service berhasil dihapus!');
    }
}