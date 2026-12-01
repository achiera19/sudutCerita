<?php

namespace App\Services;

use App\Models\Counselor;
use App\Models\Rayon;
use App\Models\RegistrationToken;
use App\Models\Story;
use App\Models\StoryAttachment;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class RegistrationService
{
    /**
     * Register a new student within a DB transaction.
     * Creates both the User and Student records atomically.
     *
     * @param array{
     *     name: string,
     *     identifier: string,
     *     email: ?string,
     *     password: string,
     *     nis: string,
     *     grade_level: string,
     *     major_id: ?int,
     *     rayon_id: ?int,
     *     phone: ?string
     * } $data
     */
    public function registerStudent(array $data): Student
    {
        return DB::transaction(function () use ($data) {
            // Rayon empty-state: if rayon_id is provided but rayons table is empty, set null
            $rayonId = $data['rayon_id'] ?? null;
            if ($rayonId !== null && Rayon::count() === 0) {
                $rayonId = null;
            }

            $user = User::create([
                'name' => $data['name'],
                'identifier' => $data['identifier'],
                'email' => $data['email'] ?? null,
                'password' => $data['password'],
                'role' => 'student',
                'status' => 'active',
            ]);

            return Student::create([
                'user_id' => $user->id,
                'nis' => $data['nis'],
                'grade_level' => $data['grade_level'],
                'major_id' => $data['major_id'] ?? null,
                'rayon_id' => $rayonId,
                'phone' => $data['phone'] ?? null,
            ]);
        });
    }

    /**
     * Register a Rayon teacher with token validation.
     *
     * @param array{
     *     name: string,
     *     identifier: string,
     *     email: ?string,
     *     password: string,
     *     token: string,
     *     nip: string,
     *     subject: ?string,
     *     position: ?string,
     *     phone: ?string
     * } $data
     */
    public function registerRayonTeacher(array $data): Teacher
    {
        return DB::transaction(function () use ($data) {
            $token = $this->validateRegistrationToken($data['token'], 'rayon');

            $user = User::create([
                'name' => $data['name'],
                'identifier' => $data['identifier'],
                'email' => $data['email'] ?? null,
                'password' => $data['password'],
                'role' => 'rayon',
                'registration_token_id' => $token->id,
                'status' => 'pending',
            ]);

            $teacher = Teacher::create([
                'user_id' => $user->id,
                'nip' => $data['nip'],
                'subject' => $data['subject'] ?? null,
                'position' => $data['position'] ?? 'Pembimbing Rayon',
                'phone' => $data['phone'] ?? null,
            ]);

            if (! empty($data['rayon_id'])) {
                Rayon::where('id', $data['rayon_id'])
                    ->whereNull('counselor_teacher_id')
                    ->update(['counselor_teacher_id' => $teacher->id]);
            }

            return $teacher;
        });
    }

    /**
     * Register a General Teacher with token validation.
     *
     * @param array{
     *     name: string,
     *     identifier: string,
     *     email: ?string,
     *     password: string,
     *     token: string,
     *     nip: string,
     *     subject: ?string,
     *     position: ?string,
     *     phone: ?string
     * } $data
     */
    public function registerGeneralTeacher(array $data): Teacher
    {
        return DB::transaction(function () use ($data) {
            $token = $this->validateRegistrationToken($data['token'], 'teacher');

            $user = User::create([
                'name' => $data['name'],
                'identifier' => $data['identifier'],
                'email' => $data['email'] ?? null,
                'password' => $data['password'],
                'role' => 'teacher',
                'registration_token_id' => $token->id,
                'status' => 'pending',
            ]);

            return Teacher::create([
                'user_id' => $user->id,
                'nip' => $data['nip'],
                'subject' => $data['subject'] ?? null,
                'position' => $data['position'] ?? 'Guru Umum',
                'phone' => $data['phone'] ?? null,
            ]);
        });
    }

    /**
     * Register a Counselor with token validation.
     *
     * @param array{
     *     name: string,
     *     identifier: string,
     *     email: ?string,
     *     password: string,
     *     token: string,
     *     nip: string,
     *     phone: ?string
     * } $data
     */
    public function registerCounselor(array $data): Counselor
    {
        return DB::transaction(function () use ($data) {
            $token = $this->validateRegistrationToken($data['token'], 'counselor');

            $user = User::create([
                'name' => $data['name'],
                'identifier' => $data['identifier'],
                'email' => $data['email'] ?? null,
                'password' => $data['password'],
                'role' => 'counselor',
                'registration_token_id' => $token->id,
                'status' => 'pending',
            ]);

            return Counselor::create([
                'user_id' => $user->id,
                'nip' => $data['nip'],
                'specialization' => null,
                'assigned_grades' => null,
                'phone' => $data['phone'] ?? null,
            ]);
        });
    }

    /**
     * Submit a story with optional attachments within a DB transaction.
     *
     * @param array{
     *     student_id: int,
     *     counselor_id: ?int,
     *     category_id: ?int,
     *     title: string,
     *     content: string,
     *     is_anonymous: ?bool,
     *     attachments: ?array<array{file_name: string, file_path: string, file_type: ?string}>
     * } $data
     */
    public function submitStory(array $data): Story
    {
        return DB::transaction(function () use ($data) {
            $story = Story::create([
                'student_id' => $data['student_id'],
                'counselor_id' => $data['counselor_id'] ?? null,
                'category_id' => $data['category_id'] ?? null,
                'title' => $data['title'],
                'content' => $data['content'],
                'is_anonymous' => $data['is_anonymous'] ?? false,
                'status' => 'pending',
            ]);

            if (! empty($data['attachments'])) {
                foreach ($data['attachments'] as $attachment) {
                    StoryAttachment::create([
                        'story_id' => $story->id,
                        'file_name' => $attachment['file_name'],
                        'file_path' => $attachment['file_path'],
                        'file_type' => $attachment['file_type'] ?? null,
                        'uploaded_at' => now(),
                    ]);
                }
            }

            return $story->load('attachments');
        });
    }

    /**
     * Validate a registration token against the database.
     * Checks role match, is_active, expiry, and Hash::check.
     *
     * @throws ValidationException
     */
    private function validateRegistrationToken(string $plainToken, string $role): RegistrationToken
    {
        $tokens = RegistrationToken::where('role', $role)
            ->where('is_active', true)
            ->get();

        foreach ($tokens as $token) {
            if (Hash::check($plainToken, $token->token_hash)) {
                if ($token->expires_at !== null && $token->expires_at->isPast()) {
                    throw ValidationException::withMessages([
                        'token' => ['Token registrasi sudah kedaluwarsa.'],
                    ]);
                }

                return $token;
            }
        }

        throw ValidationException::withMessages([
            'token' => ['Token registrasi tidak valid.'],
        ]);
    }
}
