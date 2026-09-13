<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(): View
    {
        $locations = Location::where('is_active', true)->orderBy('name')->get();

        return view('public.locations.index', compact('locations'));
    }

    public function show(Location $location): View
    {
        abort_unless($location->is_active, 404);

        $location->load(['vehicleTypes.category']);

        $groupedTypes = $location->vehicleTypes->groupBy(fn ($type) => $type->category?->name ?? 'Alte categorii');

        return view('public.locations.show', compact('location', 'groupedTypes'));
    }
}
