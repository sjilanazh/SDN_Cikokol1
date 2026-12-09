<?php

namespace Database\Seeders;

use App\Models\ProfilSekolah;
use Illuminate\Database\Seeder;

class ProfilSekolahSeeder extends Seeder
{
    public function run(): void
    {
        ProfilSekolah::firstOrCreate(
            ['id' => 1],
            [
                'nama_sekolah' => 'SDN Cikokol 1 Tangerang',
                'npsn' => '20606811',
                'akreditasi' => 'A',
                'kepala_sekolah' => 'Hj. Siti Aminah, S.Pd., M.Pd.',
                'deskripsi' => 'SDN Cikokol 1 Tangerang adalah sekolah dasar negeri di Kota Tangerang yang berkomitmen memberikan pendidikan dasar berkualitas, memadukan Kurikulum Merdeka dengan penguatan karakter peserta didik serta layanan administrasi sekolah yang tertata rapi.',
                'visi' => 'Terwujudnya Peserta Didik yang Berakhlak Mulia, Mandiri, Berwawasan IPTEK dan Berprestasi serta Peduli Lingkungan.',
                'misi' => "1. Membangun lingkungan sekolah yang membentuk peserta didik memiliki akhlak mulia.\n2. Mengembangkan kemandirian, nalar kritis, dan kreativitas peserta didik.\n3. Memfasilitasi kegiatan berbasis teknologi dan informasi.\n4. Mengembangkan prestasi peserta didik di bidang akademik dan non-akademik.\n5. Menciptakan lingkungan sekolah yang aman, nyaman, dan ramah lingkungan.",
                'alamat' => 'Jl. MH. Thamrin KM 2, Kel. Cikokol, Kec. Tangerang, Kota Tangerang, Banten',
                'telepon' => '(021) 55529709',
                'email' => 'sdncikokol1@yahoo.com',
                'logo' => null,
            ]
        );
    }
}