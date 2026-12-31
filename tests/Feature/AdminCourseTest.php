<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\StudyCenter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCourseTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_a_course_shown_in_public_and_center_views(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $centerUser = $this->createEnabledCenterUser();
        $this->actingAs($admin, 'admin');

        $this->post(route('admin.courses.store'), $this->courseData())
            ->assertRedirect(route('admin.courses.index'));

        $course = Course::where('code', 'MV-26-1234')->firstOrFail();
        $this->assertSame('Demo Biology', $course->name);

        $this->get(route('admin.courses.index'))->assertOk()->assertSee('Demo Biology');
        $this->get(route('admin.courses.edit', $course))
            ->assertOk()
            ->assertSee('Edit Course Programme')
            ->assertSee('Demo Biology');
        $this->get(route('courses'))->assertOk()->assertSee('Demo Biology');
        $this->actingAs($centerUser, 'center');
        $this->get(route('center.courses'))->assertOk()->assertSee('Demo Biology');
        $this->get(route('center.register'))->assertOk()->assertSee('Demo Biology');
        $this->actingAs($admin, 'admin');
        $this->get(route('register'))->assertOk()->assertSee('Demo Biology');
        $this->get(route('contact', ['course' => 'Demo Biology']))
            ->assertOk()
            ->assertSee('Demo Biology');

        $updated = $this->courseData([
            'name' => 'Advanced Biology',
            'code' => 'MV-26-9999',
        ]);
        $this->put(route('admin.courses.update', $course), $updated)
            ->assertRedirect(route('admin.courses.index'));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Advanced Biology',
            'code' => 'MV-26-1234',
        ]);
        $this->get(route('courses'))->assertSee('Advanced Biology')->assertDontSee('Demo Biology');

        $this->delete(route('admin.courses.destroy', $course))
            ->assertRedirect(route('admin.courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
        $this->actingAs($centerUser, 'center');
        $this->get(route('center.courses'))->assertDontSee('Advanced Biology');
    }

    public function test_unpublished_and_inactive_courses_are_hidden_from_public_and_center_catalogs(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $centerUser = $this->createEnabledCenterUser();
        $this->actingAs($admin, 'admin');

        $this->post(route('admin.courses.store'), $this->courseData([
            'name' => 'Hidden Biology',
            'code' => 'MV-26-1235',
            'is_published' => '0',
        ]))->assertRedirect(route('admin.courses.index'));

        $this->post(route('admin.courses.store'), $this->courseData([
            'name' => 'Inactive Physics',
            'code' => 'MV-26-1236',
            'status' => 'Inactive',
        ]))->assertRedirect(route('admin.courses.index'));

        $this->get(route('courses'))
            ->assertDontSee('Hidden Biology')
            ->assertDontSee('Inactive Physics');
        $this->actingAs($centerUser, 'center');
        $this->get(route('center.courses'))
            ->assertDontSee('Hidden Biology')
            ->assertDontSee('Inactive Physics');
    }

    public function test_public_course_catalog_separates_classroom_and_online_programmes(): void
    {
        $createCourse = function (string $name, string $code, string $deliveryMode, ?int $offlineFee, ?int $onlineFee): void {
            Course::create([
                'name' => $name,
                'code' => $code,
                'category' => 'NEET',
                'target_class' => 'Class XI',
                'duration' => '1 Year',
                'delivery_mode' => $deliveryMode,
                'description' => $name . ' preparation.',
                'offline_fee' => $offlineFee,
                'online_fee' => $onlineFee,
                'admission_fee' => 2500,
                'icon' => 'bi-book',
                'status' => 'Active',
                'is_published' => true,
            ]);
        };

        $createCourse('Classroom Biology', 'MV-26-2001', 'Offline Classroom Only', 25000, null);
        $createCourse('Online Physics', 'MV-26-2002', 'Online Live Only', null, 18000);
        $createCourse('Hybrid Chemistry', 'MV-26-2003', 'Both Offline & Online', 30000, 20000);

        $content = $this->get(route('courses'))->assertOk()->getContent();
        $classroomStart = strpos($content, '<div class="course-catalog-grid" id="classroom-courses">');
        $onlineStart = strpos($content, '<div class="course-catalog-grid" id="online-courses">');

        $this->assertNotFalse($classroomStart);
        $this->assertNotFalse($onlineStart);
        $classroomSection = substr($content, $classroomStart, $onlineStart - $classroomStart);
        $onlineSection = substr($content, $onlineStart);

        $this->assertStringContainsString('Classroom Biology', $classroomSection);
        $this->assertStringContainsString('Hybrid Chemistry', $classroomSection);
        $this->assertStringNotContainsString('Online Physics', $classroomSection);
        $this->assertStringContainsString('Online Physics', $onlineSection);
        $this->assertStringContainsString('Hybrid Chemistry', $onlineSection);
        $this->assertStringNotContainsString('Classroom Biology', $onlineSection);
        $this->assertStringContainsString('₹25,000', $classroomSection);
        $this->assertStringContainsString('₹18,000', $onlineSection);
    }

    public function test_course_code_must_be_unique(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin, 'admin');
        $this->post(route('admin.courses.store'), $this->courseData())
            ->assertRedirect(route('admin.courses.index'));

        $this->from(route('admin.courses.create'))
            ->post(route('admin.courses.store'), $this->courseData(['name' => 'Other Course']))
            ->assertRedirect(route('admin.courses.create'))
            ->assertSessionHasErrors('code');
    }

    public function test_new_course_code_is_generated_and_read_only(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin, 'admin')->get(route('admin.courses.create'))->assertOk();

        $this->assertMatchesRegularExpression('/name="code" value="MV-\d{2}-\d{4}" required maxlength="50" readonly/', $response->getContent());
    }

    public function test_course_requires_a_fee_for_each_selected_delivery_mode(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin, 'admin')
            ->from(route('admin.courses.create'))
            ->post(route('admin.courses.store'), $this->courseData(['online_fee' => null]))
            ->assertRedirect(route('admin.courses.create'))
            ->assertSessionHasErrors('online_fee');

        $this->assertDatabaseMissing('courses', ['code' => 'MV-26-1234']);
    }

    public function test_course_duration_is_limited_to_six_months_through_three_years(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin, 'admin')
            ->from(route('admin.courses.create'))
            ->post(route('admin.courses.store'), $this->courseData(['duration' => '4 Years']))
            ->assertRedirect(route('admin.courses.create'))
            ->assertSessionHasErrors('duration');
    }

    private function courseData(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Demo Biology',
            'code' => 'MV-26-1234',
            'category' => 'NEET',
            'target_class' => 'Class XI',
            'duration' => '1 Year',
            'delivery_mode' => 'Both Offline & Online',
            'description' => 'Biology preparation course.',
            'offline_fee' => 25000,
            'online_fee' => 15000,
            'status' => 'Active',
            'is_published' => '1',
        ], $overrides);
    }

    private function createEnabledCenterUser(): User
    {
        $user = User::factory()->create(['role' => 'center']);

        StudyCenter::create([
            'portal_user_id' => $user->id,
            'name' => 'Course Test Center',
            'code' => 'MV-26-4567',
            'center_type' => 'Franchise Study Center',
            'email' => 'course-center@example.test',
            'address' => '1 Test Road',
            'city' => 'Arambagh',
            'status' => 'Active',
            'is_portal_enabled' => true,
            'contact_person_name' => 'Course Manager',
            'contact_person_phone' => '9876543210',
            'contact_person_designation' => 'Center Manager',
            'contact_person_address' => '2 Test Road',
        ]);

        return $user;
    }
}
