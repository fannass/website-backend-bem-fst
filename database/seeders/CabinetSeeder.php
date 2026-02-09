<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cabinet;
use App\Models\Division;
use App\Models\Member;
use App\Models\Period;

class CabinetSeeder extends Seeder
{
    public function run()
    {
        $activePeriod = Period::where('is_active', true)->first();
        
        if ($activePeriod) {
            $cabinet = Cabinet::create([
                'period_id' => $activePeriod->id,
                'name' => 'Kabinet Kolaborasi',
                'tagline' => 'Bersama Membangun, Bersama Maju',
                'vision' => 'Menjadi wadah yang representatif dan aspiratif bagi seluruh mahasiswa FEB',
                'mission' => 'Menjalankan program kerja yang bermanfaat dan berkelanjutan',
                'description' => 'Kabinet yang fokus pada kolaborasi dan inovasi',
            ]);

            // Create divisions
            $divisions = [
                ['name' => 'Biro Pengurus Harian', 'order' => 1],
                ['name' => 'Departemen Dalam Negeri', 'order' => 2],
                ['name' => 'Departemen Luar Negeri', 'order' => 3],
                ['name' => 'Departemen Kajian dan Aksi Strategis', 'order' => 4],
                ['name' => 'Departemen Pengembangan Sumber Daya Mahasiswa', 'order' => 5],
            ];

            foreach ($divisions as $divData) {
                $division = Division::create(array_merge($divData, ['cabinet_id' => $cabinet->id]));
                
                // Sample members
                if ($divData['order'] == 1) {
                    Member::create([
                        'division_id' => $division->id,
                        'name' => 'Ahmad Fauzi',
                        'position' => 'Ketua BEM',
                        'bio' => 'Mahasiswa Manajemen 2022',
                        'instagram' => 'https://instagram.com/ahmadfauzi',
                        'order' => 1,
                    ]);
                    
                    Member::create([
                        'division_id' => $division->id,
                        'name' => 'Siti Nurhaliza',
                        'position' => 'Wakil Ketua BEM',
                        'bio' => 'Mahasiswa Akuntansi 2022',
                        'instagram' => 'https://instagram.com/sitinurhaliza',
                        'order' => 2,
                    ]);
                }
            }
        }
    }
}
