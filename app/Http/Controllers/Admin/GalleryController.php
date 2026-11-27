<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::orderBy('order', 'asc')->paginate(10);
        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.create');
    }

public function store(Request $request)
{
    // 1. Snag ONLY the fields defined in your validation (ignores '_token')
    $validatedData = $request->validate([
        'title'          => 'required|string|max:255',
        'title_en'       => 'nullable|string|max:255',
        'description'    => 'nullable|string',
        'description_en' => 'nullable|string',
        'image'          => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
        'type'           => 'required|in:normal,large,wide',
        'order'          => 'nullable|integer',
    ]);

    // 2. Handle image upload onto our validated array
    if ($request->hasFile('image')) {
        $validatedData['image'] = $request->file('image')->store('galleries', 'public');
    }

    // 3. Create the entry safely
    Gallery::create($validatedData);

    return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil ditambahkan.');
}

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

public function update(Request $request, Gallery $gallery)
{
    $request->validate([
        'title'          => 'required|string|max:255',
        'title_en'       => 'nullable|string|max:255',
        'description'    => 'nullable|string',
        'description_en' => 'nullable|string',
        'image'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        'type'           => 'required|in:normal,large,wide',
        'order'          => 'nullable|integer',
    ]);

    // 1. Strip out the form metadata fields safely
    $data = $request->except(['_token', '_method']);

    if ($request->hasFile('image')) {
        // 2. Hapus gambar lama jika ada penggantinya
        if ($gallery->image) {
            Storage::disk('public')->delete($gallery->image);
        }
        $data['image'] = $request->file('image')->store('galleries', 'public');
    }

    // 3. Update the database cleanly
    $gallery->update($data);

    return redirect()->route('admin.galleries.index')->with('success', 'Galeri berhasil diperbarui.');
}

    public function destroy(Gallery $gallery)
    {
        if ($gallery->image) {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }
}
