<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Insurer;
use Illuminate\View\View;

class InsuranceController extends Controller
{
    public function index(): View
    {
        $insurers = Insurer::orderBy('name')->get();

        return view('public.insurance.index', compact('insurers'));
    }
}
