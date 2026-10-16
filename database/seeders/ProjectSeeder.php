<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Sistem Pengolahan Nilai UTS',
                'description' => 'Aplikasi pengelolaan dan rekapitulasi nilai Ujian Tengah Semester siswa SDN Cikokol 1.',
                'teknologi' => 'Laravel & Bootstrap',
                'image' => 'project1.jpg',
                'status' => 'Selesai',
                'kategori' => 'Evaluasi',
            ],
            [
                'title' => 'Modul Input Rapor Digital',
                'description' => 'Sistem penginputan capaian pembelajaran dan pencetakan rapor Kurikulum Merdeka.',
                'teknologi' => 'Laravel & Blade',
                'image' => 'project2.jpg',
                'status' => 'Selesai',
                'kategori' => 'Pelaporan',
            ],
            [
                'title' => 'Aplikasi Administrasi Kinerja Guru',
                'description' => 'Sistem pencatatan dan evaluasi beban kerja serta sasaran kinerja guru SDN Cikokol 1.',
                'teknologi' => 'Laravel & Bootstrap',
                'image' => 'project3.jpg',
                'status' => 'In Progress',
                'kategori' => 'Administrasi',
            ],
            [
                'title' => 'Rekapitulasi Nilai UAS',
                'description' => 'Modul rekapitulasi nilai Ujian Akhir Semester untuk seluruh tingkat kelas.',
                'teknologi' => 'Laravel & Vue.js',
                'image' => 'project4.jpg',
                'status' => 'Selesai',
                'kategori' => 'Evaluasi',
            ],
            [
                'title' => 'Sistem Presensi & Kehadiran',
                'description' => 'Pencatatan absensi harian siswa dan guru berbasis digital.',
                'teknologi' => 'Laravel & Bootstrap',
                'image' => 'project5.jpg',
                'status' => 'In Progress',
                'kategori' => 'Administrasi',
            ],
            [
                'title' => 'Portal Informasi Dapodik',
                'description' => 'Sinkronisasi dan validasi data NISN serta data pokok pendidikan sekolah.',
                'teknologi' => 'PHP & MySQL',
                'image' => 'project6.jpg',
                'status' => 'Selesai',
                'kategori' => 'Integrasi Data',
            ],
            [
                'title' => 'Modul Kalender Akademik',
                'description' => 'Pengaturan jadwal pelajaran, kegiatan sekolah, dan kalender pendidikan.',
                'teknologi' => 'Laravel & Bootstrap',
                'image' => 'project7.jpg',
                'status' => 'Selesai',
                'kategori' => 'Kurikulum',
            ],
            [
                'title' => 'Sistem Pendataan Ekstrakurikuler',
                'description' => 'Pengelolaan data keikutsertaan siswa dan nilai kegiatan ekstrakurikuler.',
                'teknologi' => 'Laravel & Alpine.js',
                'image' => 'project8.jpg',
                'status' => 'In Progress',
                'kategori' => 'Kesiswaan',
            ],
            [
                'title' => 'Sistem Digitalisasi Bank Soal & Modul Ajar',
                'description' => 'Aplikasi pengarsipan dan pengolahan dokumen bank soal serta modul ajar Kurikulum Merdeka.',
                'teknologi' => 'Laravel & Bootstrap',
                'image' => 'project9.jpg',
                'status' => 'Selesai',
                'kategori' => 'Kurikulum',
            ],
            [
                'title' => 'Portal Asesmen Nasional (ANBK)',
                'description' => 'Sistem informasi persiapan dan simulasi teknis pelaksanaan ANBK sekolah.',
                'teknologi' => 'Laravel & Bootstrap',
                'image' => 'project10.jpg',
                'status' => 'Selesai',
                'kategori' => 'Evaluasi',
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
