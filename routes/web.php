<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\HeroController;
use App\Http\Controllers\TravelController;

// Language Switch Route
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Lightweight WhatsApp Booking Click Tracker (for Favorite Content Stats)
Route::get('/track-click/{type}/{id}', function (string $type, int $id) {
    $model = match ($type) {
        'package' => \App\Models\TravelPackage::find($id),
        'fleet' => \App\Models\Fleet::find($id),
        'recommendation' => \App\Models\Recommendation::find($id),
        default => null,
    };
    if ($model) {
        $model->increment('booking_clicks');
    }
    return response()->noContent();
})->whereNumber('id')->name('track.click');

// URL: /packages
Route::get('/packages', [TravelController::class, 'index'])->name('packages.index');

// URL: /packages/explore-mangrove
Route::get('/packages/{slug}', [TravelController::class, 'show'])->name('packages.show');

// Rekomendasi Publik (Penginapan, Kuliner, Oleh-Oleh)
use App\Http\Controllers\PublicRecommendationController;
Route::get('/rekomendasi', [PublicRecommendationController::class, 'index'])->name('recommendations.index');
Route::get('/rekomendasi/{slug}', [PublicRecommendationController::class, 'show'])->name('recommendations.show');



Route::get('/', function () {
    return view('welcome');
});

Route::get('/sitemap.xml', function () {
    $packages = \App\Models\TravelPackage::all();
    $destinations = \App\Models\PopularDestination::where('is_active', true)->get();
    $posts = \App\Models\Post::where('published_at', '<=', now())->get();

    return response()->view('public.sitemap', compact('packages', 'destinations', 'posts'))
                     ->header('Content-Type', 'text/xml');
})->name('sitemap');

Route::view('/eco-tourism', 'pages.eco_tourism')->name('eco.tourism');

/*
|--------------------------------------------------------------------------
| User Dashboard & Profile (Breeze/Jetstream Default)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Panel Routes (Prefix: admin)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified'])->group(function () {

    // Hero Settings
    Route::get('/hero', [HeroController::class, 'index'])->name('hero.index');
    Route::post('/hero', [HeroController::class, 'store'])->name('hero.store');

    // About Settings


    // Travel Packages & Features (Resource Routes)


});


use App\Http\Controllers\Admin\AboutSettingController;

Route::prefix('admin')->group(function () {
    Route::get('/about', [AboutSettingController::class, 'index'])->name('admin.about.index');
    Route::post('/about/update', [AboutSettingController::class, 'update'])->name('admin.about.update');
});
use App\Http\Controllers\Admin\TravelPackageController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('packages', TravelPackageController::class);
});



use App\Http\Controllers\Admin\FeatureController;

Route::prefix('admin')->name('admin.')->group(function () {
    // Route CRUD Resource untuk Features
    Route::resource('features', FeatureController::class);
});

use App\Http\Controllers\Admin\PostController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('posts', PostController::class);
});


use App\Http\Controllers\TravelPostController;

// Halaman Daftar Artikel
Route::get('/blog', [TravelPostController::class, 'index'])->name('posts.index');

// Halaman Detail Artikel
Route::get('/blog/{slug}', [TravelPostController::class, 'show'])->name('posts.show');


use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\GalleryController as PublicGalleryController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('galleries', AdminGalleryController::class);
});

Route::prefix('galeri')->name('galleries.')->group(function () {
    Route::get('/', [PublicGalleryController::class, 'index'])->name('index');
    Route::get('/type/{type}', [PublicGalleryController::class, 'byType'])->name('byType');
    Route::get('/{id}', [PublicGalleryController::class, 'show'])->name('show');
    Route::get('/api/data', [PublicGalleryController::class, 'api'])->name('api');
});
use App\Http\Controllers\Admin\PopularDestinationController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('destinations', PopularDestinationController::class);
});




use App\Http\Controllers\PubPopularDestinationController;

// Route untuk destinasi populer publik
Route::prefix('destinasi')->name('destinations.')->group(function () {
    Route::get('/', [PubPopularDestinationController::class, 'index'])->name('index');
    Route::get('/featured', [PubPopularDestinationController::class, 'featured'])->name('featured');
    Route::get('/api/data', [PubPopularDestinationController::class, 'api'])->name('api');
    Route::get('/{slug}', [PubPopularDestinationController::class, 'show'])->name('show');
});
use App\Http\Controllers\Admin\PromoController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('promos', PromoController::class);
});


use App\Http\Controllers\PublicTestimonialController;

Route::post('/testimonial/submit', [PublicTestimonialController::class, 'store'])->name('testimonial.store');



use App\Http\Controllers\Admin\AdController;
use App\Http\Controllers\Admin\ClientController;
// Pastikan ada grup admin seperti ini
Route::prefix('admin')->name('admin.')->group(function () {

    // Menggunakan Resource Route (Otomatis mencakup index, create, store, edit, update, destroy)
    Route::resource('ads', AdController::class);
    Route::resource('clients', ClientController::class);

});

use App\Http\Controllers\Admin\RecommendationController as AdminRecommendationController;
use App\Http\Controllers\Admin\FleetController as AdminFleetController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::post('recommendations/setting', [AdminRecommendationController::class, 'updateSetting'])->name('recommendations.setting');
    Route::get('recommendations/{id}/toggle', [AdminRecommendationController::class, 'toggleItem'])->name('recommendations.toggle');
    Route::resource('recommendations', AdminRecommendationController::class);

    // Armada / Kapal Wisata
    Route::resource('fleets', AdminFleetController::class);

    // Pengaturan Situs (Kontak, Footer, Sosmed, Judul Section, CTA)
    Route::get('site-settings', [AdminSiteSettingController::class, 'index'])->name('site-settings.index');
    Route::post('site-settings', [AdminSiteSettingController::class, 'update'])->name('site-settings.update');

    // Upload Gambar untuk Rich Text Editor (Summernote)
    Route::post('editor/upload-image', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
        ]);
        $path = $request->file('image')->store('editor', 'public');
        return response()->json([
            'url' => asset('storage/' . $path),
        ]);
    })->name('editor.upload');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
use App\Models\Testimonial;

Route::get('/admin/testimonial/approve/{id}/{status}', function ($id, $status) {
    $testi = Testimonial::findOrFail($id);
    // Ubah status (1 untuk aktif, 0 untuk nonaktif)
    $testi->update(['is_active' => $status == '1']);
    
    return back()->with('success', 'Status testimoni berhasil diperbarui!');
    
})->middleware(['auth']); // Pastikan hanya admin yang bisa akses
Route::get('/admin/testimonials', function () {
    return view('admin.testimonials');
})->middleware(['auth']);



Route::get('/llms.txt', function () {
    $path = public_path('llms.txt');
    if (file_exists($path)) {
        return response(file_get_contents($path), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=86400');
    }
    abort(404);
});

Route::get('/llms-full.txt', function () {
    $path = public_path('llms-full.txt');
    if (file_exists($path)) {
        return response(file_get_contents($path), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=86400');
    }
    abort(404);
});

Route::get('/robots.txt', function () {
    $path = public_path('robots.txt');
    if (file_exists($path)) {
        return response(file_get_contents($path), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=86400');
    }
    abort(404);
});

require __DIR__.'/auth.php';
