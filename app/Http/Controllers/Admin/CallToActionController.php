<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CallToAction;
use Illuminate\Http\Request;

class CallToActionController extends Controller
{
    public function index()
    {
        $cta = CallToAction::getContent();
        return view('admin.cta.index', compact('cta'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $cta = CallToAction::first();
        if ($request->hasFile('background_image')) {
            if ($cta->background_image && file_exists(public_path('web/assets/img/' . $cta->background_image))) {
                unlink(public_path('web/assets/img/' . $cta->background_image));
            }

            $imageFile = $request->file('background_image');
            $imageName = 'cta_bg_' . time() . '.' . $imageFile->getClientOriginalExtension();
            $imageFile->move(public_path('web/assets/img'), $imageName);
            $cta->background_image = $imageName;
        }

        $cta->update($request->except('background_image'));

        return redirect()->back()->with('success', 'Call to Action berhasil diperbarui!');
    }
}