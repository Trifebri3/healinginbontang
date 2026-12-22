<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fleet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FleetController extends Controller
{
    public function index()
    {
        $fleets = Fleet::orderBy('order', 'asc')->orderBy('id', 'asc')->get();
        return view('admin.fleets.index', compact('fleets'));
    }

    public function create()
    {
        return view('admin.fleets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'badge' => 'nullable|string|max:120',
            'capacity' => 'nullable|string|max:120',
            'summary' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'charter_price_text' => 'nullable|string|max:150',
            'charter_note' => 'nullable|string|max:255',
            'specs' => 'nullable|string',
            'facilities' => 'nullable|string',
            'safety' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('fleets', 'public');
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        Fleet::create($validated);

        return redirect()->route('admin.fleets.index')->with('success', 'Armada kapal berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $fleet = Fleet::findOrFail($id);
        return view('admin.fleets.edit', compact('fleet'));
    }

    public function update(Request $request, $id)
    {
        $fleet = Fleet::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'badge' => 'nullable|string|max:120',
            'capacity' => 'nullable|string|max:120',
            'summary' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'charter_price_text' => 'nullable|string|max:150',
            'charter_note' => 'nullable|string|max:255',
            'specs' => 'nullable|string',
            'facilities' => 'nullable|string',
            'safety' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($fleet->image && Storage::disk('public')->exists($fleet->image)) {
                Storage::disk('public')->delete($fleet->image);
            }
            $validated['image'] = $request->file('image')->store('fleets', 'public');
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        $fleet->update($validated);

        return redirect()->route('admin.fleets.index')->with('success', 'Armada kapal berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $fleet = Fleet::findOrFail($id);
        if ($fleet->image && Storage::disk('public')->exists($fleet->image)) {
            Storage::disk('public')->delete($fleet->image);
        }
        $fleet->delete();

        return back()->with('success', 'Armada kapal berhasil dihapus.');
    }
}
