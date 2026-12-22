<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TravelController;
use App\Http\Controllers\TravelPostController;
use App\Http\Controllers\GalleryController as PublicGalleryController;
use App\Http\Controllers\PubPopularDestinationController;
use App\Http\Controllers\PublicTestimonialController;
use App\Http\Controllers\PublicRecommendationController;
use App\Http\Controllers\Admin\HeroController;
use App\Http\Controllers\Admin\AboutSettingController;
use App\Http\Controllers\Admin\TravelPackageController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\PopularDestinationController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\AdController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\RecommendationController as AdminRecommendationController;
use App\Http\Controllers\Admin\FleetController as AdminFleetController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;
use App\Http\Controllers\Admin\AccountController as AdminAccountController;
use App\Models\Testimonial;

/*
|--------------------------------------------------------------------------
| Language Switch Route
|--------------------------------------------------------------------------
*/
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
Route::get('/', function () {
    return view('welcome');
});

// Lightweight WhatsApp Booking Click Tracker (rate limited)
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
})->whereNumber('id')->middleware('throttle:60,1')->name('track.click');

Route::get('/packages', [TravelController::class, 'index'])->name('packages.index');
Route::get('/packages/{slug}', [TravelController::class, 'show'])->name('packages.show');

Route::get('/rekomendasi', [PublicRecommendationController::class, 'index'])->name('recommendations.index');
Route::get('/rekomendasi/{slug}', [PublicRecommendationController::class, 'show'])->name('recommendations.show');

Route::get('/blog', [TravelPostController::class, 'index'])->name('posts.index');
Route::get('/blog/{slug}', [TravelPostController::class, 'show'])->name('posts.show');

Route::prefix('galeri')->name('galleries.')->group(function () {
    Route::get('/', [PublicGalleryController::class, 'index'])->name('index');
    Route::get('/type/{type}', [PublicGalleryController::class, 'byType'])->name('byType');
    Route::get('/{id}', [PublicGalleryController::class, 'show'])->name('show');
    Route::get('/api/data', [PublicGalleryController::class, 'api'])->name('api');
});

Route::prefix('destinasi')->name('destinations.')->group(function () {
    Route::get('/', [PubPopularDestinationController::class, 'index'])->name('index');
    Route::get('/featured', [PubPopularDestinationController::class, 'featured'])->name('featured');
    Route::get('/api/data', [PubPopularDestinationController::class, 'api'])->name('api');
    Route::get('/{slug}', [PubPopularDestinationController::class, 'show'])->name('show');
});

Route::post('/testimonial/submit', [PublicTestimonialController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('testimonial.store');

Route::get('/sitemap.xml', function () {
    $packages = \App\Models\TravelPackage::all();
    $destinations = \App\Models\PopularDestination::where('is_active', true)->get();
    $posts = \App\Models\Post::where('published_at', '<=', now())->get();

    return response()->view('public.sitemap', compact('packages', 'destinations', 'posts'))
                     ->header('Content-Type', 'text/xml');
})->name('sitemap');

Route::view('/eco-tourism', 'pages.eco_tourism')->name('eco.tourism');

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

Route::get('/.well-known/ard.json', function () {
    $path = public_path('.well-known/ard.json');
    if (file_exists($path)) {
        return response(file_get_contents($path), 200)
            ->header('Content-Type', 'application/json; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=86400');
    }
    abort(404);
});

/*
|--------------------------------------------------------------------------
| Authenticated Dashboard & Profile
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'auth.session', 'verified'])->name('dashboard');

Route::middleware(['auth', 'auth.session'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Panel Routes (ALL PROTECTED BY AUTH MIDDLEWARE)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'auth.session'])->group(function () {
    // 1. Set Up Tampilan
    Route::get('/hero', [HeroController::class, 'index'])->name('hero.index');
    Route::post('/hero', [HeroController::class, 'store'])->name('hero.store');
    Route::get('/site-settings', [AdminSiteSettingController::class, 'index'])->name('site-settings.index');
    Route::post('/site-settings', [AdminSiteSettingController::class, 'update'])->name('site-settings.update');
    Route::get('/about', [AboutSettingController::class, 'index'])->name('about.index');
    Route::post('/about/update', [AboutSettingController::class, 'update'])->name('about.update');
    Route::resource('features', FeatureController::class);
    Route::resource('promos', PromoController::class);
    Route::resource('ads', AdController::class);

    // Pengaturan Akun & Keamanan Admin
    Route::get('/account', [AdminAccountController::class, 'index'])->name('account.index');
    Route::patch('/account/profile', [AdminAccountController::class, 'updateProfile'])->name('account.profile');
    Route::put('/account/password', [AdminAccountController::class, 'updatePassword'])->name('account.password');

    // 2. Konten & Upload
    Route::resource('packages', TravelPackageController::class);
    Route::resource('destinations', PopularDestinationController::class);
    Route::resource('fleets', AdminFleetController::class);
    Route::resource('galleries', AdminGalleryController::class);
    Route::resource('clients', ClientController::class);
    Route::post('recommendations/setting', [AdminRecommendationController::class, 'updateSetting'])->name('recommendations.setting');
    Route::post('recommendations/{id}/toggle', [AdminRecommendationController::class, 'toggleItem'])->whereNumber('id')->name('recommendations.toggle');
    Route::resource('recommendations', AdminRecommendationController::class);

    // Testimoni
    Route::get('/testimonials', fn () => view('admin.testimonials'))->name('testimonials.index');
    Route::post('/testimonial/approve/{id}/{status}', function ($id, $status) {
        $testi = Testimonial::findOrFail($id);
        $testi->update(['is_active' => $status == '1']);
        return back()->with('success', 'Status testimoni berhasil diperbarui!');
    })->whereNumber('id')->whereIn('status', ['0', '1'])->name('testimonials.approve');

    // 3. Berita / Artikel
    Route::resource('posts', PostController::class);

    // Upload Gambar untuk Rich Text Editor (Summernote)
    Route::post('editor/upload-image', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
        ]);
        $path = $request->file('image')->store('editor', 'public');
        return response()->json([
            'url' => asset('storage/' . $path),
        ]);
    })->middleware('throttle:30,1')->name('editor.upload');
});

require __DIR__.'/auth.php';
