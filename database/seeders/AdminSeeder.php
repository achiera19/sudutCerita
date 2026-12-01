<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Wajib ada untuk mengenkripsi password

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['identifier' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@sudutcerita.test',
                'password' => Hash::make('password'), // Di-hash dengan aman
                'role' => 'admin',
                'status' => 'active',
            ]
        );
    }
}
