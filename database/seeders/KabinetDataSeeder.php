<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cabinet;
use App\Models\Division;
use App\Models\Member;
use App\Models\Period;

class KabinetDataSeeder extends Seeder
{
    public function run(): void
    {
        // Get active period (2025-2026)
        $period = Period::where('year_start', 2025)->first();
        
        if (!$period) {
            $this->command->error('Periode 2025-2026 tidak ditemukan!');
            return;
        }

        // Create Cabinet
        $cabinet = Cabinet::create([
            'period_id' => $period->id,
            'name' => 'Kabinet Loyalist Spectra',
            'tagline' => 'Inklusif, pengembangan SDM, kaderisasi',
            'vision' => 'Menjadikan BEM FST UNISA sebagai organisasi yang terbuka, maju, dan bekerja sama untuk mendukung pengembangan potensi mahasiswa serta membangun kaderisasi berkelanjutan guna menciptakan generasi yang kreatif, inovatif.',
            'mission' => "1. Menciptakan lingkungan yang inklusif dan ramah bagi semua mahasiswa tanpa terkecuali, sehingga terwujud suasana kolaborasi yang harmonis dan saling mendukung.\n2. Mengembangkan sumber daya manusia (SDM) mahasiswa melalui program-program yang meningkatkan keterampilan akademik, profesional, dan kepemimpinan.\n3. Memperkuat sistem kaderisasi yang relevan dengan perkembangan zaman, agar tercipta regenerasi kepemimpinan yang berkualitas, berintegritas, dan siap menghadapi tantangan masa depan.\n4. Mendorong kerja sama dan sinergi dengan Himpunan Program Studi (Himpunan Prodi) dalam merancang program kerja yang sesuai dengan kebutuhan mahasiswa serta perkembangan ilmu pengetahuan dan teknologi.\n5. Memberikan wadah bagi mahasiswa untuk mengeksplorasi minat, bakat, dan kreativitas, serta mendukung kegiatan riset dan pengabdian masyarakat.\n6. Meningkatkan peran BEM FST UNISA dalam menyuarakan aspirasi dan kebutuhan mahasiswa, serta memastikan kebijakan yang berpihak pada kesejahteraan mahasiswa dapat diwujudkan.",
        ]);

        // Create Divisions and Members
        $divisionsData = [
            'Inti' => [
                ['nama' => 'Dimas Riski Setyaji', 'prodi' => 'Teknologi Informasi', 'jabatan' => 'Gubernur'],
                ['nama' => 'Raihan Nasrullah', 'prodi' => 'Arsitektur', 'jabatan' => 'Wakil Gubernur'],
                ['nama' => 'Indah Cahya Ningrum', 'prodi' => 'Bioteknologi', 'jabatan' => 'Sekretaris Umum'],
                ['nama' => 'Meira Dwi Amanda K', 'prodi' => 'Bioteknologi', 'jabatan' => 'Sekretaris 1'],
                ['nama' => 'Rini Sintia Rahmawati', 'prodi' => 'Bioteknologi', 'jabatan' => 'Bendahara Umum'],
                ['nama' => 'Fitri Dalima Shaleh', 'prodi' => 'Arsitektur', 'jabatan' => 'Bendahara 1'],
            ],
            'Dagri' => [
                ['nama' => 'Hasta Firmansyah', 'prodi' => 'Bioteknologi', 'jabatan' => 'Kepala Departemen'],
                ['nama' => 'Bella Aurelia Dewi', 'prodi' => 'Bioteknologi', 'jabatan' => 'Sekretaris Departemen'],
                ['nama' => 'Rahma Aulia Wailissa', 'prodi' => 'Arsitektur', 'jabatan' => 'Staff'],
                ['nama' => 'Nabila Aulia Ramadhani', 'prodi' => 'Bioteknologi', 'jabatan' => 'Staff'],
            ],
            'Deplu' => [
                ['nama' => 'Yudha Tirtadani', 'prodi' => 'Bioteknologi', 'jabatan' => 'Kepala Departemen'],
                ['nama' => 'Hilman Satia Pebria', 'prodi' => 'Teknologi Informasi', 'jabatan' => 'Sekretaris Departemen'],
                ['nama' => 'Naila Bintang Berlian', 'prodi' => 'Arsitektur', 'jabatan' => 'Staff'],
                ['nama' => 'Maulana Rivaldo P', 'prodi' => 'Teknologi Informasi', 'jabatan' => 'Staff'],
            ],
            'Kastrad' => [
                ['nama' => 'Yunan singgih', 'prodi' => 'Teknologi Informasi', 'jabatan' => 'Kepala Departemen'],
                ['nama' => 'Sindy Wulandari', 'prodi' => 'Bioteknologi', 'jabatan' => 'Sekretaris Departemen'],
                ['nama' => 'Nailah', 'prodi' => 'Arsitektur', 'jabatan' => 'Staff'],
                ['nama' => 'Anjar Awang M', 'prodi' => 'Arsitektur', 'jabatan' => 'Staff'],
            ],
            'Porsa' => [
                ['nama' => 'Aditya Cahyadi', 'prodi' => 'Teknologi Informasi', 'jabatan' => 'Kepala Departemen'],
                ['nama' => 'Rifkia Aska Maulani', 'prodi' => 'Bioteknologi', 'jabatan' => 'Sekretaris Departemen'],
                ['nama' => 'Faiz Naufal Putra Guntur', 'prodi' => 'Teknologi Informasi', 'jabatan' => 'Staff'],
                ['nama' => 'Muhammad Nafis Firdaus', 'prodi' => 'Teknologi Informasi', 'jabatan' => 'Staff'],
                ['nama' => 'Aisyah Dwi Astuti', 'prodi' => 'Bioteknologi', 'jabatan' => 'Staff'],
            ],
            'Kominfo' => [
                ['nama' => 'Muhammad Satrioadi', 'prodi' => 'Teknologi Informasi', 'jabatan' => 'Kepala Departemen'],
                ['nama' => 'Nuzulul Abdillah Amar', 'prodi' => 'Teknologi Informasi', 'jabatan' => 'Staff'],
                ['nama' => 'Muh Hidayat', 'prodi' => 'Teknologi Informasi', 'jabatan' => 'Staff'],
                ['nama' => 'Fauzan Annas H', 'prodi' => 'Teknologi Informasi', 'jabatan' => 'Staff'],
                ['nama' => 'Raini Girigayatri', 'prodi' => 'Arsitektur', 'jabatan' => 'Staff'],
                ['nama' => 'Adzkya Alfara Kaida', 'prodi' => 'Arsitektur', 'jabatan' => 'Staff'],
            ],
            'Kasosma' => [
                ['nama' => 'Yunan Al husaini Djaibakal', 'prodi' => 'Teknologi Informasi', 'jabatan' => 'Kepala Departemen'],
                ['nama' => 'Hanifah Fauziyah Haryana', 'prodi' => 'Arsitektur', 'jabatan' => 'Sekretaris Departemen'],
                ['nama' => 'Naufal Zaki Ammar Fadilla', 'prodi' => 'Teknologi Informasi', 'jabatan' => 'Staff'],
                ['nama' => 'Nurdiansyah Zamiludin', 'prodi' => 'Arsitektur', 'jabatan' => 'Staff'],
                ['nama' => 'Farhan Faraj Huda', 'prodi' => 'Teknologi Informasi', 'jabatan' => 'Staff'],
            ],
            'KWU' => [
                ['nama' => 'Afifi Rokhman', 'prodi' => 'Arsitektur', 'jabatan' => 'Kepala Departemen'],
                ['nama' => 'M. Ilham Wahyudi', 'prodi' => 'Teknologi Informasi', 'jabatan' => 'Sekretaris Departemen'],
                ['nama' => 'Ratih Oktavianingrum', 'prodi' => 'Bioteknologi', 'jabatan' => 'Staff'],
                ['nama' => 'Muhammad Rizal Hidayat', 'prodi' => 'Arsitektur', 'jabatan' => 'Staff'],
                ['nama' => 'Adhika yulianto setyawan', 'prodi' => 'Arsitektur', 'jabatan' => 'Staff'],
            ],
        ];

        foreach ($divisionsData as $divisionName => $members) {
            $division = Division::create([
                'cabinet_id' => $cabinet->id,
                'name' => $divisionName,
            ]);

            foreach ($members as $memberData) {
                Member::create([
                    'division_id' => $division->id,
                    'name' => $memberData['nama'],
                    'prodi' => $memberData['prodi'],
                    'position' => $memberData['jabatan'],
                ]);
            }
        }

        $this->command->info('✅ Kabinet dengan 8 divisi dan 39 anggota berhasil dibuat!');
    }
}
