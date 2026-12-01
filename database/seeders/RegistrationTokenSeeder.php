<?php

namespace Database\Seeders;

use App\Models\RegistrationToken;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RegistrationTokenSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        if (! $admin) {
            $this->command->warn('Admin user not found. Run AdminSeeder first.');

            return;
        }

        $tokens = [
            [
                'role' => 'rayon',
                'plain' => 'rayon-secret-token-2026',
                'description' => 'Default registration token for Rayon teachers',
            ],
            [
                'role' => 'counselor',
                'plain' => 'counselor-secret-token-2026',
                'description' => 'Default registration token for Counselors',
            ],
            [
                'role' => 'teacher',
                'plain' => 'teacher-secret-token-2026',
                'description' => 'Default registration token for General Teachers (Guru Umum)',
            ],
        ];

        foreach ($tokens as $tokenData) {
            $hint = substr($tokenData['plain'], 0, 4).'****';

            RegistrationToken::firstOrCreate(
                [
                    'role' => $tokenData['role'],
                    'description' => $tokenData['description'],
                ],
                [
                    'token_hash' => Hash::make($tokenData['plain']),
                    'token_hint' => $hint,
                    'is_active' => true,
                    'expires_at' => null,
                    'created_by' => $admin->id,
                ]
            );
        }

        $this->command->info('Registration tokens seeded.');
        $this->command->info('  Rayon token:     rayon-secret-token-2026');
        $this->command->info('  Counselor token: counselor-secret-token-2026');
        $this->command->info('  Teacher token:   teacher-secret-token-2026');
    }
}
