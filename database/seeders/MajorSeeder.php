<?php

namespace Database\Seeders;

use App\Models\Major;
use Illuminate\Database\Seeder;

class MajorSeeder extends Seeder
{
    public function run(): void
    {
        $majors = [
            ['code' => 'PPLG', 'name' => 'Pengembangan Perangkat Lunak dan Gim'],
            ['code' => 'TJKT', 'name' => 'Teknik Jaringan Komputer dan Telekomunikasi'],
            ['code' => 'DKV', 'name' => 'Desain Komunikasi Visual'],
            ['code' => 'PMN', 'name' => 'Pemasaran'],
            ['code' => 'MPLB', 'name' => 'Manajemen Perkantoran dan Layanan Bisnis'],
            ['code' => 'HOTEL', 'name' => 'Hotel'],
            ['code' => 'KULINER', 'name' => 'Kuliner'],
        ];

        foreach ($majors as $major) {
            Major::firstOrCreate(['code' => $major['code']], $major);
        }
    }
}
