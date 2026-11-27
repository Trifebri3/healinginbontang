<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdController extends Controller
{
    /**
     * Menampilkan daftar semua iklan
     */
    public function index()
    {
        $ads = Ad::latest()->get();
        return view('admin.ads.index', compact('ads'));
    }

    /**
     * Form tambah iklan
     */
    public function create()
    {
        return view('admin.ads.create');
    }

    /**
     * Simpan iklan ke database
     */
 public function store(Request $request)
{
    // 1. Capture only the validated data fields (automatically excludes '_token')
    $validatedData = $request->validate([
        'title'      => 'required|string|max:255',
        'image'      => 'required|image|mimes:jpeg,png,jpg,webp|max:2048', 
        'link'       => 'nullable|url',
        'position'   => 'required|in:home_top,sidebar,footer',
        'start_date' => 'nullable|date',
        'end_date'   => 'nullable|date|after_or_equal:start_date',
    ]);

    // 2. Process Upload Image directly onto our clean array
    if ($request->hasFile('image')) {
        $validatedData['image'] = $request->file('image')->store('ads', 'public');
    }

    // 3. Handle checkbox boolean injection safely
    $validatedData['is_active'] = $request->has('is_active');

    // 4. Create the ad safely without unexpected field payloads crashing Eloquent
    Ad::create($validatedData);

    return redirect()->route('admin.ads.index')->with('success', 'Iklan berhasil ditambahkan!');
}
    /**
     * Form edit iklan
     */
    public function edit(Ad $ad)
    {
        return view('admin.ads.edit', compact('ad'));
    }

    /**
     * Update iklan & Ganti Gambar
     */
public function update(Request $request, Ad $ad)
{
    $request->validate([
        'title'    => 'required|string|max:255',
        'image'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'position' => 'required',
    ]);

    // 1. Strip out the metadata fields cleanly
    $data = $request->except(['_token', '_method']);

    if ($request->hasFile('image')) {
        // Hapus gambar lama jika ada file baru yang diupload
        if ($ad->image) {
            Storage::disk('public')->delete($ad->image);
        }
        // Simpan gambar baru
        $data['image'] = $request->file('image')->store('ads', 'public');
    } else {
        // Tetap gunakan gambar lama jika tidak upload baru
        $data['image'] = $ad->image;
    }

    // 2. Handle checkbox boolean injection safely
    $data['is_active'] = $request->has('is_active');

    // 3. Update the database safely
    $ad->update($data);

    return redirect()->route('admin.ads.index')->with('success', 'Iklan berhasil diperbarui!');
}
    /**
     * Hapus iklan & Gambar dari storage
     */
    public function destroy(Ad $ad)
    {
        if ($ad->image) {
            Storage::disk('public')->delete($ad->image);
        }

        $ad->delete();

        return back()->with('success', 'Iklan berhasil dihapus.');
    }
}
