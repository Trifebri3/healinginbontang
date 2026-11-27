<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSetting;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    public function index()
    {
        // Mengambil data pertama, jika tidak ada maka buat objek kosong
        $hero = HeroSetting::first() ?? new HeroSetting();
        return view('admin.hero.index', compact('hero'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'subtitle' => 'required|string|max:255',
            'subtitle_en' => 'nullable|string|max:255',
            'video_url' => 'required|url',
            'wa_link' => 'required|string',
        ]);

        // Mengupdate data ID 1 atau membuat baru jika belum ada
        HeroSetting::updateOrCreate(
            ['id' => 1],
            $request->only(['title', 'title_en', 'subtitle', 'subtitle_en', 'video_url', 'wa_link'])
        );

        return back()->with('success', 'Hero Section berhasil diperbarui!');
    }
}
