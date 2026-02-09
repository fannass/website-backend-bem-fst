<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    public function run()
    {
        // Sample News
        Post::create([
            'title' => 'Pelantikan Kabinet BEM FST UNISA 2025/2026',
            'content' => '<p>Pelantikan Kabinet Kolaborasi BEM FST UNISA periode 2025/2026 telah dilaksanakan dengan sukses pada tanggal 1 Januari 2026. Acara dihadiri oleh Dekan FST, Dosen, dan seluruh mahasiswa.</p>',
            'excerpt' => 'Pelantikan Kabinet Kolaborasi BEM FST UNISA periode 2025/2026 telah dilaksanakan dengan sukses.',
            'category' => 'news',
            'status' => 'published',
            'published_at' => now()->subDays(10),
            'meta_title' => 'Pelantikan Kabinet BEM FST UNISA 2025/2026',
            'meta_description' => 'Pelantikan Kabinet Kolaborasi BEM FST UNISA periode 2025/2026 telah dilaksanakan dengan sukses pada tanggal 1 Januari 2026.',
        ]);

        Post::create([
            'title' => 'BEM FST UNISA Gelar Seminar Kewirausahaan',
            'content' => '<p>BEM FST UNISA mengadakan seminar kewirausahaan dengan tema "Membangun Bisnis di Era Digital" pada 15 Januari 2026. Acara ini dihadiri oleh 200+ peserta dan menghadirkan pengusaha sukses sebagai pembicara.</p>',
            'excerpt' => 'Seminar kewirausahaan dengan tema Membangun Bisnis di Era Digital.',
            'category' => 'event',
            'status' => 'published',
            'published_at' => now()->subDays(5),
            'meta_title' => 'Seminar Kewirausahaan BEM FST UNISA',
            'meta_description' => 'BEM FST UNISA mengadakan seminar kewirausahaan dengan tema Membangun Bisnis di Era Digital.',
        ]);

        Post::create([
            'title' => 'Rekrutmen Volunteer BEM FST UNISA 2026',
            'content' => '<p>BEM FST UNISA membuka rekrutmen volunteer untuk berbagai program kerja tahun 2026. Pendaftaran dibuka hingga 30 Januari 2026.</p>',
            'excerpt' => 'Rekrutmen volunteer BEM FST UNISA dibuka hingga 30 Januari 2026.',
            'category' => 'news',
            'status' => 'published',
            'published_at' => now()->subDays(2),
            'meta_title' => 'Rekrutmen Volunteer BEM FST UNISA 2026',
            'meta_description' => 'BEM FST UNISA membuka rekrutmen volunteer untuk berbagai program kerja tahun 2026.',
        ]);
    }
}
