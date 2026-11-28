<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(): View
    {
        $locations = Location::withCount('routes')->orderBy('name')->get();

        return view('admin.locations.index', compact('locations'));
    }

    public function create(): View
    {
        return view('admin.locations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'area_or_building' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        Location::create($validated);

        return redirect()
            ->route('admin.locations.index')
            ->with('success', 'Lokasi sekolah berhasil ditambahkan.');
    }

    public function edit(Location $location): View
    {
        return view('admin.locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'area_or_building' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $location->update($validated);

        return redirect()
            ->route('admin.locations.index')
            ->with('success', 'Lokasi sekolah berhasil diperbarui.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        if ($location->routes()->exists()) {
            return back()->with('error', 'Lokasi tidak dapat dihapus karena masih terpakai pada rute topik kunjungan.');
        }

        $location->delete();

        return redirect()
            ->route('admin.locations.index')
            ->with('success', 'Lokasi sekolah berhasil dihapus.');
    }
}
