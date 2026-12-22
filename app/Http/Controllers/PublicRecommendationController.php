<?php

namespace App\Http\Controllers;

use App\Models\Recommendation;
use App\Models\RecommendationSetting;
use App\Models\HeroSetting;
use Illuminate\Http\Request;

class PublicRecommendationController extends Controller
{
    /**
     * Menampilkan katalog semua rekomendasi (Penginapan, Kuliner, Oleh-Oleh)
     */
    public function index(Request $request)
    {
        $setting = RecommendationSetting::first();
        if ($setting && !$setting->is_active) {
            abort(404);
        }

        $query = Recommendation::active();

        // Filter kategori jika ada
        if ($request->has('category') && in_array($request->category, ['penginapan', 'kuliner', 'oleh-oleh'])) {
            $query->where('category', $request->category);
        }

        // Pencarian keyword
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('location', 'like', "%{$s}%")
                  ->orWhere('badge', 'like', "%{$s}%")
                  ->orWhere('short_description', 'like', "%{$s}%");
            });
        }

        $recommendations = $query->paginate(9);
        $activeCategory = $request->get('category', 'all');

        return view('recommendations.index', compact('recommendations', 'setting', 'activeCategory'));
    }

    /**
     * Menampilkan halaman detail rekomendasi (Halaman Baru)
     */
    public function show($slug)
    {
        $setting = RecommendationSetting::first();
        if ($setting && !$setting->is_active) {
            abort(404);
        }

        $item = Recommendation::where('slug', $slug)
                              ->where('is_active', true)
                              ->firstOrFail();

        $item->increment('views');

        // Rekomendasi terkait dalam kategori yang sama
        $related = Recommendation::where('category', $item->category)
                                 ->where('id', '!=', $item->id)
                                 ->where('is_active', true)
                                 ->take(3)
                                 ->get();

        // Ambil nomor WhatsApp admin
        $heroSetting = HeroSetting::first();
        $rawWa = $heroSetting->wa_link ?? '6281252118668';
        $waClean = preg_replace('/[^0-9]/', '', $rawWa);
        $waNumber = !empty($waClean) ? $waClean : '6281252118668';

        return view('recommendations.show', compact('item', 'related', 'setting', 'waNumber'));
    }
}
