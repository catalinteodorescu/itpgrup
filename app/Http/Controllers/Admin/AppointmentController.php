<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $appointments = Appointment::query()
            ->with(['customer', 'vehicle', 'location'])
            ->when($request->get('location_id'), fn ($q, $id) => $q->where('location_id', $id))
            ->when($request->get('status'), fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('scheduled_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.appointments.index', [
            'appointments' => $appointments,
            'locations' => Location::orderBy('name')->get(),
        ]);
    }

    public function edit(Appointment $appointment): View
    {
        $appointment->load(['customer', 'vehicle', 'location', 'vehicleType']);

        return view('admin.appointments.edit', compact('appointment'));
    }

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,completed,cancelled'],
            'scheduled_at' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $appointment->update($data);

        return redirect()->route('admin.appointments.index')->with('status', 'Programare actualizată.');
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $appointment->delete();

        return redirect()->route('admin.appointments.index')->with('status', 'Programare ștearsă.');
    }
}
