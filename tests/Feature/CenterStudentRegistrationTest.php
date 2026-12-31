<?php

namespace Tests\Feature;

use App\Models\CenterBatch;
use App\Models\CenterExpense;
use App\Models\Course;
use App\Models\Student;
use App\Models\StudentInvoice;
use App\Models\StudentReceipt;
use App\Models\StudyCenter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CenterStudentRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_center_can_register_a_student_and_store_its_documents(): void
    {
        Storage::fake('local');
        [$user, $center, $batch] = $this->createCenter();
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
            'batch_id',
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
            $form->assertSee('name="'.$field.'"', false);
        }
        $form->assertSee('value="Partial Payment"', false)
            ->assertDontSee('value="2 Installments"', false);
        $this->get(route('center.register', ['course' => $course->name]))
            ->assertOk()
            ->assertSee('value="'.$course->id.'" data-course-name="Biology Achiever" required', false);

        $this->from(route('center.register'))
            ->post(route('center.register.store'), $this->studentData($course, $batch) + [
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
        $this->assertSame($batch->id, $student->batch_id);
        $this->assertSame($batch->name, $student->preferred_batch);
        $this->assertSame('MED-'.now()->format('Y').'-0001', $student->student_code);
        $this->assertSame(25000, $student->course_fee);
        $this->assertSame(22000, $student->total_fee);
        $this->assertSame(10000, $student->paid_amount);
        $this->assertSame(12000, $student->balance_amount);
        $this->assertSame('STUDENT-123', $student->student_identifier);
        $this->assertNotSame('STUDENT-123', DB::table('students')->where('id', $student->id)->value('student_identifier'));
        $invoice = $student->invoices()->firstOrFail();
        $this->assertSame('INV-'.now()->format('Y').'-000001', $invoice->invoice_number);
        $this->assertSame(22000, $invoice->total_fee);
        $this->assertSame($batch->id, $invoice->batch_id);
        $receipt = StudentReceipt::firstOrFail();
        $this->assertSame('RCP-'.now()->format('Y').'-000001', $receipt->receipt_number);
        $this->assertSame($student->receipt_code, $receipt->receipt_number);
        $this->assertSame(10000, $receipt->amount);
        $invoiceHtml = view('center.invoice', compact('invoice'))->render();
        $this->assertStringNotContainsString('₹', $invoiceHtml);
        $this->assertStringContainsString('class="currency-icon', $invoiceHtml);
        $this->assertStringContainsString($batch->batch_code, $invoiceHtml);
        $this->assertStringContainsString('href="'.route('terms').'"', $invoiceHtml);
        $this->assertStringNotContainsString('course fee is non-refundable', strtolower($invoiceHtml));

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
            ->assertSee($invoice->invoice_number)
            ->assertSee('Admission Registered')
            ->assertSee('View Payment Receipt');

        $this->get(route('center.students'))
            ->assertOk()
            ->assertSee('Aarav Student')
            ->assertSee($student->student_code)
            ->assertSee('Biology Achiever')
            ->assertSee('Invoice')
            ->assertSee('₹22,000')
            ->assertSee('₹12,000');

        $pdf = $this->get(route('center.invoices.show', $invoice));
        $pdf->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('inline;', $pdf->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
        $this->assertStringContainsString('/Subtype /Image', $pdf->getContent());
    }

    public function test_new_student_gets_a_hashed_one_time_password_and_can_view_account_records(): void
    {
        [$user, , $batch] = $this->createCenter();
        $course = $this->createCourse();

        $this->actingAs($user, 'center')
            ->post(route('center.register.store'), $this->studentData($course, $batch))
            ->assertRedirect(route('center.register'));

        $student = Student::firstOrFail();
        $password = session('generated_student_password');
        $this->assertMatchesRegularExpression('/^\d{6}$/', $password);
        $this->assertTrue(Hash::check($password, $student->password));
        $this->assertNotSame($password, DB::table('students')->where('id', $student->id)->value('password'));

        $this->get(route('center.register'))
            ->assertOk()
            ->assertSee($password)
            ->assertSee($student->student_phone);
        $this->get(route('center.register'))->assertDontSee($password);

        $this->post(route('student.login.submit'), [
            'student_phone' => $student->student_phone,
            'password' => '000000',
        ])->assertSessionHasErrors('student_phone');
        $this->post(route('student.login.submit'), [
            'student_phone' => $student->student_phone,
            'password' => $password,
        ])->assertRedirect(route('student.dashboard'));

        $this->get(route('student.account'))
            ->assertOk()
            ->assertSee($course->name)
            ->assertSee(StudentInvoice::firstOrFail()->invoice_number)
            ->assertSee(StudentReceipt::firstOrFail()->receipt_number)
            ->assertSee('₹12,000');

        $this->get(route('student.invoices.show', StudentInvoice::firstOrFail()))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->get(route('student.receipts.show', StudentReceipt::firstOrFail()))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $duplicatePhoneStudent = $student->replicate();
        $duplicatePhoneStudent->student_code = 'MED-DUPLICATE-001';
        $duplicatePhoneStudent->receipt_code = null;
        $duplicatePhoneStudent->student_identifier = null;
        $duplicatePhoneStudent->student_name = 'Second Student';
        $alternatePassword = $password === '123456' ? '654321' : '123456';
        $duplicatePhoneStudent->password = Hash::make($alternatePassword);
        $duplicatePhoneStudent->save();

        $this->post(route('student.logout'))->assertRedirect(route('home'));
        $this->post(route('student.login.submit'), [
            'student_phone' => $student->student_phone,
            'password' => $alternatePassword,
        ])->assertRedirect(route('student.dashboard'));
        $this->get(route('student.account'))
            ->assertOk()
            ->assertSee('Second Student')
            ->assertDontSee($course->name);
        $this->get(route('student.invoices.show', StudentInvoice::firstOrFail()))->assertNotFound();
        $this->get(route('student.receipts.show', StudentReceipt::firstOrFail()))->assertNotFound();
    }

    public function test_center_can_add_a_second_admission_for_an_existing_student_and_list_both_invoices(): void
    {
        [$user, , $batch] = $this->createCenter();
        $firstCourse = $this->createCourse();
        $secondCourse = $this->createCourse([
            'name' => 'Chemistry Achiever',
            'code' => 'MV-26-1235',
            'offline_fee' => 18000,
        ]);
        $this->actingAs($user, 'center')
            ->post(route('center.register.store'), $this->studentData($firstCourse, $batch))
            ->assertRedirect(route('center.register'));
        $student = Student::firstOrFail();

        $this->get(route('center.admissions.create'))
            ->assertOk()
            ->assertSee('name="student_id"', false)
            ->assertSee($student->student_name)
            ->assertSee('Continue to Course &amp; Admission', false)
            ->assertDontSee('Continue to Course &amp;amp; Admission', false)
            ->assertSee('value="Partial Payment"', false)
            ->assertDontSee('value="2 Installments"', false)
            ->assertDontSee('&#039;Existing student record&#039;', false)
            ->assertDontSee('&#039;On file&#039;', false)
            ->assertDontSee('name="student_name"', false);

        $this->post(route('center.admissions.store'), [
            'student_id' => $student->id,
            'current_class' => 'Class XII',
            'education_board' => 'CBSE',
            'learning_mode' => 'Offline Classroom',
            'selected_course' => $secondCourse->id,
            'batch_id' => $batch->id,
            'discount_amount' => 0,
            'admission_fee' => 1000,
            'payment_plan' => 'Full Payment',
            'paying_now' => 19000,
            'payment_mode' => 'Cash',
            'declaration' => '1',
        ])->assertRedirect(route('center.admissions.create'))
            ->assertSessionHas('status', 'Student admission completed successfully.');

        $this->assertSame(2, StudentInvoice::count());
        $this->assertSame($batch->id, StudentInvoice::latest('id')->firstOrFail()->batch_id);
        $this->assertSame(2, StudentReceipt::count());
        $this->assertSame($secondCourse->id, $student->fresh()->course_id);
        $this->assertSame(41000, $student->fresh()->total_fee);
        $this->assertSame(29000, $student->fresh()->paid_amount);
        $this->assertSame(12000, $student->fresh()->balance_amount);
        $this->get(route('center.students'))
            ->assertOk()
            ->assertSee('Invoices (2)')
            ->assertSee('Invoice History')
            ->assertSee('Biology Achiever')
            ->assertSee('Chemistry Achiever');

        $foreignUser = $this->createCenter([
            'name' => 'Other Center',
            'code' => 'MV-26-3333',
            'email' => 'other-center@example.test',
        ], 'other-portal@example.test')[0];
        $this->actingAs($foreignUser, 'center')
            ->get(route('center.invoices.show', StudentInvoice::latest('id')->firstOrFail()))
            ->assertNotFound();
    }

    public function test_fee_collection_creates_a_receipt_updates_balances_and_lists_receipts(): void
    {
        [$user, , $batch] = $this->createCenter();
        $course = $this->createCourse();
        $this->actingAs($user, 'center')
            ->post(route('center.register.store'), $this->studentData($course, $batch))
            ->assertRedirect(route('center.register'));

        $student = Student::firstOrFail();
        $invoice = StudentInvoice::firstOrFail();
        $initialReceipt = StudentReceipt::firstOrFail();

        $this->actingAs($user, 'center')
            ->get(route('center.payments', ['student_id' => $student->id]))
            ->assertOk()
            ->assertSee('Collect Student Fee')
            ->assertSee($invoice->invoice_number)
            ->assertSee($student->student_name)
            ->assertSee($initialReceipt->receipt_number);

        $this->actingAs($user, 'center')
            ->post(route('center.payments.store'), [
                'invoice_id' => $invoice->id,
                'receipt_date' => now()->toDateString(),
                'fee_head' => 'Course Fee',
                'amount' => 3000,
                'payment_mode' => 'Cash',
                'transaction_reference' => 'CASH-REC-1',
                'remarks' => 'Second installment',
            ])
            ->assertRedirect(route('center.payments'))
            ->assertSessionHas('status', 'Payment recorded and receipt generated successfully.');

        $receipt = StudentReceipt::latest('id')->firstOrFail();
        $this->assertSame(3000, $receipt->amount);
        $this->assertSame('Cash', $receipt->payment_mode);
        $this->assertSame(13000, $invoice->fresh()->paid_amount);
        $this->assertSame(9000, $invoice->fresh()->balance_amount);
        $this->assertSame(13000, $student->fresh()->paid_amount);
        $this->assertSame(9000, $student->fresh()->balance_amount);

        $this->get(route('center.payments'))
            ->assertOk()
            ->assertSee($initialReceipt->receipt_number)
            ->assertSee($receipt->receipt_number)
            ->assertSee('Second installment');

        $pdf = $this->get(route('center.receipts.show', $receipt));
        $pdf->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('inline;', $pdf->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
        $this->assertMatchesRegularExpression('/\/Count\s+1\b/', $pdf->getContent());

        $this->actingAs($user, 'center')
            ->from(route('center.payments'))
            ->post(route('center.payments.store'), [
                'invoice_id' => $invoice->id,
                'receipt_date' => now()->toDateString(),
                'fee_head' => 'Course Fee',
                'amount' => 9001,
                'payment_mode' => 'Cash',
            ])
            ->assertRedirect(route('center.payments'))
            ->assertSessionHasErrors('amount');

        $foreignUser = $this->createCenter([
            'name' => 'Other Center',
            'code' => 'MV-26-3333',
            'email' => 'other-center@example.test',
        ], 'other-portal@example.test')[0];
        $this->actingAs($foreignUser, 'center')
            ->get(route('center.receipts.show', $receipt))
            ->assertNotFound();

        $this->actingAs($foreignUser, 'center')
            ->from(route('center.payments'))
            ->post(route('center.payments.store'), [
                'invoice_id' => $invoice->id,
                'receipt_date' => now()->toDateString(),
                'fee_head' => 'Course Fee',
                'amount' => 100,
                'payment_mode' => 'Cash',
            ])
            ->assertRedirect(route('center.payments'))
            ->assertSessionHasErrors('invoice_id');
    }

    public function test_no_receipt_is_created_for_a_zero_payment(): void
    {
        [$user, , $batch] = $this->createCenter();
        $course = $this->createCourse([
            'offline_fee' => 0,
            'admission_fee' => 0,
        ]);

        $this->actingAs($user, 'center')
            ->post(route('center.register.store'), $this->studentData($course, $batch, [
                'discount_amount' => 0,
                'admission_fee' => 0,
                'payment_plan' => 'Full Payment',
                'paying_now' => 0,
            ]))
            ->assertRedirect(route('center.register'));

        $this->assertSame(0, StudentReceipt::count());
        $this->assertNull(Student::firstOrFail()->receipt_code);
    }

    public function test_center_report_uses_receipts_expenses_and_selected_date_range(): void
    {
        [$user, $center, $batch] = $this->createCenter();
        $course = $this->createCourse();
        $this->actingAs($user, 'center')
            ->post(route('center.register.store'), $this->studentData($course, $batch))
            ->assertRedirect(route('center.register'));

        $receipt = StudentReceipt::firstOrFail();
        $expense = CenterExpense::create([
            'study_center_id' => $center->id,
            'voucher_number' => 'VCH-REPORT-001',
            'title' => 'Current Month Electricity',
            'category' => 'Electricity & Internet',
            'expense_date' => now()->toDateString(),
            'amount' => 1500,
            'payment_mode' => 'Cash',
            'vendor' => 'Local Utility',
        ]);
        CenterExpense::create([
            'study_center_id' => $center->id,
            'voucher_number' => 'VCH-REPORT-OLD',
            'title' => 'Outside Date Range',
            'category' => 'Center Rent',
            'expense_date' => now()->subDay()->toDateString(),
            'amount' => 700,
            'payment_mode' => 'Cash',
        ]);

        $foreignUser = $this->createCenter([
            'name' => 'Private Report Center',
            'code' => 'MV-26-3333',
            'email' => 'private-report@example.test',
        ], 'private-report-portal@example.test')[0];
        CenterExpense::create([
            'study_center_id' => $foreignUser->studyCenter->id,
            'voucher_number' => 'VCH-PRIVATE',
            'title' => 'Private Center Expense',
            'category' => 'Center Rent',
            'expense_date' => now()->toDateString(),
            'amount' => 9900,
            'payment_mode' => 'Cash',
        ]);

        $today = now()->toDateString();
        $this->assertSame($center->id, $user->studyCenter->id);
        $this->assertSame(1500, CenterExpense::where('study_center_id', $center->id)
            ->whereDate('expense_date', $today)
            ->sum('amount'));
        $this->actingAs($user, 'center')
            ->get(route('center.reports', ['date_from' => $today, 'date_to' => $today]))
            ->assertOk()
            ->assertSee('₹10,000')
            ->assertSee('Admission: ₹2,000', false)
            ->assertSee('Course Fee: ₹8,000', false)
            ->assertSee('₹1,500')
            ->assertSee('+₹8,500', false)
            ->assertSee('85.0%')
            ->assertSee($receipt->receipt_number)
            ->assertSee($expense->voucher_number)
            ->assertDontSee('Outside Date Range')
            ->assertDontSee('Private Center Expense')
            ->assertDontSee('Ananya Chatterjee');

        $this->get(route('center.reports', [
            'date_from' => $today,
            'date_to' => $today,
            'type' => 'expense',
        ]))
            ->assertOk()
            ->assertSee($expense->voucher_number)
            ->assertDontSee($receipt->receipt_number);

        $this->get(route('center.reports', [
            'date_from' => $today,
            'date_to' => $today,
            'type' => 'expense',
            'export' => 'csv',
        ]))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8')
            ->assertHeader('content-disposition', 'attachment; filename=center-report-'.$today.'-to-'.$today.'.csv');
    }

    public function test_report_rejects_an_invalid_or_reversed_date_range(): void
    {
        [$user] = $this->createCenter();
        $tomorrow = now()->addDay()->toDateString();

        $this->actingAs($user, 'center')
            ->get(route('center.reports', ['date_from' => $tomorrow, 'date_to' => now()->toDateString()]))
            ->assertRedirect(route('center.reports'))
            ->assertSessionHasErrors(['date_from', 'date_to']);
    }

    public function test_registration_rejects_a_course_that_does_not_support_the_selected_mode(): void
    {
        [$user, , $batch] = $this->createCenter();
        $course = $this->createCourse([
            'delivery_mode' => 'Online Live Only',
            'offline_fee' => null,
            'online_fee' => 15000,
        ]);

        $response = $this->actingAs($user, 'center')
            ->from(route('center.register'))
            ->post(route('center.register.store'), $this->studentData($course, $batch))
            ->assertRedirect(route('center.register'))
            ->assertSessionHasErrors('selected_course');

        $response->assertSessionHas('_old_input.student_name', 'Aarav Student');
        $this->assertNull(session('_old_input.student_identifier'));
        $this->assertSame(0, Student::count());
    }

    public function test_registration_rejects_inactive_or_mode_incompatible_batches(): void
    {
        [$user, , $batch] = $this->createCenter();
        $course = $this->createCourse();

        foreach ([
            ['status' => 'Inactive', 'delivery_mode' => 'Both'],
            ['status' => 'Active', 'delivery_mode' => 'Online'],
        ] as $changes) {
            $batch->update($changes);
            $this->actingAs($user, 'center')
                ->from(route('center.register'))
                ->post(route('center.register.store'), $this->studentData($course, $batch))
                ->assertRedirect(route('center.register'))
                ->assertSessionHasErrors('batch_id');
        }

        $this->assertSame(0, Student::count());
        $this->assertSame(0, StudentInvoice::count());
    }

    public function test_registration_rejects_a_payment_above_the_calculated_net_fee(): void
    {
        [$user, , $batch] = $this->createCenter();
        $course = $this->createCourse();

        $this->actingAs($user, 'center')
            ->from(route('center.register'))
            ->post(route('center.register.store'), $this->studentData($course, $batch, ['paying_now' => 23000]))
            ->assertRedirect(route('center.register'))
            ->assertSessionHasErrors('paying_now');

        $this->assertSame(0, Student::count());
    }

    public function test_full_payment_must_equal_the_total_and_partial_payment_must_be_less_than_it(): void
    {
        [$user, , $batch] = $this->createCenter();
        $course = $this->createCourse();
        $form = $this->studentData($course, $batch);

        foreach ([
            ['payment_plan' => 'Full Payment', 'paying_now' => 10000],
            ['payment_plan' => 'Partial Payment', 'paying_now' => 0],
            ['payment_plan' => 'Partial Payment', 'paying_now' => 22000],
        ] as $payment) {
            $this->actingAs($user, 'center')
                ->from(route('center.register'))
                ->post(route('center.register.store'), array_replace($form, $payment))
                ->assertRedirect(route('center.register'))
                ->assertSessionHasErrors('paying_now');
        }

        $this->assertSame(0, Student::count());
    }

    public function test_full_payment_accepts_the_calculated_total(): void
    {
        [$user, , $batch] = $this->createCenter();
        $course = $this->createCourse();

        $this->actingAs($user, 'center')
            ->post(route('center.register.store'), $this->studentData($course, $batch, [
                'payment_plan' => 'Full Payment',
                'paying_now' => 22000,
            ]))
            ->assertRedirect(route('center.register'));

        $invoice = StudentInvoice::firstOrFail();
        $this->assertSame(22000, $invoice->paid_amount);
        $this->assertSame(0, $invoice->balance_amount);
    }

    public function test_student_directory_only_shows_students_for_the_signed_in_center(): void
    {
        [$firstUser] = $this->createCenter();
        [$secondUser, , $secondBatch] = $this->createCenter([
            'name' => 'Second Test Center',
            'code' => 'MV-26-2222',
            'email' => 'second-center@example.test',
        ], 'second-portal@example.test');
        $course = $this->createCourse();

        $this->actingAs($secondUser, 'center')
            ->post(route('center.register.store'), $this->studentData($course, $secondBatch, [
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

        $batch = CenterBatch::create([
            'study_center_id' => $center->id,
            'batch_code' => 'MB-BT-26-001',
            'name' => 'Morning Batch',
            'start_time' => '07:30',
            'end_time' => '10:30',
            'delivery_mode' => 'Both',
            'status' => 'Active',
        ]);

        return [$user, $center, $batch];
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

    private function studentData(Course $course, CenterBatch $batch, array $overrides = []): array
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
            'batch_id' => $batch->id,
            'discount_amount' => 5000,
            'admission_fee' => 2000,
            'payment_plan' => 'Partial Payment',
            'paying_now' => 10000,
            'payment_mode' => 'UPI / QR',
            'transaction_reference' => 'UPI-TEST-123',
            'payment_remarks' => 'First installment',
            'declaration' => '1',
        ], $overrides);
    }
}
