<?php

namespace Database\Seeders;

use App\Models\StoryCategory;
use Illuminate\Database\Seeder;

class StoryCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Akademik', 'description' => 'Masalah terkait pembelajaran dan akademik', 'urgency_level' => 'low'],
            ['name' => 'Pribadi', 'description' => 'Masalah pribadi siswa', 'urgency_level' => 'medium'],
            ['name' => 'Sosial', 'description' => 'Masalah hubungan sosial dan pertemanan', 'urgency_level' => 'medium'],
            ['name' => 'Karir', 'description' => 'Konsultasi perencanaan karir dan masa depan', 'urgency_level' => 'low'],
            ['name' => 'Bullying', 'description' => 'Laporan terkait perundungan', 'urgency_level' => 'high'],
            ['name' => 'Keluarga', 'description' => 'Masalah terkait keluarga', 'urgency_level' => 'medium'],
        ];

        foreach ($categories as $category) {
            StoryCategory::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}
