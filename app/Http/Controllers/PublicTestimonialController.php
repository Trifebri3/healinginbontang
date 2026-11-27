<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicTestimonialController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name'     => 'required|string|max:255',
            'location' => 'required|string|max:100',
            'message'  => 'required|string|min:10',
            'rating'   => 'required|integer|min:1|max:5',
            'photo'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Max 2MB
        ]);

        // 2. Handle Upload Foto (Jika ada)
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('testimonials', 'public');
        }

        // 3. Simpan ke Database
        Testimonial::create([
            'name'      => $request->name,
            'location'  => $request->location,
            'message'   => $request->message,
            'rating'    => $request->rating,
            'photo'     => $photoPath,
            'is_active' => false, // Default false agar admin bisa moderasi dulu
        ]);

        return back()->with('success', __('Terima kasih! Testimoni Anda akan ditampilkan setelah ditinjau admin.'));
    }
}
