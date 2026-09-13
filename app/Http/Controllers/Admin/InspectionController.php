<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inspection;
use App\Models\Inspector;
use App\Models\Insurer;
use App\Models\Location;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InspectionController extends Controller
{
    public function index(Request $request): View
    {
        $inspections = Inspection::query()
            ->with(['vehicle', 'location', 'inspector'])
            ->when($request->get('q'), fn ($q, $search) => $q->whereHas('vehicle', fn ($v) => $v->where('plate_number', 'like', "%{$search}%")))
            ->orderByDesc('inspected_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.inspections.index', compact('inspections'));
    }

    public function create(): View
    {
        return view('admin.inspections.form', [
            'inspection' => new Inspection,
        ] + $this->formOptions());
    }

    public function store(Request $request): RedirectResponse
    {
        Inspection::create($this->validated($request));

        return redirect()->route('admin.inspections.index')->with('status', 'Inspecție adăugată.');
    }

    public function edit(Inspection $inspection): View
    {
        return view('admin.inspections.form', [
            'inspection' => $inspection,
        ] + $this->formOptions());
    }

    public function update(Request $request, Inspection $inspection): RedirectResponse
    {
        $inspection->update($this->validated($request));

        return redirect()->route('admin.inspections.index')->with('status', 'Inspecție actualizată.');
    }

    public function destroy(Inspection $inspection): RedirectResponse
    {
        $inspection->delete();

        return redirect()->route('admin.inspections.index')->with('status', 'Inspecție ștearsă.');
    }

    private function formOptions(): array
    {
        return [
            'vehicles' => Vehicle::orderBy('plate_number')->get(),
            'locations' => Location::orderBy('name')->get(),
            'inspectors' => Inspector::orderBy('name')->get(),
            'insurers' => Insurer::orderBy('name')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'inspector_id' => ['nullable', 'exists:inspectors,id'],
            'insurer_id' => ['nullable', 'exists:insurers,id'],
            'inspected_at' => ['required', 'date'],
            'valid_until' => ['required', 'date', 'after:inspected_at'],
            'odometer_km' => ['nullable', 'integer', 'min:0'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'is_paid' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $data['is_paid'] = $request->boolean('is_paid');

        // customer_id se deduce automat din vehicul, pentru consistență
        $vehicle = Vehicle::find($data['vehicle_id']);
        $data['customer_id'] = $vehicle?->customer_id;

        return $data;
    }
}
