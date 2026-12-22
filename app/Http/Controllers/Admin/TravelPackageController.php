<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TravelPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TravelPackageController extends Controller
{
    public function index()
    {
        // Menggunakan scopeOrdered() yang kita buat di model untuk mendukung PIN & Sort Order
        $packages = TravelPackage::ordered()->get(); 
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

public function store(Request $request)
{
    // 1. Validate the incoming data
    $validatedData = $request->validate([
        'name'             => 'required|string|max:255',
        'name_en'          => 'nullable|string|max:255',
        'duration'         => 'required|string',
        'duration_en'      => 'nullable|string',
        'rating'           => 'nullable|integer|min:1|max:5',
        'promo_badge'      => 'nullable|string|max:100',
        'current_price'    => 'required|numeric',
        'old_price'        => 'nullable|numeric',
        'description'      => 'nullable|string',
        'meeting_point'    => 'nullable|string|max:255',
        'participant_note' => 'nullable|string|max:150',
        'price_note'       => 'nullable|string|max:150',
        'includes'         => 'nullable|string',
        'excludes'         => 'nullable|string',
        'itinerary'        => 'nullable|string',
        'terms'            => 'nullable|string',
        'image'            => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        'sort_order'       => 'nullable|integer',
        'is_pinned'        => 'nullable|boolean',
    ]);

    // 2. Handle the checkbox logic using the validated data array
    $validatedData['is_pinned'] = $request->has('is_pinned');

    // 3. Handle file upload
    if ($request->hasFile('image')) {
        $validatedData['image'] = $request->file('image')->store('packages', 'public');
    }

    // 4. Safe to create now! No _token will be present here.
    TravelPackage::create($validatedData);

    return redirect()->route('admin.packages.index')->with('success', 'Paket wisata berhasil diterbitkan! ✨');
}
    public function edit($id)
    {
        $package = TravelPackage::findOrFail($id);
        return view('admin.packages.edit', compact('package'));
    }

 public function update(Request $request, $id)
{
    $package = TravelPackage::findOrFail($id);

    // 1. Capture the validated data directly into an array
    $validatedData = $request->validate([
        'name'             => 'required|string|max:255',
        'name_en'          => 'nullable|string|max:255',
        'duration'         => 'required|string',
        'duration_en'      => 'nullable|string',
        'rating'           => 'nullable|integer|min:1|max:5',
        'promo_badge'      => 'nullable|string|max:100',
        'current_price'    => 'required|numeric',
        'old_price'        => 'nullable|numeric',
        'description'      => 'nullable|string',
        'meeting_point'    => 'nullable|string|max:255',
        'participant_note' => 'nullable|string|max:150',
        'price_note'       => 'nullable|string|max:150',
        'includes'         => 'nullable|string',
        'excludes'         => 'nullable|string',
        'itinerary'        => 'nullable|string',
        'terms'            => 'nullable|string',
        'image'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'sort_order'       => 'nullable|integer',
        'is_pinned'        => 'nullable|boolean',
    ]);

    // 2. Handle checkbox using the validated array
    $validatedData['is_pinned'] = $request->has('is_pinned');

    // 3. Handle file replacement
    if ($request->hasFile('image')) {
        if ($package->image) {
            Storage::disk('public')->delete($package->image);
        }
        $validatedData['image'] = $request->file('image')->store('packages', 'public');
    }

    // 4. Update using ONLY the clean, validated data (No _token or _method)
    $package->update($validatedData);

    return redirect()->route('admin.packages.index')->with('success', 'Paket wisata berhasil diperbarui! 🔄');
}

    public function destroy($id)
    {
        $package = TravelPackage::findOrFail($id);
        if ($package->image) {
            Storage::disk('public')->delete($package->image);
        }
        $package->delete();
        return back()->with('success', 'Paket telah dihapus dari sistem.');
    }
}