<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Organization;

class OrganizationSeeder extends Seeder
{
    public function run()
    {
        Organization::create([
            'name' => 'BEM FST UNISA',
            'description' => 'Badan Eksekutif Mahasiswa FST UNISA',
            'address' => 'Jl. Universitas No. 1',
            'email' => 'bem@fst.unisa.ac.id',
            'phone' => '08123456789',
            'social_media' => [
                'instagram' => 'https://instagram.com/bemfeb',
                'facebook' => 'https://facebook.com/bemfeb',
                'twitter' => 'https://twitter.com/bemfeb',
                'youtube' => 'https://youtube.com/@bemfeb',
            ],
        ]);
    }
}
