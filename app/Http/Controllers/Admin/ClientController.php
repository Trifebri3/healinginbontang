<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::orderBy('sort_order', 'asc')->get();
        return view('admin.clients.index', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'required|image|mimes:jpeg,png,jpg,svg,webp|max:1024', // Max 1MB
        ]);

        $path = $request->file('logo')->store('clients', 'public');

        Client::create([
            'name' => $request->name,
            'logo' => $path,
            'website_link' => $request->website_link,
            'is_active' => $request->has('is_active')
        ]);

        return back()->with('success', 'Client baru berhasil ditambahkan!');
    }

    public function destroy(Client $client)
    {
        Storage::disk('public')->delete($client->logo);
        $client->delete();
        return back()->with('success', 'Client berhasil dihapus.');
    }
}
