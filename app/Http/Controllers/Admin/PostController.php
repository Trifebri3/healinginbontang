<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(10);
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

public function store(Request $request)
{
    // 1. Capture only validated data (this automatically strips out '_token')
    $validatedData = $request->validate([
        'title'        => 'required|max:255',
        'title_en'     => 'nullable|max:255',
        'category'     => 'required',
        'image'        => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        'excerpt'      => 'required|max:500',
        'excerpt_en'   => 'nullable|max:500',
        'content'      => 'required',
        'content_en'   => 'nullable',
        'published_at' => 'required|date',
        'read_time'    => 'nullable|integer'
    ]);

    // 2. Safely generate slug onto our clean array
    $validatedData['slug'] = Str::slug($request->title);

    // 3. Handle Image Upload using our clean array
    if ($request->hasFile('image')) {
        $validatedData['image'] = $request->file('image')->store('posts', 'public');
    }

    // 4. Handle Meta JSON (Grabbing raw $request->tags safely without poluting the array)
    $validatedData['meta_json'] = [
        'author' => auth()->user()->name ?? 'Admin',
        'tags'   => $request->tags ? explode(',', $request->tags) : [] // Prevents error if tags empty
    ];

    // 5. This will now insert perfectly!
    Post::create($validatedData);

    return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil diterbitkan.');
}
    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

  public function update(Request $request, Post $post)
{
    $request->validate([
        'title'        => 'required|max:255',
        'title_en'     => 'nullable|max:255',
        'category'     => 'required',
        'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'excerpt'      => 'required|max:500',
        'excerpt_en'   => 'nullable|max:500',
        'content'      => 'required',
        'content_en'   => 'nullable',
        'published_at' => 'required|date',
    ]);

    // 1. Strip out form fields that do not exist as columns in your 'posts' table
    $data = $request->except(['_token', '_method', 'tags']);

    // 2. Regen the slug based on the updated title
    $data['slug'] = Str::slug($request->title);

    // 3. Handle file updates cleanly
    if ($request->hasFile('image')) {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        $data['image'] = $request->file('image')->store('posts', 'public');
    }

    // 4. Update if tags are inside meta_json (similar to your store method)
    if ($request->has('tags')) {
        $data['meta_json'] = [
            'author' => auth()->user()->name ?? 'Admin',
            'tags'   => $request->tags ? explode(',', $request->tags) : []
        ];
    }

    // 5. Update database safely
    $post->update($data);

    return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil diperbarui.');
}

    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return back()->with('success', 'Artikel berhasil dihapus.');
    }
}
