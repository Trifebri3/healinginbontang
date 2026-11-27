<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PopularDestination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PopularDestinationController extends Controller
{
    /**
     * Menampilkan daftar destinasi di halaman admin.
     */
    public function index()
    {
        $destinations = PopularDestination::orderBy('order', 'asc')->get();
        return view('admin.destinations.index', compact('destinations'));
    }

    /**
     * Menampilkan form tambah destinasi.
     */
    public function create()
    {
        return view('admin.destinations.create');
    }

    /**
     * Menyimpan data destinasi baru.
     */
public function store(Request $request)
{
    // 1. Intercept only the validated data fields (automatically strips out '_token')
    $validatedData = $request->validate([
        'name'           => 'required|string|max:255',
        'name_en'        => 'nullable|string|max:255',
        'description'    => 'required|string|max:500',
        'description_en' => 'nullable|string|max:500',
        'image'          => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        'order'          => 'nullable|integer',
        'is_active'      => 'boolean'
    ]);

    // 2. Handle image upload directly on our clean data array
    if ($request->hasFile('image')) {
        $validatedData['image'] = $request->file('image')->store('destinations', 'public');
    }

    // 3. Create the entry safely (no _token payload will be passed)
    PopularDestination::create($validatedData);

    return redirect()->route('admin.destinations.index')
        ->with('success', 'Destinasi berhasil ditambahkan!');
}

    /**
     * Menampilkan form edit destinasi.
     */
    public function edit(PopularDestination $destination)
    {
        return view('admin.destinations.edit', compact('destination'));
    }

    /**
     * Memperbarui data destinasi.
     */
 public function update(Request $request, PopularDestination $destination)
{
    $request->validate([
        'name'           => 'required|string|max:255',
        'name_en'        => 'nullable|string|max:255',
        'description'    => 'required|string|max:500',
        'description_en' => 'nullable|string|max:500',
        'image'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'order'          => 'nullable|integer',
        'is_active'      => 'boolean'
    ]);

    // 1. Strip out the metadata fields causing the MassAssignmentException
    $data = $request->except(['_token', '_method']);

    // 2. Handle Update Gambar cleanly
    if ($request->hasFile('image')) {
        // Hapus gambar lama jika ada
        if ($destination->image) {
            Storage::disk('public')->delete($destination->image);
        }
        $data['image'] = $request->file('image')->store('destinations', 'public');
    }

    // 3. Update slug jika nama berubah
    $data['slug'] = Str::slug($request->name);

    // 4. Update the model instance safely
    $destination->update($data);

    return redirect()->route('admin.destinations.index')
        ->with('success', 'Destinasi berhasil diperbarui!');
}
    /**
     * Menghapus destinasi.
     */
    public function destroy(PopularDestination $destination)
    {
        if ($destination->image) {
            Storage::disk('public')->delete($destination->image);
        }

        $destination->delete();

        return back()->with('success', 'Destinasi berhasil dihapus!');
    }
}
