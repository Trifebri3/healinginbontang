<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use App\Models\PromoItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::withCount('items')->latest()->get();
        return view('admin.promos.index', compact('promos'));
    }

    public function create()
    {
        return view('admin.promos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'title_en'       => 'nullable|string|max:255',
            'label'          => 'required|string|max:50',
            'label_en'       => 'nullable|string|max:50',
            'description'    => 'required|string',
            'description_en' => 'nullable|string',
            'end_date'       => 'required|date|after:now',
            'wa_link'        => 'required|url',
            // Validasi untuk items (tiket)
            'items'          => 'required|array|min:1',
            'items.*.category' => 'required|string',
            'items.*.category_en' => 'nullable|string',
            'items.*.type'     => 'required|in:main,child',
        ]);

        DB::transaction(function () use ($request) {
            // 1. Simpan Data Utama Promo
            $promo = Promo::create([
                'title'          => $request->title,
                'title_en'       => $request->title_en,
                'label'          => $request->label,
                'label_en'       => $request->label_en,
                'description'    => $request->description,
                'description_en' => $request->description_en,
                'end_date'       => $request->end_date,
                'wa_link'        => $request->wa_link,
                'is_active'      => $request->has('is_active'),
            ]);

            // 2. Simpan Item Tiket
            foreach ($request->items as $item) {
                $promo->items()->create([
                    'category'          => $item['category'],
                    'category_en'       => $item['category_en'] ?? null,
                    'type'              => $item['type'],
                    'old_price'         => $item['old_price'] ?? null,
                    'new_price'         => $item['new_price'] ?? 0,
                    'badge_text'        => $item['badge_text'] ?? null,
                    'badge_text_en'     => $item['badge_text_en'] ?? null,
                    'discount_label'    => $item['discount_label'] ?? null,
                    'discount_label_en' => $item['discount_label_en'] ?? null,
                    'short_desc'        => $item['short_desc'] ?? null,
                    'short_desc_en'     => $item['short_desc_en'] ?? null,
                    'pricing_details'   => $item['pricing_details'] ?? null,
                ]);
            }
        });

        return redirect()->route('admin.promos.index')->with('success', 'Promo berhasil diterbitkan!');
    }

    public function edit(Promo $promo)
    {
        $promo->load('items');
        return view('admin.promos.edit', compact('promo'));
    }

    public function update(Request $request, Promo $promo)
    {
        $request->validate([
            'title'    => 'required|string',
            'title_en' => 'nullable|string',
            'end_date' => 'required|date',
        ]);

        DB::transaction(function () use ($request, $promo) {
            $promo->update([
                'title'          => $request->title,
                'title_en'       => $request->title_en,
                'label'          => $request->label,
                'label_en'       => $request->label_en,
                'description'    => $request->description,
                'description_en' => $request->description_en,
                'end_date'       => $request->end_date,
                'wa_link'        => $request->wa_link,
                'is_active'      => $request->has('is_active'),
            ]);

            // Untuk penyederhanaan: Hapus item lama dan buat baru (Re-sync)
            $promo->items()->delete();
            foreach ($request->items as $item) {
                $promo->items()->create([
                    'category'          => $item['category'],
                    'category_en'       => $item['category_en'] ?? null,
                    'type'              => $item['type'],
                    'old_price'         => $item['old_price'] ?? null,
                    'new_price'         => $item['new_price'] ?? 0,
                    'badge_text'        => $item['badge_text'] ?? null,
                    'badge_text_en'     => $item['badge_text_en'] ?? null,
                    'discount_label'    => $item['discount_label'] ?? null,
                    'discount_label_en' => $item['discount_label_en'] ?? null,
                    'short_desc'        => $item['short_desc'] ?? null,
                    'short_desc_en'     => $item['short_desc_en'] ?? null,
                    'pricing_details'   => $item['pricing_details'] ?? null,
                ]);
            }
        });

        return redirect()->route('admin.promos.index')->with('success', 'Promo berhasil diperbarui!');
    }

    public function destroy(Promo $promo)
    {
        $promo->delete(); // Karena 'cascade' di migrasi, items otomatis terhapus
        return back()->with('success', 'Promo telah dihapus.');
    }
}
