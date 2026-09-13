<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inspector;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InspectorController extends Controller
{
    public function index(): View
    {
        $inspectors = Inspector::with('location')->orderBy('name')->get();

        return view('admin.inspectors.index', compact('inspectors'));
    }

    public function create(): View
    {
        return view('admin.inspectors.form', [
            'inspector' => new Inspector,
            'locations' => Location::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Inspector::create($this->validated($request));

        return redirect()->route('admin.inspectors.index')->with('status', 'Inspector adăugat.');
    }

    public function edit(Inspector $inspector): View
    {
        return view('admin.inspectors.form', [
            'inspector' => $inspector,
            'locations' => Location::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Inspector $inspector): RedirectResponse
    {
        $inspector->update($this->validated($request));

        return redirect()->route('admin.inspectors.index')->with('status', 'Inspector actualizat.');
    }

    public function destroy(Inspector $inspector): RedirectResponse
    {
        $inspector->delete();

        return redirect()->route('admin.inspectors.index')->with('status', 'Inspector șters.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
