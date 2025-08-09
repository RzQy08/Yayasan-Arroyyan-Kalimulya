<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Announcement;
use App\Models\Feature;
use App\Models\Statistic;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        // Statistik
        Statistic::create([
            'title' => 'Siswa Aktif',
            'value' => 2450,
            'icon' => 'fas fa-user-graduate'
        ]);
        
        Statistic::create([
            'title' => 'Tenaga Pendidik',
            'value' => 185,
            'icon' => 'fas fa-chalkboard-teacher'
        ]);
        
        Statistic::create([
            'title' => 'Kelas & Laboratorium',
            'value' => 32,
            'icon' => 'fas fa-building'
        ]);
        
        Statistic::create([
            'title' => 'Alumni',
            'value' => 12500,
            'icon' => 'fas fa-user-friends'
        ]);

        // Keunggulan
        Feature::create([
            'title' => 'Kurikulum Inovatif',
            'description' => 'Kurikulum berbasis kompetensi dengan pendekatan STEAM (Science, Technology, Engineering, Arts, Mathematics) yang disesuaikan dengan kebutuhan era digital.',
            'image' => 'features/1.jpg',
            'icon' => 'fas fa-book-open'
        ]);
        
        Feature::create([
            'title' => 'Fasilitas Modern',
            'description' => 'Ruang kelas ber-AC, laboratorium sains dan komputer terkini, perpustakaan digital, studio seni, serta fasilitas olahraga lengkap untuk pengembangan minat dan bakat.',
            'image' => 'features/2.jpg',
            'icon' => 'fas fa-laptop-house'
        ]);
        
        Feature::create([
            'title' => 'Pengajar Berkompeten',
            'description' => 'Didukung oleh tenaga pendidik profesional yang berdedikasi tinggi, berpengalaman, dan terus mengembangkan kompetensi melalui program pengembangan berkelanjutan.',
            'image' => 'features/3.jpg',
            'icon' => 'fas fa-users'
        ]);

        // Pengumuman
        Announcement::create([
            'title' => 'Pendaftaran Siswa Baru TA 2025/2026',
            'content' => 'Pendaftaran siswa baru tahun ajaran 2025/2026 telah dibuka. Persyaratan dan jadwal dapat diakses melalui portal PPDB online.',
            'image' => 'announcements/1.jpg',
            'date' => '2025-06-15',
            'category' => 'Penerimaan Siswa'
        ]);
        
        // Tambahkan data lainnya sesuai kebutuhan
    }
}
