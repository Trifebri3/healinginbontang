<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class TravelPostController extends Controller
{
    /**
     * Menampilkan daftar semua artikel (Blog Page)
     */
    public function index(Request $request)
    {
        $query = Post::query();

        // Fitur Pencarian jika ada input 'search'
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('category', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan kategori jika ada
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        // Ambil artikel yang sudah dipublikasikan, urutkan dari yang terbaru
        $posts = $query->where('published_at', '<=', now())
                       ->orderBy('published_at', 'desc')
                       ->paginate(9);

        return view('posts.index', compact('posts'));
    }

    /**
     * Menampilkan isi lengkap artikel (Single Post Page)
     */
    public function show($slug)
    {
        // Cari artikel berdasarkan slug, jika tidak ada tampilkan 404
        $post = Post::where('slug', $slug)
                    ->where('published_at', '<=', now())
                    ->firstOrFail();

        $post->increment('views');

        // Ambil artikel terkait (kategori sama, kecuali artikel yang sedang dibuka)
        $relatedPosts = Post::where('category', $post->category)
                            ->where('id', '!=', $post->id)
                            ->limit(3)
                            ->get();

        return view('posts.show', compact('post', 'relatedPosts'));
    }
}
