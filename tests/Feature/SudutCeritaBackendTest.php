<?php

namespace Tests\Feature;

use App\Models\Counselor;
use App\Models\Major;
use App\Models\Rayon;
use App\Models\RegistrationToken;
use App\Models\Story;
use App\Models\StoryCategory;
use App\Models\StoryFollowUp;
use App\Models\StoryResponse;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use App\Services\RegistrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SudutCeritaBackendTest extends TestCase
{
    use RefreshDatabase;

    protected RegistrationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new RegistrationService;
    }

    public function test_all_15_tables_exist(): void
    {
        $tables = [
            'users',
            'majors',
            'teachers',
            'counselors',
            'rayons',
            'students',
            'story_categories',
            'registration_tokens',
            'stories',
            'story_attachments',
            'story_responses',
            'story_follow_ups',
            'counseling_schedules',
            'guidances',
            'settings',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Table {$table} does not exist.");
        }
    }

    public function test_student_registration_database_transaction(): void
    {
        $major = Major::create(['code' => 'RPL', 'name' => 'Rekayasa Perangkat Lunak']);
        $rayon = Rayon::create(['name' => 'Cisarua 1']);

        $student = $this->service->registerStudent([
            'name' => 'Ahmad Siswa',
            'identifier' => 'NIS12345',
            'email' => 'ahmad@example.com',
            'password' => 'password123',
            'nis' => '12345',
            'grade_level' => '10',
            'major_id' => $major->id,
            'rayon_id' => $rayon->id,
            'phone' => '08123456789',
        ]);

        $this->assertInstanceOf(Student::class, $student);
        $this->assertDatabaseHas('users', [
            'identifier' => 'NIS12345',
            'role' => 'student',
            'status' => 'active',
        ]);
        $this->assertDatabaseHas('students', [
            'nis' => '12345',
            'grade_level' => '10',
            'user_id' => $student->user_id,
        ]);

        $this->assertEquals('Ahmad Siswa', $student->user->name);
        $this->assertEquals('RPL', $student->major->code);
        $this->assertEquals('Cisarua 1', $student->rayon->name);
    }

    public function test_student_registration_handles_empty_rayon_state_gracefully(): void
    {
        Rayon::query()->delete();
        $this->assertEquals(0, Rayon::count());

        $student = $this->service->registerStudent([
            'name' => 'Budi Siswa',
            'identifier' => 'NIS54321',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'nis' => '54321',
            'grade_level' => '11',
            'major_id' => null,
            'rayon_id' => 999,
            'phone' => '08123456788',
        ]);

        $this->assertNull($student->rayon_id);
        $this->assertDatabaseHas('students', [
            'nis' => '54321',
            'rayon_id' => null,
        ]);
    }

    public function test_teacher_rayon_registration_with_valid_token(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'identifier' => 'admin_main',
            'email' => 'admin@test.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $plainToken = 'rayon-secret-key-123';
        $token = RegistrationToken::create([
            'role' => 'rayon',
            'token_hash' => Hash::make($plainToken),
            'token_hint' => 'rayo****',
            'description' => 'Test Token Rayon',
            'is_active' => true,
            'created_by' => $admin->id,
        ]);

        $teacher = $this->service->registerRayonTeacher([
            'name' => 'Guru Rayon 1',
            'identifier' => 'NIP11111',
            'email' => 'rayon1@test.com',
            'password' => 'password',
            'token' => $plainToken,
            'nip' => '11111',
            'subject' => 'Matematika',
            'position' => 'Pembimbing Rayon',
            'phone' => '0811111111',
        ]);

        $this->assertInstanceOf(Teacher::class, $teacher);
        $this->assertDatabaseHas('users', [
            'identifier' => 'NIP11111',
            'role' => 'rayon',
            'status' => 'pending',
            'registration_token_id' => $token->id,
        ]);
        $this->assertDatabaseHas('teachers', [
            'nip' => '11111',
            'user_id' => $teacher->user_id,
        ]);
    }

    public function test_teacher_registration_fails_with_invalid_token(): void
    {
        $this->expectException(ValidationException::class);

        $this->service->registerRayonTeacher([
            'name' => 'Guru Palsu',
            'identifier' => 'NIP99999',
            'email' => 'fake@test.com',
            'password' => 'password',
            'token' => 'invalid-token',
            'nip' => '99999',
            'subject' => null,
            'position' => null,
            'phone' => null,
        ]);
    }

    public function test_counselor_registration_with_valid_token(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'identifier' => 'admin_counselor',
            'email' => 'admin_c@test.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $plainToken = 'counselor-token-999';
        $token = RegistrationToken::create([
            'role' => 'counselor',
            'token_hash' => Hash::make($plainToken),
            'token_hint' => 'coun****',
            'description' => 'Test Token Counselor',
            'is_active' => true,
            'created_by' => $admin->id,
        ]);

        $counselor = $this->service->registerCounselor([
            'name' => 'Guru BK Hebat',
            'identifier' => 'NIP22222',
            'email' => 'bk@test.com',
            'password' => 'password',
            'token' => $plainToken,
            'nip' => '22222',
            'specialization' => 'Psikologi Remaja',
            'assigned_grades' => [10, 11],
            'phone' => '0822222222',
        ]);

        $this->assertInstanceOf(Counselor::class, $counselor);
        $this->assertDatabaseHas('users', [
            'identifier' => 'NIP22222',
            'role' => 'counselor',
            'status' => 'pending',
            'registration_token_id' => $token->id,
        ]);
        $this->assertDatabaseHas('counselors', [
            'nip' => '22222',
            'specialization' => null,
            'user_id' => $counselor->user_id,
        ]);
    }

    public function test_story_submission_database_transaction_with_attachments(): void
    {
        $studentUser = User::create([
            'name' => 'Siswa Cerita',
            'identifier' => 'NIS777',
            'password' => 'password',
            'role' => 'student',
        ]);
        $student = Student::create([
            'user_id' => $studentUser->id,
            'nis' => '777',
            'grade_level' => '12',
        ]);

        $category = StoryCategory::create([
            'name' => 'Kategori Uji',
            'urgency_level' => 'high',
        ]);

        $story = $this->service->submitStory([
            'student_id' => $student->id,
            'counselor_id' => null,
            'category_id' => $category->id,
            'title' => 'Cerita Ujian',
            'content' => 'Saya merasa cemas menghadapi ujian.',
            'is_anonymous' => true,
            'attachments' => [
                [
                    'file_name' => 'bukti1.jpg',
                    'file_path' => 'attachments/bukti1.jpg',
                    'file_type' => 'image/jpeg',
                ],
                [
                    'file_name' => 'catatan.pdf',
                    'file_path' => 'attachments/catatan.pdf',
                    'file_type' => 'application/pdf',
                ],
            ],
        ]);

        $this->assertInstanceOf(Story::class, $story);
        $this->assertEquals('pending', $story->status);
        $this->assertCount(2, $story->attachments);
        $this->assertDatabaseHas('stories', [
            'id' => $story->id,
            'title' => 'Cerita Ujian',
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('story_attachments', [
            'story_id' => $story->id,
            'file_name' => 'bukti1.jpg',
        ]);
    }

    public function test_observer_story_follow_up_completed_updates_story_to_resolved(): void
    {
        $studentUser = User::create([
            'name' => 'Siswa 1',
            'identifier' => 'NIS001',
            'password' => 'password',
            'role' => 'student',
        ]);
        $student = Student::create(['user_id' => $studentUser->id, 'nis' => '001', 'grade_level' => '10']);

        $counselorUser = User::create([
            'name' => 'Konselor 1',
            'identifier' => 'NIP001',
            'password' => 'password',
            'role' => 'counselor',
        ]);
        $counselor = Counselor::create(['user_id' => $counselorUser->id, 'nip' => '001']);

        $story = Story::create([
            'student_id' => $student->id,
            'counselor_id' => $counselor->id,
            'title' => 'Butuh Konseling',
            'content' => 'Isi cerita...',
            'status' => 'in_review',
        ]);

        $followUp = StoryFollowUp::create([
            'story_id' => $story->id,
            'counselor_id' => $counselor->id,
            'action_taken' => 'Sesi tatap muka',
            'status' => 'scheduled',
            'follow_up_date' => now()->addDays(2),
        ]);

        $this->assertEquals('in_review', $story->fresh()->status);

        $followUp->update(['status' => 'completed']);

        $this->assertEquals('resolved', $story->fresh()->status);
    }

    public function test_observer_counselor_response_updates_pending_story_to_in_review(): void
    {
        $studentUser = User::create([
            'name' => 'Siswa 2',
            'identifier' => 'NIS002',
            'password' => 'password',
            'role' => 'student',
        ]);
        $student = Student::create(['user_id' => $studentUser->id, 'nis' => '002', 'grade_level' => '10']);

        $counselorUser = User::create([
            'name' => 'Konselor 2',
            'identifier' => 'NIP002',
            'password' => 'password',
            'role' => 'counselor',
        ]);
        Counselor::create(['user_id' => $counselorUser->id, 'nip' => '002']);

        $story = Story::create([
            'student_id' => $student->id,
            'title' => 'Cerita Baru',
            'content' => 'Isi cerita baru...',
            'status' => 'pending',
        ]);

        $this->assertEquals('pending', $story->status);

        StoryResponse::create([
            'story_id' => $story->id,
            'sender_id' => $counselorUser->id,
            'message' => 'Halo, terima kasih telah berbagi cerita. Saya siap mendengarkan.',
        ]);

        $this->assertEquals('in_review', $story->fresh()->status);
    }

    public function test_seeders_run_successfully(): void
    {
        $this->seed();

        $this->assertDatabaseHas('users', ['identifier' => 'admin', 'role' => 'admin']);
        $this->assertDatabaseHas('majors', ['code' => 'PPLG']);
        $this->assertDatabaseHas('majors', ['code' => 'KULINER']);
        $this->assertDatabaseHas('rayons', ['name' => 'Cicurug 1']);
        $this->assertDatabaseHas('rayons', ['name' => 'Wikrama 1']);
        $this->assertDatabaseHas('story_categories', ['name' => 'Bullying', 'urgency_level' => 'high']);
        $this->assertDatabaseHas('registration_tokens', ['role' => 'rayon']);
        $this->assertDatabaseHas('registration_tokens', ['role' => 'counselor']);
        $this->assertDatabaseHas('registration_tokens', ['role' => 'teacher']);
    }
}
