<?php

namespace Tests\Feature;

use App\Models\CenterBatch;
use App\Models\Course;
use App\Models\Student;
use App\Models\StudyCenter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_student_portal_pages(): void
    {
        foreach ([
            route('student.dashboard'),
            route('student.exam'),
            route('student.results'),
            route('student.profile'),
            route('student.settings'),
            route('student.account'),
        ] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }

        $this->post(route('student.settings.password'), [
            'current_password' => '123456',
            'password' => '654321',
            'password_confirmation' => '654321',
        ])->assertRedirect(route('login'));
    }

    public function test_student_can_log_in_and_browse_all_portal_pages(): void
    {
        $student = $this->createStudent();

        $this->get(route('login'))->assertOk();

        $this->post(route('student.login.submit'), [
            'student_phone' => $student->student_phone,
            'password' => '123456',
        ])->assertRedirect(route('student.dashboard'));

        $this->get(route('login'))->assertRedirect(route('student.dashboard'));

        $this->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Aman')
            ->assertSee('Aman Verma');

        $this->get(route('student.exam'))
            ->assertOk()
            ->assertSee('NEET Mock Test - 01')
            ->assertSee('Question 1 of 10');

        $this->get(route('student.exam', ['subject' => 'physics']))
            ->assertOk()
            ->assertSee('Physics Practice Test')
            ->assertSee('What is the SI unit of force?');

        $this->get(route('student.results'))
            ->assertOk()
            ->assertSee('My Results')
            ->assertSee('Recent Test Results');

        $this->get(route('student.profile'))
            ->assertOk()
            ->assertSee('Aman Verma')
            ->assertSee($student->student_code)
            ->assertSee($student->student_phone);

        $this->get(route('student.settings'))
            ->assertOk()
            ->assertSee('Change Password')
            ->assertSee('6-digit');

        $this->get(route('student.account'))
            ->assertOk()
            ->assertSee('Courses, Invoices &amp; Receipts', false);
    }

    public function test_student_can_update_six_digit_login_password(): void
    {
        $student = $this->createStudent();

        $this->actingAs($student, 'student');

        $this->from(route('student.settings'))
            ->post(route('student.settings.password'), [
                'current_password' => '000000',
                'password' => '654321',
                'password_confirmation' => '654321',
            ])
            ->assertRedirect(route('student.settings'))
            ->assertSessionHasErrors('current_password');

        $this->from(route('student.settings'))
            ->post(route('student.settings.password'), [
                'current_password' => '123456',
                'password' => 'abcdef',
                'password_confirmation' => 'abcdef',
            ])
            ->assertRedirect(route('student.settings'))
            ->assertSessionHasErrors('password');

        $this->from(route('student.settings'))
            ->post(route('student.settings.password'), [
                'current_password' => '123456',
                'password' => '654321',
                'password_confirmation' => '654321',
            ])
            ->assertRedirect(route('student.settings'))
            ->assertSessionHas('status', 'Your login password has been updated.');

        $this->post(route('student.logout'))->assertRedirect(route('home'));
        $this->assertGuest('student');

        $this->post(route('student.login.submit'), [
            'student_phone' => $student->student_phone,
            'password' => '123456',
        ])->assertSessionHasErrors('student_phone');

        $this->post(route('student.login.submit'), [
            'student_phone' => $student->student_phone,
            'password' => '654321',
        ])->assertRedirect(route('student.dashboard'));
    }

    private function createStudent(): Student
    {
        $centerUser = User::factory()->create([
            'role' => 'center',
            'email' => 'portal-center@example.test',
            'password' => 'portal-password',
        ]);

        $center = StudyCenter::create([
            'portal_user_id' => $centerUser->id,
            'name' => 'Portal Test Center',
            'code' => 'MV-26-7777',
            'center_type' => 'Franchise Study Center',
            'email' => 'portal-test-center@example.test',
            'address' => '10 Main Road',
            'city' => 'Arambagh',
            'status' => 'Active',
            'is_portal_enabled' => true,
            'contact_person_name' => 'Center Head',
            'contact_person_phone' => '9876543211',
            'contact_person_designation' => 'Manager',
            'contact_person_address' => '10 Main Road',
        ]);

        $course = Course::create([
            'name' => 'NEET Target',
            'code' => 'MV-PORTAL-01',
            'category' => 'NEET',
            'target_class' => 'Class XII',
            'duration' => '1 Year',
            'delivery_mode' => 'Both Offline & Online',
            'offline_fee' => 20000,
            'online_fee' => 15000,
            'admission_fee' => 2000,
            'status' => 'Active',
            'is_published' => true,
        ]);

        $batch = CenterBatch::create([
            'study_center_id' => $center->id,
            'batch_code' => 'MB-PT-26-001',
            'name' => 'Morning Batch',
            'start_time' => '07:30',
            'end_time' => '10:30',
            'delivery_mode' => 'Both',
            'status' => 'Active',
        ]);

        return Student::create([
            'study_center_id' => $center->id,
            'course_id' => $course->id,
            'batch_id' => $batch->id,
            'password' => '123456',
            'student_code' => 'MED-PORTAL-001',
            'student_name' => 'Aman Verma',
            'date_of_birth' => '2007-08-15',
            'gender' => 'Male',
            'student_phone' => '9876543210',
            'whatsapp_phone' => '9876543210',
            'email' => 'aman@example.test',
            'guardian_name' => 'Parent Verma',
            'guardian_phone' => '9876543299',
            'guardian_relationship' => 'Father',
            'street_address' => '12 Park Street',
            'city' => 'Kolkata',
            'district_state' => 'West Bengal',
            'pin_code' => '700016',
            'current_class' => 'Class 12',
            'education_board' => 'CBSE',
            'school_name' => 'ABC Higher Secondary School',
            'admission_date' => now()->toDateString(),
            'learning_mode' => 'Offline Classroom',
            'course_name' => $course->name,
            'course_category' => $course->category,
            'preferred_batch' => $batch->name,
            'discount_amount' => 0,
            'course_fee' => 20000,
            'admission_fee' => 2000,
            'total_fee' => 22000,
            'payment_plan' => 'Full Payment',
            'paid_amount' => 22000,
            'balance_amount' => 0,
            'payment_mode' => 'UPI / QR',
        ]);
    }
}
