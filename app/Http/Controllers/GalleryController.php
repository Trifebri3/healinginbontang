<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Menampilkan halaman utama galeri (index)
     * Menampilkan semua foto galeri dengan tampilan grid
     */
    public function index(Request $request)
    {
        // Query untuk mengambil galeri yang aktif
        $query = Gallery::where('is_active', true);

        // Filter berdasarkan tipe (opsional)
        if ($request->has('type') && in_array($request->type, ['normal', 'large', 'wide'])) {
            $query->where('type', $request->type);
        }

        // Filter pencarian berdasarkan judul
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Urutkan berdasarkan order, lalu berdasarkan id terbaru
        $galleries = $query->orderBy('order', 'asc')
                          ->orderBy('id', 'desc')
                          ->paginate(12);

        // Data untuk Bento Grid di homepage (6 foto terbaru dengan berbagai tipe)
        $featuredGalleries = Gallery::where('is_active', true)
                                   ->orderBy('order', 'asc')
                                   ->orderBy('id', 'desc')
                                   ->take(6)
                                   ->get();

        return view('galleries.index', compact('galleries', 'featuredGalleries'));
    }

    /**
     * Menampilkan detail foto galeri
     */
    public function show($id)
    {
        $gallery = Gallery::where('is_active', true)
                         ->findOrFail($id);

        $gallery->increment('views');

        // Ambil foto terkait (rekomendasi)
        $relatedGalleries = Gallery::where('is_active', true)
                                  ->where('id', '!=', $gallery->id)
                                  ->orderBy('order', 'asc')
                                  ->take(4)
                                  ->get();

        return view('galleries.show', compact('gallery', 'relatedGalleries'));
    }

    /**
     * API endpoint untuk mengambil data galeri (untuk infinite scroll atau AJAX)
     */
    public function api(Request $request)
    {
        $galleries = Gallery::where('is_active', true)
                           ->orderBy('order', 'asc')
                           ->orderBy('id', 'desc')
                           ->paginate(12);

        return response()->json($galleries);
    }

    /**
     * Menampilkan galeri berdasarkan tipe tertentu
     */
    public function byType($type)
    {
        $galleries = Gallery::where('is_active', true)
                           ->where('type', $type)
                           ->orderBy('order', 'asc')
                           ->paginate(12);

        $currentType = $type;

        return view('galleries.index', compact('galleries', 'currentType'));
    }
}
