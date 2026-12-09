<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        $artikels = [
            [
                'judul' => 'Pelaksanaan Asesmen Nasional Berbasis Komputer (ANBK) SDN Cikokol 1',
                'penulis' => 'Admin Sekolah',
                'kategori' => 'Akademik',
                'isi' => 'SDN Cikokol 1 Tangerang sukses melaksanakan simulasi dan pelaksanaan Asesmen Nasional Berbasis Komputer (ANBK) tahun ajaran berjalan dengan lancar.',
                'gambar' => 'images/project1.jpg',
                'tanggal_publikasi' => '2026-10-15',
                'status' => 'Terbit',
            ],
            [
                'judul' => 'Penerapan Rapor Digital Kurikulum Merdeka Semester Ganjil',
                'penulis' => 'Tim Kurikulum',
                'kategori' => 'Pengumuman',
                'isi' => 'SDN Cikokol 1 resmi menggunakan sistem input Rapor Digital Kurikulum Merdeka untuk memudahkan wali kelas dalam pelaporan hasil belajar siswa.',
                'gambar' => 'images/project2.jpg',
                'tanggal_publikasi' => '2026-11-02',
                'status' => 'Terbit',
            ],
            [
                'judul' => 'Kegiatan Jumat Bersih dan Penghijauan Lingkungan Sekolah',
                'penulis' => 'Humas SDN Cikokol 1',
                'kategori' => 'Kegiatan',
                'isi' => 'Seluruh guru dan peserta didik SDN Cikokol 1 berpartisipasi aktif dalam kegiatan Jumat Bersih untuk menjaga kebersihan dan kenyamanan kelas.',
                'gambar' => 'images/project5.jpg',
                'tanggal_publikasi' => '2026-11-14',
                'status' => 'Terbit',
            ],
            [
                'judul' => 'Informasi Pemutakhiran Data Dapodik dan Verifikasi NISN Siswa',
                'penulis' => 'Operator Sekolah',
                'kategori' => 'Administrasi',
                'isi' => 'Diberitahukan kepada seluruh orang tua/wali murid SDN Cikokol 1 untuk memastikan kesesuaian data siswa guna sinkronisasi Dapodik.',
                'gambar' => 'images/project6.jpg',
                'tanggal_publikasi' => '2026-11-28',
                'status' => 'Terbit',
            ],
        ];

        foreach ($artikels as $artikel) {
            Artikel::create($artikel);
        }
    }
}