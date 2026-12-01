<?php

namespace Database\Seeders;

use App\Models\Rayon;
use Illuminate\Database\Seeder;

class RayonSeeder extends Seeder
{
    public function run(): void
    {
        $rayons = [
            'Cicurug 1',
            'Cisarua 1',
            'Cibedug 1',
            'Ciawi 1',
            'Tajur 1',
            'Sukasari 1',
            'Wikrama 1',
        ];

        foreach ($rayons as $name) {
            Rayon::firstOrCreate(['name' => $name]);
        }
    }
}
