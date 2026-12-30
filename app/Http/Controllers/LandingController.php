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
        $layanans = Layanan::where('aktif', true)->take(6)->get();
        $kapsters = Kapster::where('aktif', true)->take(4)->get();
        $loyaltiSetting = LoyaltySetting::getSetting();

        // Ambil foto galeri dari public/images/galeri
        $galeri = $this->ambilFotoGaleri();

        return view('landing.index', compact('layanans', 'kapsters', 'loyaltiSetting', 'galeri'));
    }

    public function layanans(): View
    {
        $layanans = Layanan::where('aktif', true)->orderBy('harga')->get();

        return view('landing.layanans', compact('layanans'));
    }

    private function ambilFotoGaleri(): array
    {
        $dir = public_path('images/galeri');
        $foto = [];

        if (is_dir($dir)) {
            $files = glob($dir.'/*.{jpg,jpeg,png,webp}', GLOB_BRACE);
            foreach (array_slice($files, 0, 12) as $f) {
                $foto[] = 'images/galeri/'.basename($f);
            }
        }

        // Jika belum ada foto, kembalikan placeholder
        if (empty($foto)) {
            for ($i = 1; $i <= 6; $i++) {
                $foto[] = 'images/galeri/placeholder-'.$i.'.png';
            }
        }

        return $foto;
    }
}
