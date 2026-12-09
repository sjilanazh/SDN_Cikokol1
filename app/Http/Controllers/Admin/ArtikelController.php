<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\ProfilSekolah;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    public function index()
    {
        $artikels = Artikel::latest('tanggal_publikasi')->paginate(10);
        return view('admin.artikel.index', compact('artikels'));
    }

    public function create()
    {
        return view('admin.artikel.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:100'],
            'isi' => ['required', 'string'],
            'tanggal_publikasi' => ['required', 'date'],
            'status' => ['required', 'in:Terbit,Draft'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $file = $request->file('gambar');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/artikel'), $filename);
        $validated['gambar'] = 'uploads/artikel/' . $filename;

        Artikel::create($validated);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel/Berita berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $artikel = Artikel::findOrFail($id);
        return view('admin.artikel.edit', compact('artikel'));
    }

    public function update(Request $request, $id)
    {
        $artikel = Artikel::findOrFail($id);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:100'],
            'isi' => ['required', 'string'],
            'tanggal_publikasi' => ['required', 'date'],
            'status' => ['required', 'in:Terbit,Draft'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            if ($artikel->gambar && str_starts_with($artikel->gambar, 'uploads/') && file_exists(public_path($artikel->gambar))) {
                unlink(public_path($artikel->gambar));
            }
            $file = $request->file('gambar');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/artikel'), $filename);
            $validated['gambar'] = 'uploads/artikel/' . $filename;
        }

        $artikel->update($validated);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel/Berita berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $artikel = Artikel::findOrFail($id);

        if ($artikel->gambar && str_starts_with($artikel->gambar, 'uploads/') && file_exists(public_path($artikel->gambar))) {
            unlink(public_path($artikel->gambar));
        }

        $artikel->delete();

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel/Berita berhasil dihapus.');
    }

    public function cetakPdf()
    {
        $artikels = Artikel::orderBy('tanggal_publikasi', 'desc')->get();
        $profil = ProfilSekolah::first();

        $pdf = Pdf::loadView('admin.artikel.pdf', compact('artikels', 'profil'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-artikel-sdn-cikokol-1.pdf');
    }
}