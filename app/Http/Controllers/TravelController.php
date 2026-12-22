<?php

namespace App\Http\Controllers;

use App\Models\TravelPackage;
use Illuminate\Http\Request;

class TravelController extends Controller
{
    public function index(Request $request)
    {
        $query = TravelPackage::query();

        // Fitur Search - Tetap mempertahankan keamanan input
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        /**
         * Fitur Sorting
         * Jika ada request sort, kita gunakan order manual.
         * Jika tidak ada, kita gunakan scopeOrdered() agar PIN & Sort Order dari admin aktif.
         */
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_low':
                    $query->orderBy('current_price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('current_price', 'desc');
                    break;
                case 'latest':
                    $query->orderBy('created_at', 'desc');
                    break;
                default:
                    $query->ordered(); // Menggunakan default sorting (PIN & Sort Order)
                    break;
            }
        } else {
            // Default: Tampilkan yang di-PIN di atas, lalu urutan sort_order
            $query->ordered();
        }

        // Pagination: 9 paket per halaman dengan tetap mempertahankan parameter URL
        $packages = $query->paginate(9)->withQueryString();

        return view('public.packages.index', compact('packages'));
    }

    public function show($slug)
    {
        // Cari paket berdasarkan slug, jika tidak ada langsung 404
        $package = TravelPackage::where('slug', $slug)->firstOrFail();
        $package->increment('views');

        return view('public.packages.show', compact('package'));
    }
}