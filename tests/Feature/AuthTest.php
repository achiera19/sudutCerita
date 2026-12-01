<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_student_can_authenticate_by_identifier(): void
    {
        $user = User::factory()->student()->create([
            'identifier' => 'NIS12345',
            'password' => 'secret123',
        ]);

        $response = $this->post('/login', [
            'identifier' => 'NIS12345',
            'password' => 'secret123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('student.dashboard'));
    }

    public function test_student_can_authenticate_by_email(): void
    {
        $user = User::factory()->student()->create([
            'email' => 'siswa@test.com',
            'password' => 'secret123',
        ]);

        $response = $this->post('/login', [
            'identifier' => 'siswa@test.com',
            'password' => 'secret123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('student.dashboard'));
    }

    public function test_counselor_can_authenticate_and_redirect_to_counselor_dashboard(): void
    {
        $counselor = User::factory()->counselor()->create([
            'password' => 'secret123',
        ]);

        $response = $this->post('/login', [
            'identifier' => $counselor->identifier,
            'password' => 'secret123',
        ]);

        $this->assertAuthenticatedAs($counselor);
        $response->assertRedirect(route('counselor.dashboard'));
    }

    public function test_admin_can_authenticate_and_redirect_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => 'secret123',
        ]);

        $response = $this->post('/login', [
            'identifier' => $admin->identifier,
            'password' => 'secret123',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'password' => 'secret123',
        ]);

        $response = $this->post('/login', [
            'identifier' => $user->identifier,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('identifier');
    }

    public function test_pending_user_cannot_login(): void
    {
        $user = User::factory()->create([
            'password' => 'secret123',
            'status' => 'pending',
        ]);

        $response = $this->post('/login', [
            'identifier' => $user->identifier,
            'password' => 'secret123',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('identifier');
    }

    public function test_unauthenticated_user_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect(route('login'));
    }

    public function test_unauthorized_role_gets_403(): void
    {
        $user = User::factory()->student()->create();

        $response = $this->actingAs($user)->get('/admin/dashboard');

        $response->assertStatus(403);
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_student_accessing_login_is_redirected_to_dashboard(): void
    {
        $user = User::factory()->student()->create();

        $response = $this->actingAs($user)->get('/login');

        $response->assertRedirect(route('student.dashboard'));
    }
}
