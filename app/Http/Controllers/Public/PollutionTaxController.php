<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PollutionTaxController extends Controller
{
    /**
     * Notă: site-ul original nu calcula el însuși taxa (formula se schimbă frecvent și diferă
     * după caz), ci direcționa utilizatorul spre calculatoarele oficiale ANAF. Păstrăm acest
     * comportament în varianta nouă, ca să nu afișăm cifre care pot deveni incorecte legal.
     */
    public function index(): View
    {
        return view('public.pollution-tax.index');
    }
}
