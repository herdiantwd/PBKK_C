<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class SiteController extends Controller
{
    public function haloJuga(): View
    {
        return view('halo-juga');
    }
}
