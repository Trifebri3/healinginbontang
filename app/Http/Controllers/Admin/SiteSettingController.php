<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    public function index()
    {
        $setting = SiteSetting::firstOrCreate(['id' => 1]);
        return view('admin.site_settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = SiteSetting::firstOrCreate(['id' => 1]);

        $validated = $request->validate([
            'site_name' => 'nullable|string|max:150',
            'tagline' => 'nullable|string|max:500',
            'address' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:150',
            'phone_display' => 'nullable|string|max:80',
            'instagram_url' => 'nullable|url|max:255',
            'tiktok_url' => 'nullable|url|max:255',
            'facebook_url' => 'nullable|url|max:255',
            'hero_no_min_label' => 'nullable|string|max:120',
            'hero_trust_pills' => 'nullable|string',
            'pkg_eyebrow' => 'nullable|string|max:120',
            'pkg_title' => 'nullable|string|max:200',
            'pkg_subtitle' => 'nullable|string|max:500',
            'pkg_banner_text' => 'nullable|string|max:255',
            'desti_eyebrow' => 'nullable|string|max:120',
            'desti_title' => 'nullable|string|max:200',
            'desti_subtitle' => 'nullable|string|max:500',
            'armada_eyebrow' => 'nullable|string|max:120',
            'armada_title' => 'nullable|string|max:200',
            'armada_subtitle' => 'nullable|string|max:500',
            'why_badge' => 'nullable|string|max:120',
            'why_title' => 'nullable|string|max:200',
            'why_subtitle' => 'nullable|string|max:500',
            'why_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'galeri_eyebrow' => 'nullable|string|max:120',
            'galeri_title' => 'nullable|string|max:200',
            'galeri_subtitle' => 'nullable|string|max:500',
            'testi_eyebrow' => 'nullable|string|max:120',
            'testi_title' => 'nullable|string|max:200',
            'testi_subtitle' => 'nullable|string|max:500',
            'artikel_eyebrow' => 'nullable|string|max:120',
            'artikel_title' => 'nullable|string|max:200',
            'artikel_subtitle' => 'nullable|string|max:500',
            'cta_title' => 'nullable|string|max:200',
            'cta_subtitle' => 'nullable|string|max:500',
            'cta_button_text' => 'nullable|string|max:120',
        ]);

        if ($request->hasFile('why_image')) {
            if ($setting->why_image && Storage::disk('public')->exists($setting->why_image)) {
                Storage::disk('public')->delete($setting->why_image);
            }
            $validated['why_image'] = $request->file('why_image')->store('site', 'public');
        }

        $setting->update($validated);
        SiteSetting::clearCache();

        return back()->with('success', 'Pengaturan situs berhasil disimpan dan langsung aktif di website!');
    }
}
