<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $layanans = [
            [
                'title' => 'Pengolahan Nilai UTS',
                'description' => 'Layanan administrasi pengelolaan dan rekapitulasi nilai Ujian Tengah Semester siswa SDN Cikokol 2.',
                'teknologi' => 'Laravel & Bootstrap',
                'image' => 'project1.jpg',
                'status' => 'Aktif',
                'kategori' => 'Evaluasi',
            ],
            [
                'title' => 'Layanan Input Rapor Digital',
                'description' => 'Penginputan capaian pembelajaran dan pencetakan rapor Kurikulum Merdeka untuk wali kelas.',
                'teknologi' => 'Laravel & Blade',
                'image' => 'project2.jpg',
                'status' => 'Aktif',
                'kategori' => 'Pelaporan',
            ],
            [
                'title' => 'Administrasi Kinerja Guru',
                'description' => 'Pencatatan dan evaluasi beban kerja serta sasaran kinerja guru SDN Cikokol 2.',
                'teknologi' => 'Laravel & Bootstrap',
                'image' => 'project3.jpg',
                'status' => 'Proses',
                'kategori' => 'Kepegawaian',
            ],
            [
                'title' => 'Rekapitulasi Nilai UAS',
                'description' => 'Layanan rekapitulasi nilai Ujian Akhir Semester untuk seluruh tingkat kelas 1 sampai 6.',
                'teknologi' => 'Laravel & MySQL',
                'image' => 'project4.jpg',
                'status' => 'Aktif',
                'kategori' => 'Evaluasi',
            ],
            [
                'title' => 'Presensi & Kehadiran Harian',
                'description' => 'Pencatatan absensi harian siswa, guru, dan tenaga kependidikan berbasis digital.',
                'teknologi' => 'Laravel & Bootstrap',
                'image' => 'project5.jpg',
                'status' => 'Proses',
                'kategori' => 'Administrasi',
            ],
            [
                'title' => 'Sinkronisasi Data Dapodik',
                'description' => 'Validasi data NISN, rombongan belajar, dan data pokok pendidikan sekolah.',
                'teknologi' => 'PHP & MySQL',
                'image' => 'project6.jpg',
                'status' => 'Aktif',
                'kategori' => 'Integrasi Data',
            ],
            [
                'title' => 'Penyusunan Kalender Akademik',
                'description' => 'Pengaturan jadwal pelajaran, kegiatan sekolah, dan kalender pendidikan tahunan.',
                'teknologi' => 'Laravel & Bootstrap',
                'image' => 'project7.jpg',
                'status' => 'Aktif',
                'kategori' => 'Kurikulum',
            ],
            [
                'title' => 'Penerimaan Peserta Didik Baru (PPDB)',
                'description' => 'Layanan pendaftaran, verifikasi berkas, dan pengumuman hasil seleksi siswa baru SDN Cikokol 2.',
                'teknologi' => 'Laravel & Bootstrap',
                'image' => 'project8.jpg',
                'status' => 'Aktif',
                'kategori' => 'Kesiswaan',
            ],
            [
                'title' => 'Inventaris & Perpustakaan Sekolah',
                'description' => 'Pendataan buku perpustakaan, peminjaman siswa, serta inventaris sarana prasarana sekolah.',
                'teknologi' => 'Laravel & MySQL',
                'image' => 'project9.jpg',
                'status' => 'Proses',
                'kategori' => 'Sarana Prasarana',
            ],
            [
                'title' => 'Persiapan Asesmen Nasional (ANBK)',
                'description' => 'Layanan administrasi peserta, jadwal sesi, dan simulasi teknis pelaksanaan ANBK.',
                'teknologi' => 'Laravel & Bootstrap',
                'image' => 'project10.jpg',
                'status' => 'Aktif',
                'kategori' => 'Evaluasi',
            ],
        ];

        foreach ($layanans as $layanan) {
            Layanan::create($layanan);
        }
    }
}
