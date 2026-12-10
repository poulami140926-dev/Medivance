<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_can_log_in_and_access_the_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => 'correct-password',
        ]);

        $this->post(route('admin.login.submit'), [
            'email' => $admin->email,
            'password' => 'correct-password',
            'remember' => 'on',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_a_non_admin_cannot_log_in_to_the_admin_portal(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
            'password' => 'correct-password',
        ]);

        $this->from(route('admin.login'))->post(route('admin.login.submit'), [
            'email' => $student->email,
            'password' => 'correct-password',
        ])->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest('admin');
    }

    public function test_only_an_admin_can_view_the_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student, 'admin')
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_an_admin_can_log_out(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest('admin');
    }

    public function test_the_admin_seeder_uses_configured_credentials(): void
    {
        config()->set('services.admin', [
            'name' => 'Configured Admin',
            'email' => 'admin@example.test',
            'password' => 'a-strong-test-password',
        ]);

        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'admin@example.test')->firstOrFail();

        $this->assertSame('Configured Admin', $admin->name);
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(password_verify('a-strong-test-password', $admin->password));
    }
}
