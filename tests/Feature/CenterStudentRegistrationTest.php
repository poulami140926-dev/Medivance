<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\StudyCenter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CenterStudentRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_center_can_register_a_student_and_store_its_documents(): void
    {
        Storage::fake('local');
        [$user, $center] = $this->createCenter();
        $course = $this->createCourse();

        $form = $this->actingAs($user, 'center')->get(route('center.register'))->assertOk();
        foreach ([
            'student_name',
            'date_of_birth',
            'gender',
            'student_phone',
            'whatsapp_phone',
            'email',
            'student_identifier',
            'guardian_name',
            'guardian_phone',
            'guardian_relationship',
            'street_address',
            'city',
            'district_state',
            'pin_code',
            'current_class',
            'education_board',
            'last_exam_marks',
            'school_name',
            'admission_date',
            'learning_mode',
            'selected_course',
            'preferred_batch',
            'discount_amount',
            'student_photo',
            'aadhaar_document',
            'marksheet_document',
            'signature_document',
            'admission_fee',
            'payment_plan',
            'paying_now',
            'payment_mode',
            'transaction_reference',
            'payment_remarks',
            'declaration',
        ] as $field) {
            $form->assertSee('name="' . $field . '"', false);
        }
        $this->get(route('center.register', ['course' => $course->name]))
            ->assertOk()
            ->assertSee('value="' . $course->id . '" data-course-name="Biology Achiever" required', false);

        $this->from(route('center.register'))
            ->post(route('center.register.store'), $this->studentData($course) + [
                'course_fee' => 1,
                'total_fee' => 1,
                'student_photo' => UploadedFile::fake()->image('student.jpg'),
                'aadhaar_document' => UploadedFile::fake()->create('aadhaar.pdf', 100, 'application/pdf'),
                'marksheet_document' => UploadedFile::fake()->image('marksheet.png'),
                'signature_document' => UploadedFile::fake()->image('signature.png'),
            ])
            ->assertRedirect(route('center.register'))
            ->assertSessionHas('status', 'Student registration completed successfully.');

        $student = Student::where('student_phone', '9876543210')->firstOrFail();
        $this->assertSame($center->id, $student->study_center_id);
        $this->assertSame($course->id, $student->course_id);
        $this->assertSame('MED-' . now()->format('Y') . '-0001', $student->student_code);
        $this->assertSame('RCP-' . now()->format('Y') . '-0001', $student->receipt_code);
        $this->assertSame(25000, $student->course_fee);
        $this->assertSame(22000, $student->total_fee);
        $this->assertSame(10000, $student->paid_amount);
        $this->assertSame(12000, $student->balance_amount);
        $this->assertSame('STUDENT-123', $student->student_identifier);
        $this->assertNotSame('STUDENT-123', DB::table('students')->where('id', $student->id)->value('student_identifier'));

        foreach ([
            $student->photo_path,
            $student->aadhaar_document_path,
            $student->marksheet_path,
            $student->signature_path,
        ] as $path) {
            Storage::disk('local')->assertExists($path);
        }

        $this->get(route('center.register'))
            ->assertOk()
            ->assertSee($student->student_code)
            ->assertSee($student->receipt_code)
            ->assertSee('Admission Registered');

        $this->get(route('center.students'))
            ->assertOk()
            ->assertSee('Aarav Student')
            ->assertSee($student->student_code)
            ->assertSee('Biology Achiever')
            ->assertSee('₹22,000')
            ->assertSee('₹12,000');
    }

    public function test_registration_rejects_a_course_that_does_not_support_the_selected_mode(): void
    {
        [$user] = $this->createCenter();
        $course = $this->createCourse([
            'delivery_mode' => 'Online Live Only',
            'offline_fee' => null,
            'online_fee' => 15000,
        ]);

        $response = $this->actingAs($user, 'center')
            ->from(route('center.register'))
            ->post(route('center.register.store'), $this->studentData($course))
            ->assertRedirect(route('center.register'))
            ->assertSessionHasErrors('selected_course');

        $response->assertSessionHas('_old_input.student_name', 'Aarav Student');
        $this->assertNull(session('_old_input.student_identifier'));
        $this->assertSame(0, Student::count());
    }

    public function test_registration_rejects_a_payment_above_the_calculated_net_fee(): void
    {
        [$user] = $this->createCenter();
        $course = $this->createCourse();

        $this->actingAs($user, 'center')
            ->from(route('center.register'))
            ->post(route('center.register.store'), $this->studentData($course, ['paying_now' => 23000]))
            ->assertRedirect(route('center.register'))
            ->assertSessionHasErrors('paying_now');

        $this->assertSame(0, Student::count());
    }

    public function test_student_directory_only_shows_students_for_the_signed_in_center(): void
    {
        [$firstUser] = $this->createCenter();
        [$secondUser] = $this->createCenter([
            'name' => 'Second Test Center',
            'code' => 'MV-26-2222',
            'email' => 'second-center@example.test',
        ], 'second-portal@example.test');
        $course = $this->createCourse();

        $this->actingAs($secondUser, 'center')
            ->post(route('center.register.store'), $this->studentData($course, [
                'student_name' => 'Private Center Student',
                'student_phone' => '9876543211',
            ]))
            ->assertRedirect(route('center.register'));

        $this->actingAs($firstUser, 'center')
            ->get(route('center.students'))
            ->assertOk()
            ->assertDontSee('Private Center Student');
    }

    private function createCenter(array $centerOverrides = [], string $portalEmail = 'portal@example.test'): array
    {
        $user = User::factory()->create([
            'role' => 'center',
            'email' => $portalEmail,
        ]);

        $center = StudyCenter::create(array_replace([
            'portal_user_id' => $user->id,
            'name' => 'Student Test Center',
            'code' => 'MV-26-1111',
            'center_type' => 'Franchise Study Center',
            'email' => 'student-center@example.test',
            'address' => '1 Test Road',
            'city' => 'Arambagh',
            'status' => 'Active',
            'is_portal_enabled' => true,
            'contact_person_name' => 'Center Manager',
            'contact_person_phone' => '9876500000',
            'contact_person_designation' => 'Center Manager',
            'contact_person_address' => '2 Test Road',
        ], $centerOverrides));

        return [$user, $center];
    }

    private function createCourse(array $overrides = []): Course
    {
        return Course::create(array_replace([
            'name' => 'Biology Achiever',
            'code' => 'MV-26-1234',
            'category' => 'NEET',
            'target_class' => 'Class XI',
            'duration' => '1 Year',
            'delivery_mode' => 'Both Offline & Online',
            'offline_fee' => 25000,
            'online_fee' => 15000,
            'admission_fee' => 2000,
            'status' => 'Active',
            'is_published' => true,
        ], $overrides));
    }

    private function studentData(Course $course, array $overrides = []): array
    {
        return array_replace([
            'student_name' => 'Aarav Student',
            'date_of_birth' => '2010-03-15',
            'gender' => 'Male',
            'student_phone' => '9876543210',
            'whatsapp_phone' => '9876543210',
            'email' => 'student@example.test',
            'student_identifier' => 'STUDENT-123',
            'guardian_name' => 'Parent Student',
            'guardian_phone' => '9876543212',
            'guardian_relationship' => 'Father',
            'street_address' => '3 Student Road',
            'city' => 'Arambagh',
            'district_state' => 'Hooghly, West Bengal',
            'pin_code' => '712601',
            'current_class' => 'Class XI',
            'education_board' => 'WBCHSE / WBBSE',
            'last_exam_marks' => '88.5%',
            'school_name' => 'Arambagh High School',
            'admission_date' => now()->toDateString(),
            'learning_mode' => 'Offline Classroom',
            'selected_course' => $course->id,
            'preferred_batch' => 'Morning Batch (07:30 AM – 10:30 AM)',
            'discount_amount' => 5000,
            'admission_fee' => 2000,
            'payment_plan' => '2 Installments',
            'paying_now' => 10000,
            'payment_mode' => 'UPI / QR',
            'transaction_reference' => 'UPI-TEST-123',
            'payment_remarks' => 'First installment',
            'declaration' => '1',
        ], $overrides);
    }
}
