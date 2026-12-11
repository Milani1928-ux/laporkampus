<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_are_redirected_to_their_role_dashboard_after_login(): void
    {
        $this->seed(UserSeeder::class);

        $cases = [
            ['admin@laporkampus.test', '/admin/dashboard'],
            ['petugas@laporkampus.test', '/petugas/dashboard'],
            ['milani@laporkampus.test', '/pelapor/dashboard'],
        ];

        foreach ($cases as [$email, $expectedPath]) {
            $response = $this->post('/login', [
                'email' => $email,
                'password' => 'password',
            ]);

            $response->assertRedirect($expectedPath);
            $this->assertAuthenticated();
            $this->post('/logout')->assertRedirect('/login');
            $this->assertGuest();
        }
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->create([
            'email' => 'nonaktif@laporkampus.test',
            'role' => User::ROLE_PELAPOR,
            'is_active' => false,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_reporter_can_self_register_and_is_logged_in_as_pelapor(): void
    {
        $response = $this->post('/register', [
            'name' => 'Mahasiswa Baru',
            'identity_number' => '231011400999',
            'email' => 'baru@laporkampus.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect('/pelapor/dashboard');
        $this->assertAuthenticated();

        $user = User::where('email', 'baru@laporkampus.test')->firstOrFail();
        $this->assertSame(User::ROLE_PELAPOR, $user->role);
        $this->assertTrue($user->is_active);
    }

    public function test_role_middleware_forbids_cross_role_access_with_403(): void
    {
        $this->seed(UserSeeder::class);

        $pelapor = User::where('email', 'milani@laporkampus.test')->firstOrFail();
        $petugas = User::where('email', 'petugas@laporkampus.test')->firstOrFail();
        $admin = User::where('email', 'admin@laporkampus.test')->firstOrFail();

        $this->actingAs($pelapor)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($pelapor)->get('/petugas/dashboard')->assertStatus(403);
        $this->actingAs($pelapor)->get('/pelapor/dashboard')->assertOk();

        $this->actingAs($petugas)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($petugas)->get('/petugas/dashboard')->assertOk();

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/petugas/dashboard')->assertStatus(403);
    }
}
