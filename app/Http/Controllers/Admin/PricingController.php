<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PricingPlan;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function index()
    {
        $plans = PricingPlan::orderBy('sort_order')->get();
        return view('admin.pricing.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.pricing.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'period' => 'nullable|string|max:50',
            'features' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'is_featured' => 'nullable|boolean',
        ]);

        $data = $request->all();
        if ($request->features) {
            $data['features'] = array_filter(array_map('trim', explode("\n", $request->features)));
        }

        PricingPlan::create($data);

        return redirect()->route('admin.pricing.index')
            ->with('success', 'Pricing Plan berhasil ditambahkan!');
    }

    public function edit(PricingPlan $pricing)
    {
        return view('admin.pricing.edit', compact('pricing'));
    }

    public function update(Request $request, PricingPlan $pricing)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'period' => 'nullable|string|max:50',
            'features' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'is_featured' => 'nullable|boolean',
        ]);

        $data = $request->all();
        if ($request->features) {
            $data['features'] = array_filter(array_map('trim', explode("\n", $request->features)));
        }

        $pricing->update($data);

        return redirect()->route('admin.pricing.index')
            ->with('success', 'Pricing Plan berhasil diperbarui!');
    }

    public function destroy(PricingPlan $pricing)
    {
        $pricing->delete();
        return redirect()->route('admin.pricing.index')
            ->with('success', 'Pricing Plan berhasil dihapus!');
    }
}