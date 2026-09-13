<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Inspection;
use App\Models\Vehicle;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'today' => Appointment::whereDate('scheduled_at', today())->count(),
            'this_week' => Appointment::whereBetween('scheduled_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'pending' => Appointment::where('status', Appointment::STATUS_PENDING)->count(),
            'customers' => Customer::count(),
            'vehicles' => Vehicle::count(),
        ];

        $upcoming = Appointment::with(['customer', 'vehicle', 'location'])
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->limit(8)
            ->get();

        $expiringInspections = Inspection::with(['vehicle', 'customer'])
            ->whereBetween('valid_until', [now(), now()->addDays(14)])
            ->orderBy('valid_until')
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'upcoming', 'expiringInspections'));
    }
}
