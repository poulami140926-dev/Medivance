<?php

namespace Tests\Feature;

use App\Models\StudyCenter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CenterAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_enabled_center_can_sign_in_view_its_panel_and_sign_out(): void
    {
        [$user] = $this->createCenter();

        $this->get(route('center.login'))
            ->assertOk()
            ->assertSee('Sign in to Center Portal');

        $this->post(route('center.login.submit'), [
            'email' => $user->email,
            'password' => 'center-password',
        ])->assertRedirect(route('center.dashboard'));

        $this->assertAuthenticatedAs($user, 'center');
        $this->get(route('center.dashboard'))
            ->assertOk()
            ->assertSee('Welcome back, Ananya Manager')
            ->assertSee('Medivance Arambagh Center');

        $this->post(route('center.logout'))
            ->assertRedirect(route('center.login'));

        $this->assertGuest('center');
    }

    public function test_non_center_credentials_cannot_sign_in_to_the_center_portal(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
            'password' => 'center-password',
        ]);

        $this->from(route('center.login'))
            ->post(route('center.login.submit'), [
                'email' => $student->email,
                'password' => 'center-password',
            ])
            ->assertRedirect(route('center.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest('center');
    }

    public function test_disabled_center_cannot_sign_in_or_access_the_panel(): void
    {
        [$user] = $this->createCenter(['is_portal_enabled' => false]);

        $this->from(route('center.login'))
            ->post(route('center.login.submit'), [
                'email' => $user->email,
                'password' => 'center-password',
            ])
            ->assertRedirect(route('center.login'))
            ->assertSessionHasErrors('email');

        $this->actingAs($user, 'center')
            ->get(route('center.dashboard'))
            ->assertForbidden();
    }

    public function test_center_routes_require_an_authenticated_center_account(): void
    {
        $this->get(route('center.dashboard'))
            ->assertRedirect(route('center.login'));

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin, 'center')
            ->get(route('center.dashboard'))
            ->assertForbidden();
    }

    private function createCenter(array $centerOverrides = []): array
    {
        $user = User::factory()->create([
            'name' => 'Ananya Manager',
            'email' => 'portal.arambagh@example.test',
            'password' => 'center-password',
            'role' => 'center',
        ]);

        $center = StudyCenter::create(array_replace([
            'portal_user_id' => $user->id,
            'name' => 'Medivance Arambagh Center',
            'code' => 'MV-26-1234',
            'center_type' => 'Franchise Study Center',
            'email' => 'arambagh@example.test',
            'phone' => '03225260000',
            'address' => '1 Link Road',
            'city' => 'Arambagh',
            'state' => 'West Bengal',
            'pin_code' => '712601',
            'status' => 'Active',
            'is_portal_enabled' => true,
            'contact_person_name' => 'Ananya Manager',
            'contact_person_phone' => '9876543210',
            'contact_person_email' => 'ananya@example.test',
            'contact_person_designation' => 'Center Manager',
            'contact_person_address' => '2 Link Road',
        ], $centerOverrides));

        return [$user, $center];
    }
}
