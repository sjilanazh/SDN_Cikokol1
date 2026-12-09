<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\ProfilSekolah;

class LayananController extends Controller
{
    public function home()
    {
        $profil = ProfilSekolah::first();
        return view('home', compact('profil'));
    }

    public function about()
    {
        $profil = ProfilSekolah::first();
        return view('about', compact('profil'));
    }

    public function index()
    {
        $layanans = Layanan::latest()->paginate(10);
        return view('layanan', compact('layanans'));
    }

    public function show($id)
    {
        $layanan = Layanan::findOrFail($id);
        return view('layanan-detail', compact('layanan'));
    }

    public function contact()
    {
        $profil = ProfilSekolah::first();
        return view('contact', compact('profil'));
    }
}