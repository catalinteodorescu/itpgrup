<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(): View
    {
        $locations = Location::orderBy('name')->get();

        return view('admin.locations.index', compact('locations'));
    }

    public function create(): View
    {
        return view('admin.locations.form', ['location' => new Location]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);

        Location::create($data);

        return redirect()->route('admin.locations.index')->with('status', 'Stație adăugată.');
    }

    public function edit(Location $location): View
    {
        return view('admin.locations.form', compact('location'));
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $data = $this->validated($request, $location);
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);

        $location->update($data);

        return redirect()->route('admin.locations.index')->with('status', 'Stație actualizată.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        $location->delete();

        return redirect()->route('admin.locations.index')->with('status', 'Stație ștearsă.');
    }

    private function validated(Request $request, ?Location $location = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'alpha_dash', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'working_hours_mon_fri' => ['nullable', 'string', 'max:50'],
            'working_hours_sat' => ['nullable', 'string', 'max:50'],
            'working_hours_sun' => ['nullable', 'string', 'max:50'],
            'appointments_per_hour' => ['required', 'integer', 'min:1', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'name' => $data['name'],
            'slug' => $data['slug'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'working_hours' => [
                'mon_fri' => $data['working_hours_mon_fri'] ?? null,
                'sat' => $data['working_hours_sat'] ?? null,
                'sun' => $data['working_hours_sun'] ?? null,
            ],
            'appointments_per_hour' => $data['appointments_per_hour'],
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
