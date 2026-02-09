<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Period;

class PeriodSeeder extends Seeder
{
    public function run()
    {
        Period::create([
            'name' => '2023/2024',
            'year_start' => 2023,
            'year_end' => 2024,
            'is_active' => false,
            'description' => 'Periode Kepengurusan 2023/2024',
        ]);

        Period::create([
            'name' => '2024/2025',
            'year_start' => 2024,
            'year_end' => 2025,
            'is_active' => false,
            'description' => 'Periode Kepengurusan 2024/2025',
        ]);

        Period::create([
            'name' => '2025/2026',
            'year_start' => 2025,
            'year_end' => 2026,
            'is_active' => true,
            'description' => 'Periode Kepengurusan 2025/2026 (Aktif)',
        ]);
    }
}
