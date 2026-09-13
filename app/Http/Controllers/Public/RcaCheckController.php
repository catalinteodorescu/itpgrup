<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\InsurancePolicy;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RcaCheckController extends Controller
{
    public function index(): View
    {
        return view('public.rca.index', ['policy' => null, 'searched' => false]);
    }

    /**
     * Caută cea mai recentă poliță RCA emisă prin ITPgrup pentru numărul de înmatriculare dat.
     * Nu interoghează registrul național (CEDAM/UNSAR) - pentru asta recomandăm sursa oficială.
     */
    public function check(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'plate_number' => ['required', 'string', 'max:20'],
        ], [], ['plate_number' => 'număr de înmatriculare']);

        $plate = strtoupper(str_replace(' ', '', $data['plate_number']));

        $vehicle = Vehicle::where('plate_number', $plate)->first();

        $policy = $vehicle
            ? InsurancePolicy::where('vehicle_id', $vehicle->id)->latest('ends_on')->first()
            : null;

        return view('public.rca.index', [
            'policy' => $policy,
            'searched' => true,
            'plate' => $plate,
        ]);
    }
}
