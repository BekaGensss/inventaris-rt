<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(): View
    {
        $locations = Location::withCount('items')->orderBy('name')->get();
        return view('locations.index', compact('locations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:locations,code'],
            'name' => ['required', 'string', 'max:120'],
            'floor' => ['nullable', 'string', 'max:50'],
        ]);

        $validated['code'] = strtoupper($validated['code']);
        Location::create($validated);

        return redirect()->route('locations.index')->with('success', 'Ruangan baru berhasil ditambahkan.');
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:locations,code,' . $location->id],
            'name' => ['required', 'string', 'max:120'],
            'floor' => ['nullable', 'string', 'max:50'],
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $location->update($validated);

        return redirect()->route('locations.index')->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        if ($location->items()->exists()) {
            return back()->withErrors(['location' => 'Ruangan tidak dapat dihapus karena masih memiliki barang terdaftar.']);
        }

        $location->delete();
        return redirect()->route('locations.index')->with('success', 'Ruangan berhasil dihapus.');
    }
}
