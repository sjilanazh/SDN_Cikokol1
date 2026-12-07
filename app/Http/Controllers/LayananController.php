<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function index()
    {
        $layanans = Layanan::paginate(10);
        return view('layanan', compact('layanans'));
    }

    public function show($id)
    {
        $layanan = Layanan::findOrFail($id);
        return view('layanan-detail', compact('layanan'));
    }

    public function contact()
    {
        return view('contact');
    }
}
