<?php

namespace Tests\Feature;

use App\Models\StudyCenter;
use App\Models\User;
use Database\Seeders\CourseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CenterPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_center_panel_design_pages_render_successfully(): void
    {
        $centerUser = User::factory()->create(['role' => 'center']);
        StudyCenter::create([
            'portal_user_id' => $centerUser->id,
            'name' => 'Panel Test Center',
            'code' => 'MV-26-4567',
            'center_type' => 'Franchise Study Center',
            'email' => 'panel@example.test',
            'address' => '1 Test Road',
            'city' => 'Arambagh',
            'status' => 'Active',
            'is_portal_enabled' => true,
            'contact_person_name' => 'Panel Manager',
            'contact_person_phone' => '9876543210',
            'contact_person_designation' => 'Center Manager',
            'contact_person_address' => '2 Test Road',
        ]);

        $routes = [
            '/center' => 'Center Dashboard',
            '/center/student-register' => 'New Student Registration Wizard',
            '/center/students' => 'Students Directory',
            '/center/courses' => 'Course List & Fee Structure',
            '/center/batches' => 'Center Batches',
            '/center/payments' => 'Fee Payment & Collection',
            '/center/expenses' => 'Add New Expense',
            '/center/reports' => 'Datewise Income & Expense Report',
        ];

        $this->actingAs($centerUser, 'center');

        foreach ($routes as $uri => $expectedText) {
            $this->get($uri)
                ->assertOk()
                ->assertSee($expectedText);
        }
    }

    public function test_admin_centers_list_and_add_pages_require_admin_and_render_separately(): void
    {
        $this->get(route('admin.centers.index'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.centers.create'))
            ->assertRedirect(route('admin.login'));

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.centers.index'))
            ->assertOk()
            ->assertSee('Registered Study Centers')
            ->assertSee('Add New Center')
            ->assertDontSee('Center Panel Login Credentials');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.centers.create'))
            ->assertOk()
            ->assertSee('Add New Study Center')
            ->assertSee('Center Name')
            ->assertSee('Center Email Address')
            ->assertSee('Center Address')
            ->assertSee('CP Name (Contact Person)')
            ->assertSee('CP Phone Number')
            ->assertSee('CP Address')
            ->assertSee('Confirm Password')
            ->assertDontSee('Medivance Burdwan Study Center');
    }

    public function test_admin_courses_list_and_add_pages_require_admin_and_render_separately(): void
    {
        $this->get(route('admin.courses.index'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.courses.create'))
            ->assertRedirect(route('admin.login'));

        $admin = User::factory()->create(['role' => 'admin']);
        $this->seed(CourseSeeder::class);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.courses.index'))
            ->assertOk()
            ->assertSee('Course List & Fee Catalog')
            ->assertSee('Add New Course')
            ->assertSee('NEET Achiever')
            ->assertDontSee('Basic Course Information');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.courses.create'))
            ->assertOk()
            ->assertSee('Add New Course Programme')
            ->assertSee('Basic Course Information')
            ->assertSee('Course Category')
            ->assertSee('Target Class / Eligibility')
            ->assertSee('Offline Annual Fee')
            ->assertSee('Online Annual Fee')
            ->assertDontSee('Admission Fee')
            ->assertDontSee('Available Batch Slots')
            ->assertDontSee('Max Seats per Batch')
            ->assertDontSee('Bootstrap Icon Class')
            ->assertSee('Show on public and center pages');
    }
}
