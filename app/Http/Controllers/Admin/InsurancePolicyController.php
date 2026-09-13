<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InsurancePolicy;
use App\Models\Insurer;
use App\Models\Location;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InsurancePolicyController extends Controller
{
    public function index(Request $request): View
    {
        $policies = InsurancePolicy::query()
            ->with(['vehicle', 'insurer'])
            ->when($request->get('q'), fn ($q, $search) => $q->whereHas('vehicle', fn ($v) => $v->where('plate_number', 'like', "%{$search}%")))
            ->orderByDesc('ends_on')
            ->paginate(20)
            ->withQueryString();

        return view('admin.insurance-policies.index', compact('policies'));
    }

    public function create(): View
    {
        return view('admin.insurance-policies.form', [
            'policy' => new InsurancePolicy,
        ] + $this->formOptions());
    }

    public function store(Request $request): RedirectResponse
    {
        InsurancePolicy::create($this->validated($request));

        return redirect()->route('admin.insurance-policies.index')->with('status', 'Poliță adăugată.');
    }

    public function edit(InsurancePolicy $insurancePolicy): View
    {
        return view('admin.insurance-policies.form', [
            'policy' => $insurancePolicy,
        ] + $this->formOptions());
    }

    public function update(Request $request, InsurancePolicy $insurancePolicy): RedirectResponse
    {
        $insurancePolicy->update($this->validated($request));

        return redirect()->route('admin.insurance-policies.index')->with('status', 'Poliță actualizată.');
    }

    public function destroy(InsurancePolicy $insurancePolicy): RedirectResponse
    {
        $insurancePolicy->delete();

        return redirect()->route('admin.insurance-policies.index')->with('status', 'Poliță ștearsă.');
    }

    private function formOptions(): array
    {
        return [
            'vehicles' => Vehicle::orderBy('plate_number')->get(),
            'insurers' => Insurer::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'insurer_id' => ['nullable', 'exists:insurers,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after:starts_on'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $vehicle = Vehicle::find($data['vehicle_id']);
        $data['customer_id'] = $vehicle?->customer_id;

        return $data;
    }
}
