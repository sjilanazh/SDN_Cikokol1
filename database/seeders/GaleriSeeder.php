<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $galeris = [
            [
                'judul' => 'Upacara Bendera Hari Senin',
                'kategori' => 'Kegiatan Rutin',
                'deskripsi' => 'Pelaksanaan upacara bendera rutin setiap hari Senin di lapangan SDN Cikokol 1.',
                'gambar' => 'images/project3.jpg',
                'tanggal' => '2026-10-12',
            ],
            [
                'judul' => 'Simulasi ANBK Ruang Komputer',
                'kategori' => 'Akademik',
                'deskripsi' => 'Siswa kelas 5 mengikuti simulasi asesmen berbasis komputer didampingi proktor.',
                'gambar' => 'images/project10.jpg',
                'tanggal' => '2026-10-20',
            ],
            [
                'judul' => 'Kegiatan Literasi Perpustakaan',
                'kategori' => 'Literasi',
                'deskripsi' => 'Program membaca 15 menit sebelum jam pelajaran di perpustakaan SDN Cikokol 1.',
                'gambar' => 'images/project9.jpg',
                'tanggal' => '2026-11-05',
            ],
            [
                'judul' => 'Rapat Koordinasi Dewan Guru',
                'kategori' => 'Kepegawaian',
                'deskripsi' => 'Rapat evaluasi pembelajaran Kurikulum Merdeka bersama Kepala Sekolah dan dewan guru.',
                'gambar' => 'images/project7.jpg',
                'tanggal' => '2026-11-19',
            ],
        ];

        foreach ($galeris as $galeri) {
            Galeri::create($galeri);
        }
    }
}