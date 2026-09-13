<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\VehicleCategory;
use App\Models\VehicleType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleTypeController extends Controller
{
    public function index(): View
    {
        $vehicleTypes = VehicleType::with('category')->orderBy('name')->get();

        return view('admin.vehicle-types.index', compact('vehicleTypes'));
    }

    public function create(): View
    {
        return view('admin.vehicle-types.form', [
            'vehicleType' => new VehicleType,
            'categories' => VehicleCategory::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'vehicle_category_id' => ['required', 'exists:vehicle_categories,id'],
            'is_active' => ['nullable', 'boolean'],
            'prices' => ['array'],
            'prices.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        $vehicleType = VehicleType::create([
            'name' => $data['name'],
            'vehicle_category_id' => $data['vehicle_category_id'],
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->syncPrices($vehicleType, $data['prices'] ?? []);

        return redirect()->route('admin.vehicle-types.index')->with('status', 'Tip vehicul adăugat.');
    }

    public function edit(VehicleType $vehicleType): View
    {
        $vehicleType->load('locationPrices');

        return view('admin.vehicle-types.form', [
            'vehicleType' => $vehicleType,
            'categories' => VehicleCategory::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, VehicleType $vehicleType): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'vehicle_category_id' => ['required', 'exists:vehicle_categories,id'],
            'is_active' => ['nullable', 'boolean'],
            'prices' => ['array'],
            'prices.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        $vehicleType->update([
            'name' => $data['name'],
            'vehicle_category_id' => $data['vehicle_category_id'],
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->syncPrices($vehicleType, $data['prices'] ?? []);

        return redirect()->route('admin.vehicle-types.index')->with('status', 'Tip vehicul actualizat.');
    }

    public function destroy(VehicleType $vehicleType): RedirectResponse
    {
        $vehicleType->delete();

        return redirect()->route('admin.vehicle-types.index')->with('status', 'Tip vehicul șters.');
    }

    private function syncPrices(VehicleType $vehicleType, array $prices): void
    {
        foreach ($prices as $locationId => $price) {
            if ($price === null || $price === '') {
                continue;
            }

            $vehicleType->locationPrices()->updateOrCreate(
                ['location_id' => $locationId],
                ['price' => $price]
            );
        }
    }
}
