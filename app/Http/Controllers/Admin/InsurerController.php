<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Insurer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InsurerController extends Controller
{
    public function index(): View
    {
        $insurers = Insurer::withCount('insurancePolicies')->orderBy('name')->get();

        return view('admin.insurers.index', compact('insurers'));
    }

    public function create(): View
    {
        return view('admin.insurers.form', ['insurer' => new Insurer]);
    }

    public function store(Request $request): RedirectResponse
    {
        Insurer::create($request->validate(['name' => ['required', 'string', 'max:255']]));

        return redirect()->route('admin.insurers.index')->with('status', 'Asigurător adăugat.');
    }

    public function edit(Insurer $insurer): View
    {
        return view('admin.insurers.form', compact('insurer'));
    }

    public function update(Request $request, Insurer $insurer): RedirectResponse
    {
        $insurer->update($request->validate(['name' => ['required', 'string', 'max:255']]));

        return redirect()->route('admin.insurers.index')->with('status', 'Asigurător actualizat.');
    }

    public function destroy(Insurer $insurer): RedirectResponse
    {
        $insurer->delete();

        return redirect()->route('admin.insurers.index')->with('status', 'Asigurător șters.');
    }
}
