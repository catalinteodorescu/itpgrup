<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(): View
    {
        return view('public.booking.create');
    }

    public function confirmation(Appointment $appointment): View
    {
        $appointment->load(['customer', 'vehicle', 'location', 'vehicleType']);

        return view('public.booking.confirmation', compact('appointment'));
    }
}
