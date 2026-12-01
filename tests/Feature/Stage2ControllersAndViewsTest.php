<?php

namespace Tests\Feature;

use App\Models\Counselor;
use App\Models\Major;
use App\Models\Rayon;
use App\Models\RegistrationToken;
use App\Models\Story;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Stage2ControllersAndViewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_register_shows_empty_rayon_state_and_disables_submit(): void
    {
        Rayon::query()->delete();

        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Belum ada data rayon saat ini');
        $response->assertSee('disabled', false);
    }

    public function test_teacher_registration_via_http_validates_token_and_sets_pending(): void
    {
        $admin = User::factory()->admin()->create();
        RegistrationToken::create([
            'role' => 'rayon',
            'token_hash' => Hash::make('TOKEN-RAYON-TEST'),
            'token_hint' => 'TOKE****',
            'is_active' => true,
            'created_by' => $admin->id,
        ]);

        $rayon = Rayon::create(['name' => 'Cicurug 1']);

        // Missing rayon_id should fail validation for rayon mentor
        $this->post(route('register.teacher.process'), [
            'role' => 'rayon',
            'token' => 'TOKEN-RAYON-TEST',
            'name' => 'Pak Budi',
            'email' => 'budi@sekolah.sch.id',
            'nip' => '199001',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
        ])->assertSessionHasErrors('rayon_id');

        $response = $this->post(route('register.teacher.process'), [
            'role' => 'rayon',
            'token' => 'TOKEN-RAYON-TEST',
            'name' => 'Pak Budi',
            'identifier' => 'NIP199001',
            'email' => 'budi@sekolah.sch.id',
            'nip' => '199001',
            'rayon_id' => $rayon->id,
            'subject' => 'Matematika',
            'position' => 'Pembimbing Rayon',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', [
            'identifier' => '199001',
            'role' => 'rayon',
            'status' => 'pending',
        ]);
    }

    public function test_general_teacher_registration_and_dashboard_access(): void
    {
        $admin = User::factory()->admin()->create();
        RegistrationToken::create([
            'role' => 'teacher',
            'token_hash' => Hash::make('TOKEN-TEACHER-TEST'),
            'token_hint' => 'TOKE****',
            'is_active' => true,
            'created_by' => $admin->id,
        ]);

        $response = $this->post(route('register.teacher.process'), [
            'role' => 'teacher',
            'token' => 'TOKEN-TEACHER-TEST',
            'name' => 'Bu Siti',
            'email' => 'siti@sekolah.sch.id',
            'nip' => '199002',
            'subject' => 'Bahasa Indonesia',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', [
            'identifier' => '199002',
            'role' => 'teacher',
            'status' => 'pending',
        ]);

        $user = User::where('identifier', '199002')->first();
        $user->update(['status' => 'active']);

        $this->actingAs($user)->get(route('teacher.dashboard'))->assertStatus(200);
    }

    public function test_all_four_role_dashboards_render_successfully(): void
    {
        $studentUser = User::factory()->student()->create();
        Student::create(['user_id' => $studentUser->id, 'nis' => '1001', 'grade_level' => '10']);
        $this->actingAs($studentUser)->get(route('student.dashboard'))->assertStatus(200);

        $teacherUser = User::factory()->rayon()->create();
        Teacher::create(['user_id' => $teacherUser->id, 'nip' => '2001']);
        $this->actingAs($teacherUser)->get(route('teacher.dashboard'))->assertStatus(200);

        $counselorUser = User::factory()->counselor()->create();
        Counselor::create(['user_id' => $counselorUser->id, 'nip' => '3001']);
        $this->actingAs($counselorUser)->get(route('counselor.dashboard'))->assertStatus(200);

        $adminUser = User::factory()->admin()->create();
        $this->actingAs($adminUser)->get(route('admin.dashboard'))->assertStatus(200);
    }

    public function test_admin_datatables_and_native_reports_work(): void
    {
        $admin = User::factory()->admin()->create();
        $major = Major::create(['code' => 'PPLG', 'name' => 'Pengembangan Perangkat Lunak dan Gim']);
        $rayon = Rayon::create(['name' => 'Cisarua 1']);

        $studentUser = User::factory()->student()->create();
        $student = Student::create([
            'user_id' => $studentUser->id,
            'nis' => '12209001',
            'grade_level' => '11',
            'major_id' => $major->id,
            'rayon_id' => $rayon->id,
        ]);

        $story = Story::create([
            'student_id' => $student->id,
            'title' => 'Aduan Uji Coba',
            'content' => 'Isi aduan uji coba.',
            'status' => 'pending',
        ]);

        // Unified Admin Service Recap & Monitoring (read-only)
        $this->actingAs($admin)->get(route('admin.recap.index'))->assertStatus(200)->assertSee('Aduan Uji Coba');
        $this->actingAs($admin)->get(route('admin.recap.index', ['tab' => 'follow_ups']))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.recap.index', ['tab' => 'counseling']))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.recap.index', ['tab' => 'guidances']))->assertStatus(200);

        // Admin cannot execute counselor-only actions
        $this->actingAs($admin)->patch(route('stories.status', $story), ['status' => 'resolved'])->assertStatus(403);

        $this->actingAs($admin)->get(route('stories.index'))->assertStatus(200)->assertSee('Aduan Uji Coba');
        $this->actingAs($admin)->get(route('admin.students.index'))->assertStatus(200)->assertSee('12209001');
        $this->actingAs($admin)->get(route('admin.teachers.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.counselors.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('counseling.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('guidances.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('follow-ups.index'))->assertStatus(200);

        // Native Reports (CSV & Print-PDF)
        $csvStories = $this->actingAs($admin)->get(route('stories.report.csv'));
        $csvStories->assertStatus(200);
        $this->assertStringContainsString('text/csv', $csvStories->headers->get('Content-Type'));

        $this->actingAs($admin)->get(route('stories.report.print'))->assertStatus(200)->assertSee('Rekapitulasi Aduan Siswa');
        $this->actingAs($admin)->get(route('counseling.report.csv'))->assertStatus(200);
        $this->actingAs($admin)->get(route('counseling.report.print'))->assertStatus(200);
        $this->actingAs($admin)->get(route('follow-ups.report.print'))->assertStatus(200);
    }

    public function test_teacher_report_flow_profile_and_rayon_students(): void
    {
        $studentUser = User::factory()->student()->create();
        $student = Student::create(['user_id' => $studentUser->id, 'nis' => '123456', 'grade_level' => '10']);

        $generalTeacherUser = User::factory()->create(['role' => 'teacher', 'status' => 'active']);
        Teacher::create(['user_id' => $generalTeacherUser->id, 'nip' => '888001']);

        // Lapor murid page renders and highlights Lapor murid
        $this->actingAs($generalTeacherUser)
            ->get(route('guidances.create'))
            ->assertStatus(200)
            ->assertSee('Lapor murid');

        // Submit report redirects to guidances.index
        $this->actingAs($generalTeacherUser)
            ->post(route('guidances.store'), [
                'student_id' => $student->id,
                'record_type' => 'student_report',
                'guidance_type' => 'Akademik',
                'summary' => 'Perlu pendampingan belajar.',
            ])
            ->assertRedirect(route('guidances.index'));

        $this->assertDatabaseHas('guidances', [
            'student_id' => $student->id,
            'record_type' => 'student_report',
            'summary' => 'Perlu pendampingan belajar.',
        ]);

        // Profile page renders
        $this->actingAs($generalTeacherUser)->get(route('profile.show'))->assertStatus(200);

        // Rayon teacher Siswa rayon page renders
        $rayonTeacherUser = User::factory()->rayon()->create();
        Teacher::create(['user_id' => $rayonTeacherUser->id, 'nip' => '888002']);
        $this->actingAs($rayonTeacherUser)->get(route('teacher.students'))->assertStatus(200);
    }
}
