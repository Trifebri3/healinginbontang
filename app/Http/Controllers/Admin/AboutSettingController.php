<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutSettingController extends Controller
{
public function index()
{
    // Menggunakan firstOrCreate agar ID 1 otomatis dibuat jika kosong
    $setting = AboutSetting::firstOrCreate(
        ['id' => 1],
        [
            'founder_name' => 'Nama Founder',
            'heading' => 'Judul About',
            'opening_story' => 'Cerita...',
            'quote' => 'Quote...',
            'mission_text' => 'Misi...'
        ]
    );
    return view('admin.about.index', compact('setting'));
}
    public function update(Request $request)
    {
        $setting = AboutSetting::first();

        $request->validate([
            'founder_name'     => 'required|string|max:255',
            'heading'          => 'required|string|max:255',
            'heading_en'       => 'nullable|string|max:255',
            'opening_story'    => 'required',
            'opening_story_en' => 'nullable',
            'quote'            => 'required',
            'quote_en'         => 'nullable',
            'mission_text'     => 'required',
            'mission_text_en'  => 'nullable',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only([
            'founder_name', 
            'heading', 'heading_en', 
            'opening_story', 'opening_story_en', 
            'quote', 'quote_en', 
            'mission_text', 'mission_text_en'
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($setting && $setting->image_path) {
                Storage::disk('public')->delete($setting->image_path);
            }
            // Simpan gambar baru
            $data['image_path'] = $request->file('image')->store('about', 'public');
        }

        AboutSetting::updateOrCreate(['id' => 1], $data);

        return redirect()->back()->with('success', 'Pengaturan About berhasil diperbarui!');
    }
}
