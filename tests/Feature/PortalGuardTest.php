<?php

namespace Tests\Feature;

use App\Models\StudyCenter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class PortalGuardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_center_and_student_sessions_coexist_and_log_out_independently(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@example.test',
            'password' => 'portal-password',
        ]);
        $centerUser = User::factory()->create([
            'role' => 'center',
            'email' => 'center@example.test',
            'password' => 'portal-password',
        ]);
        $student = User::factory()->create([
            'role' => 'student',
            'email' => 'student@example.test',
            'password' => 'portal-password',
        ]);

        StudyCenter::create([
            'portal_user_id' => $centerUser->id,
            'name' => 'Independent Center',
            'code' => 'MV-26-1234',
            'center_type' => 'Franchise Study Center',
            'email' => 'independent-center@example.test',
            'address' => '1 Test Road',
            'city' => 'Arambagh',
            'status' => 'Active',
            'is_portal_enabled' => true,
            'contact_person_name' => 'Center Manager',
            'contact_person_phone' => '9876543210',
            'contact_person_designation' => 'Center Manager',
            'contact_person_address' => '2 Test Road',
        ]);

        $this->post(route('admin.login.submit'), [
            'email' => $admin->email,
            'password' => 'portal-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->post(route('center.login.submit'), [
            'email' => $centerUser->email,
            'password' => 'portal-password',
        ])->assertRedirect(route('center.dashboard'));

        Auth::guard('student')->login($student);

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertAuthenticatedAs($centerUser, 'center');
        $this->assertAuthenticatedAs($student, 'student');
        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('center.dashboard'))->assertOk();

        $this->post(route('center.logout'))
            ->assertRedirect(route('center.login'));

        $this->assertGuest('center');
        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertAuthenticatedAs($student, 'student');
        $this->get(route('admin.dashboard'))->assertOk();

        $this->post(route('center.login.submit'), [
            'email' => $centerUser->email,
            'password' => 'portal-password',
        ])->assertRedirect(route('center.dashboard'));

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest('admin');
        $this->assertAuthenticatedAs($centerUser, 'center');
        $this->assertAuthenticatedAs($student, 'student');
        $this->get(route('center.dashboard'))->assertOk();

        $this->post(route('center.logout'))
            ->assertRedirect(route('center.login'));

        $this->assertGuest('center');
        $this->assertAuthenticatedAs($student, 'student');
    }
}
