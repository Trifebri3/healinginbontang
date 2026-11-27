<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FeatureController extends Controller
{
    public function index()
    {
        $features = Feature::orderBy('order', 'asc')->get();
        return view('admin.features.index', compact('features'));
    }

    public function create()
    {
        return view('admin.features.create');
    }

// app/Http/Controllers/Admin/FeatureController.php

public function store(Request $request)
{
    // 1. Capture only the validated data array
    $validatedData = $request->validate([
        'title'          => 'required|string|max:255',
        'title_en'       => 'nullable|string|max:255',
        'description'    => 'required',
        'description_en' => 'nullable',
        'icon'           => 'required', 
        'image'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'order'          => 'nullable|integer'
    ]);

    // 2. Handle file upload using the validated array
    if ($request->hasFile('image')) {
        $validatedData['image'] = $request->file('image')->store('features', 'public');
    }

    // 3. Create the feature safely (no _token will be present)
    Feature::create($validatedData);

    return redirect()->route('admin.features.index')->with('success', 'Fitur berhasil ditambahkan.');
}

    public function edit(Feature $feature)
    {
        return view('admin.features.edit', compact('feature'));
    }

    public function update(Request $request, Feature $feature)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'title_en'       => 'nullable|string|max:255',
            'description'    => 'required',
            'description_en' => 'nullable',
            'icon'           => 'required',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'order'          => 'nullable|integer'
        ]);

        $data = $request->except(['_token', '_method']);

        if ($request->hasFile('image')) {
            // Hapus foto lama jika ada
            if ($feature->image) {
                Storage::disk('public')->delete($feature->image);
            }
            $data['image'] = $request->file('image')->store('features', 'public');
        }

        $feature->update($data);

        return redirect()->route('admin.features.index')->with('success', 'Fitur berhasil diperbarui.');
    }

    public function destroy(Feature $feature)
    {
        if ($feature->image) {
            Storage::disk('public')->delete($feature->image);
        }

        $feature->delete();

        return back()->with('success', 'Fitur berhasil dihapus.');
    }
}
