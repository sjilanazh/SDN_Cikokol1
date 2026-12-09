<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Layanan;
use App\Models\ProfilSekolah;

class DashboardController extends Controller
{
    public function index()
    {
        $totalLayanan = Layanan::count();
        $totalArtikel = Artikel::count();
        $totalGaleri = Galeri::count();
        $profil = ProfilSekolah::first();

        $layananTerbaru = Layanan::latest()->take(5)->get();
        $artikelTerbaru = Artikel::latest('tanggal_publikasi')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalLayanan',
            'totalArtikel',
            'totalGaleri',
            'profil',
            'layananTerbaru',
            'artikelTerbaru'
        ));
    }
}