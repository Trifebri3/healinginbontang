<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recommendation;
use App\Models\RecommendationSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RecommendationController extends Controller
{
    /**
     * Menampilkan daftar semua rekomendasi dan pengaturan section
     */
    public function index(Request $request)
    {
        $setting = RecommendationSetting::firstOrCreate(
            ['id' => 1],
            [
                'is_active' => true,
                'badge' => 'Pusat Informasi Bontang',
                'title' => 'Rekomendasi Terbaik di Kota Bontang',
                'subtitle' => 'Temukan referensi penginapan nyaman, kuliner khas lezat, dan sentra oleh-oleh untuk melengkapi liburan Anda.',
            ]
        );

        $query = Recommendation::orderBy('order', 'asc')->orderBy('id', 'desc');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $recommendations = $query->paginate(15);

        return view('admin.recommendations.index', compact('recommendations', 'setting'));
    }

    /**
     * Form tambah rekomendasi
     */
    public function create()
    {
        return view('admin.recommendations.create');
    }

    /**
     * Simpan rekomendasi baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|in:penginapan,kuliner,oleh-oleh',
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'badge' => 'nullable|string|max:100',
            'badge_en' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'location_en' => 'nullable|string|max:255',
            'short_description' => 'required|string|max:500',
            'short_description_en' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'content_en' => 'nullable|string',
            'price_range' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('recommendations', 'public');
            $validated['image'] = $path;
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        Recommendation::create($validated);

        return redirect()->route('admin.recommendations.index')
                         ->with('success', 'Rekomendasi berhasil ditambahkan!');
    }

    /**
     * Form edit rekomendasi
     */
    public function edit($id)
    {
        $item = Recommendation::findOrFail($id);
        return view('admin.recommendations.edit', compact('item'));
    }

    /**
     * Update rekomendasi
     */
    public function update(Request $request, $id)
    {
        $item = Recommendation::findOrFail($id);

        $validated = $request->validate([
            'category' => 'required|in:penginapan,kuliner,oleh-oleh',
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'badge' => 'nullable|string|max:100',
            'badge_en' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'location_en' => 'nullable|string|max:255',
            'short_description' => 'required|string|max:500',
            'short_description_en' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'content_en' => 'nullable|string',
            'price_range' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($item->image && Storage::disk('public')->exists($item->image)) {
                Storage::disk('public')->delete($item->image);
            }
            $path = $request->file('image')->store('recommendations', 'public');
            $validated['image'] = $path;
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        $item->update($validated);

        return redirect()->route('admin.recommendations.index')
                         ->with('success', 'Rekomendasi berhasil diperbarui!');
    }

    /**
     * Hapus rekomendasi
     */
    public function destroy($id)
    {
        $item = Recommendation::findOrFail($id);

        if ($item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();

        return redirect()->route('admin.recommendations.index')
                         ->with('success', 'Rekomendasi berhasil dihapus!');
    }

    /**
     * Toggle On/Off Section dan Menu Navigasi di Beranda
     */
    public function updateSetting(Request $request)
    {
        $setting = RecommendationSetting::firstOrCreate(['id' => 1]);

        $setting->update([
            'is_active' => $request->has('is_active'),
            'badge' => $request->badge ?? 'Pusat Informasi Bontang',
            'title' => $request->title ?? 'Rekomendasi Terbaik di Kota Bontang',
            'subtitle' => $request->subtitle,
        ]);

        $statusMsg = $setting->is_active ? 'diaktifkan (tampil di beranda & menu)' : 'dinonaktifkan (disembunyikan dari beranda & menu)';

        return redirect()->route('admin.recommendations.index')
                         ->with('success', "Section Rekomendasi berhasil {$statusMsg}!");
    }

    /**
     * Toggle status aktif satu item
     */
    public function toggleItem($id)
    {
        $item = Recommendation::findOrFail($id);
        $item->is_active = !$item->is_active;
        $item->save();

        return back()->with('success', "Status {$item->title} berhasil diperbarui!");
    }
}
