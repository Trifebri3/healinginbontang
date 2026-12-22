<?php

namespace App\Http\Controllers;

use App\Models\PopularDestination;
use Illuminate\Http\Request;

class PubPopularDestinationController extends Controller
{
    /**
     * Menampilkan semua destinasi populer di halaman publik
     * Untuk ditampilkan di halaman beranda atau halaman khusus destinasi
     */
    public function index(Request $request)
    {
        // Query untuk mengambil destinasi yang aktif
        $query = PopularDestination::where('is_active', true);

        // Filter pencarian berdasarkan nama
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Ambil semua destinasi yang aktif, urutkan berdasarkan order
        $destinations = $query->orderBy('order', 'asc')
                             ->orderBy('id', 'desc')
                             ->paginate(12);

        // Untuk halaman beranda - ambil 6 destinasi teratas
        $featuredDestinations = PopularDestination::where('is_active', true)
                                                  ->orderBy('order', 'asc')
                                                  ->take(6)
                                                  ->get();

        // Data statistik untuk filter (opsional)
        $totalDestinations = PopularDestination::where('is_active', true)->count();

        return view('pub.destinations.index', compact(
            'destinations',
            'featuredDestinations',
            'totalDestinations'
        ));
    }

    /**
     * Menampilkan detail destinasi berdasarkan slug
     * Untuk halaman detail destinasi
     */
    public function show($slug)
    {
        // Cari destinasi berdasarkan slug, pastikan aktif
        $destination = PopularDestination::where('slug', $slug)
                                        ->where('is_active', true)
                                        ->firstOrFail();

        $destination->increment('views');

        // Ambil destinasi terkait (rekomendasi)
        // Destinasi dengan kategori sama atau acak
        $relatedDestinations = PopularDestination::where('is_active', true)
                                                ->where('id', '!=', $destination->id)
                                                ->orderBy('order', 'asc')
                                                ->take(4)
                                                ->get();

        // Destinasi terpopuler (untuk sidebar)
        $popularDestinations = PopularDestination::where('is_active', true)
                                                ->where('id', '!=', $destination->id)
                                                ->orderBy('order', 'asc')
                                                ->take(5)
                                                ->get();

        return view('pub.destinations.show', compact(
            'destination',
            'relatedDestinations',
            'popularDestinations'
        ));
    }

    /**
     * API endpoint untuk mengambil data destinasi (AJAX)
     * Untuk infinite scroll atau filter dinamis
     */
    public function api(Request $request)
    {
        $query = PopularDestination::where('is_active', true);

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $destinations = $query->orderBy('order', 'asc')
                             ->orderBy('id', 'desc')
                             ->paginate(12);

        return response()->json($destinations);
    }

    /**
     * Menampilkan destinasi berdasarkan urutan tertentu
     * Untuk filter berdasarkan rekomendasi
     */
    public function featured()
    {
        $destinations = PopularDestination::where('is_active', true)
                                         ->orderBy('order', 'asc')
                                         ->take(8)
                                         ->get();

        return response()->json($destinations);
    }

    /**
     * Menampilkan destinasi untuk halaman beranda (blade component)
     * Digunakan untuk partial view yang dipanggil di homepage
     */
    public function homepage()
    {
        $destinations = PopularDestination::where('is_active', true)
                                         ->orderBy('order', 'asc')
                                         ->take(6)
                                         ->get();

        return view('components.pub.destinations-home', compact('destinations'));
    }
}
