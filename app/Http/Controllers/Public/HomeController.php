<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $locations = Location::where('is_active', true)->orderBy('name')->get();

        return view('public.home', [
            'locations' => $locations,
        ]);
    }
}
