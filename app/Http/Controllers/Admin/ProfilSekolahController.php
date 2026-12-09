<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilSekolah;
use Illuminate\Http\Request;

class ProfilSekolahController extends Controller
{
    public function edit()
    {
        $profil = ProfilSekolah::firstOrCreate(
            ['id' => 1],
            [
                'nama_sekolah' => 'SDN Cikokol 1 Tangerang',
                'npsn' => '20606811',
                'akreditasi' => 'A',
                'kepala_sekolah' => 'Hj. Siti Aminah, S.Pd., M.Pd.',
                'deskripsi' => 'Profil SDN Cikokol 1 Tangerang.',
                'visi' => 'Terwujudnya Peserta Didik yang Berakhlak Mulia dan Berprestasi.',
                'misi' => 'Menyelenggarakan pendidikan berkualitas.',
                'alamat' => 'Jl. MH. Thamrin KM 2, Kel. Cikokol, Kec. Tangerang, Kota Tangerang, Banten',
                'telepon' => '(021) 55529709',
                'email' => 'sdncikokol1@yahoo.com',
            ]
        );

        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request)
    {
        $profil = ProfilSekolah::firstOrFail();

        $validated = $request->validate([
            'nama_sekolah' => ['required', 'string', 'max:255'],
            'npsn' => ['nullable', 'string', 'max:50'],
            'akreditasi' => ['required', 'string', 'max:10'],
            'kepala_sekolah' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'visi' => ['required', 'string'],
            'misi' => ['required', 'string'],
            'alamat' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            if ($profil->logo && str_starts_with($profil->logo, 'uploads/') && file_exists(public_path($profil->logo))) {
                unlink(public_path($profil->logo));
            }
            $file = $request->file('logo');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/profil'), $filename);
            $validated['logo'] = 'uploads/profil/' . $filename;
        }

        $profil->update($validated);

        return redirect()->route('admin.profil.edit')->with('success', 'Profil sekolah berhasil diperbarui.');
    }
}