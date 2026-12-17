<?php

namespace App\Http\Controllers;

use App\Models\Kapster;
use App\Models\Layanan;
use App\Models\LoyaltySetting;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $layanans = Layanan::where('is_active', true)->take(6)->get();
        $kapsters = Kapster::where('is_active', true)->take(4)->get();
        $loyaltySetting = LoyaltySetting::current();

        return view('landing.index', compact('layanans', 'kapsters', 'loyaltySetting'));
    }

    public function layanans(): View
    {
        $layanans = Layanan::where('is_active', true)->orderBy('price', 'asc')->get();

        return view('landing.layanans', compact('layanans'));
    }
}
