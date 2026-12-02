<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    public function index()
    {
        $setting = SiteSetting::getSetting();
        return view('admin.setting.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'site_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'facebook_link' => 'nullable|url',
            'twitter_link' => 'nullable|url',
            'instagram_link' => 'nullable|url',
            'linkedin_link' => 'nullable|url',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            'favicon' => 'nullable|image|mimes:ico,png|max:1024',
            'show_logo_text' => 'nullable|boolean',
            'navbar_menus' => 'nullable|json',
            'footer_useful_links' => 'nullable|json',
            'footer_services' => 'nullable|json',
        ]);

        $setting = SiteSetting::getSetting();
        if ($request->hasFile('logo')) {
            if ($setting->logo && file_exists(public_path('web/img/' . $setting->logo))) {
                unlink(public_path('web/img/' . $setting->logo));
            }
            $logoFile = $request->file('logo');
            $logoName = 'logo_' . time() . '.' . $logoFile->getClientOriginalExtension();
            $logoFile->move(public_path('web/img'), $logoName);
            $setting->logo = $logoName;
        }

        if ($request->hasFile('favicon')) {
            if ($setting->favicon && file_exists(public_path('web/img/' . $setting->favicon))) {
                unlink(public_path('web/img/' . $setting->favicon));
            }
            $faviconFile = $request->file('favicon');
            $faviconName = 'favicon_' . time() . '.' . $faviconFile->getClientOriginalExtension();
            $faviconFile->move(public_path('web/img'), $faviconName);
            $setting->favicon = $faviconName;
        }

        $data = $request->except(['logo', 'favicon']);
        if ($request->has('navbar_menus')) {
            $data['navbar_menus'] = json_decode($request->navbar_menus, true);
        }
        if ($request->has('footer_useful_links')) {
            $data['footer_useful_links'] = json_decode($request->footer_useful_links, true);
        }
        if ($request->has('footer_services')) {
            $data['footer_services'] = json_decode($request->footer_services, true);
        }
        $data['show_logo_text'] = $request->has('show_logo_text') ? 1 : 0;
        $setting->update($data);

        return redirect()->back()->with('success', 'Pengaturan website berhasil diperbarui!');
    }
}