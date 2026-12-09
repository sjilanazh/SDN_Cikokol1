<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\ProfilSekolah;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::latest()->paginate(10);
        return view('admin.layanan.index', compact('layanans'));
    }

    public function create()
    {
        return view('admin.layanan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'teknologi' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:Aktif,Proses,Nonaktif'],
            'kategori' => ['required', 'string', 'max:100'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $file = $request->file('image');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/layanan'), $filename);
        $validated['image'] = 'uploads/layanan/' . $filename;

        Layanan::create($validated);

        return redirect()->route('admin.layanan.index')->with('success', 'Data layanan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $layanan = Layanan::findOrFail($id);
        return view('admin.layanan.edit', compact('layanan'));
    }

    public function update(Request $request, $id)
    {
        $layanan = Layanan::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'teknologi' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:Aktif,Proses,Nonaktif'],
            'kategori' => ['required', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($layanan->image && str_starts_with($layanan->image, 'uploads/') && file_exists(public_path($layanan->image))) {
                unlink(public_path($layanan->image));
            }
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/layanan'), $filename);
            $validated['image'] = 'uploads/layanan/' . $filename;
        }

        $layanan->update($validated);

        return redirect()->route('admin.layanan.index')->with('success', 'Data layanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);

        if ($layanan->image && str_starts_with($layanan->image, 'uploads/') && file_exists(public_path($layanan->image))) {
            unlink(public_path($layanan->image));
        }

        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('success', 'Data layanan berhasil dihapus.');
    }

    public function cetakPdf()
    {
        $layanans = Layanan::orderBy('id', 'asc')->get();
        $profil = ProfilSekolah::first();

        $pdf = Pdf::loadView('admin.layanan.pdf', compact('layanans', 'profil'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-data-layanan-sdn-cikokol-1.pdf');
    }
}