<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PageController extends Controller
{
    public function legislation(): View
    {
        return view('public.pages.legislation');
    }

    public function partners(): View
    {
        return view('public.pages.partners');
    }

    public function privacy(): View
    {
        return view('public.pages.legal', [
            'title' => 'Politica de confidențialitate',
            'section' => 'privacy',
        ]);
    }

    public function cookies(): View
    {
        return view('public.pages.legal', [
            'title' => 'Politica de cookies',
            'section' => 'cookies',
        ]);
    }

    public function terms(): View
    {
        return view('public.pages.legal', [
            'title' => 'Termeni și condiții',
            'section' => 'terms',
        ]);
    }

    public function requiredDocuments(): View
    {
        return view('public.pages.required-documents');
    }

    public function itpVerification(): View
    {
        return view('public.pages.itp-verification');
    }

    public function carSales(): View
    {
        return view('public.pages.car-sales');
    }
}
