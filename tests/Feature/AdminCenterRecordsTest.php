<?php

namespace Tests\Feature;

use App\Models\CenterExpense;
use App\Models\Course;
use App\Models\Student;
use App\Models\StudentInvoice;
use App\Models\StudentReceipt;
use App\Models\StudyCenter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCenterRecordsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_browse_center_admissions_students_finance_and_receipts(): void
    {
        [$firstCenter, $firstStudent, $firstInvoice, $firstReceipt] = $this->createCenterRecords(
            'Arambagh Center',
            'MV-26-1111',
            'arambagh@example.test',
            'Aarav Report Student',
            'MED-2026-0001',
            'INV-2026-000001',
            'RCP-2026-000001',
            3000,
            500,
        );
        [$secondCenter, $secondStudent] = $this->createCenterRecords(
            'Burdwan Center',
            'MV-26-2222',
            'burdwan@example.test',
            'Mira Other Student',
            'MED-2026-0002',
            'INV-2026-000002',
            'RCP-2026-000002',
            4000,
            1200,
        );
        $admin = User::factory()->create(['role' => 'admin']);

        $this->get(route('admin.students.index'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeInOrder([
                'Total Students',
                '>2</h3>',
                'Total Centers',
                '>2</h3>',
                'Total Courses',
                '>2</h3>',
                'Total Enquiries',
                '>0</h3>',
            ], false)
            ->assertSee($firstStudent->student_name)
            ->assertSee($secondCenter->name)
            ->assertDontSee('Scholarship Applications')
            ->assertDontSee('Priya Banerjee');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.admissions.index'))
            ->assertOk()
            ->assertSee($firstStudent->student_name)
            ->assertSee($secondStudent->student_name)
            ->assertSee($firstCenter->name)
            ->assertSee($secondCenter->name)
            ->assertSee($firstInvoice->invoice_number);

        $this->get(route('admin.students.index', ['center_id' => $firstCenter->id]))
            ->assertOk()
            ->assertSee($firstStudent->student_name)
            ->assertSee($firstCenter->name)
            ->assertDontSee($secondStudent->student_name);

        $this->get(route('admin.expenses.index'))
            ->assertOk()
            ->assertSee('Electricity & Internet')
            ->assertSee($firstCenter->name)
            ->assertSee($secondCenter->name);

        $this->get(route('admin.receipts.index'))
            ->assertOk()
            ->assertSee($firstReceipt->receipt_number)
            ->assertSee($secondCenter->name)
            ->assertSee($secondStudent->student_name);

        $this->get(route('admin.reports', [
            'date_from' => now()->toDateString(),
            'date_to' => now()->toDateString(),
        ]))
            ->assertOk()
            ->assertSee($firstCenter->name)
            ->assertSee($secondCenter->name)
            ->assertSee($firstReceipt->receipt_number)
            ->assertSee('₹7,000')
            ->assertSee('₹1,700');

        $this->get(route('admin.reports', [
            'center_id' => $firstCenter->id,
            'date_from' => now()->toDateString(),
            'date_to' => now()->toDateString(),
        ]))
            ->assertOk()
            ->assertSee($firstStudent->student_name)
            ->assertDontSee($secondStudent->student_name)
            ->assertSee('₹3,000')
            ->assertSee('₹500');

        $receiptPdf = $this->get(route('admin.receipts.show', $firstReceipt));
        $receiptPdf->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $receiptPdf->getContent());

        $invoicePdf = $this->get(route('admin.invoices.show', $firstInvoice));
        $invoicePdf->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $invoicePdf->getContent());
    }

    private function createCenterRecords(
        string $centerName,
        string $centerCode,
        string $email,
        string $studentName,
        string $studentCode,
        string $invoiceNumber,
        string $receiptNumber,
        int $paid,
        int $expenseAmount,
    ): array {
        $portalUser = User::factory()->create([
            'role' => 'center',
            'email' => 'portal-'.$email,
        ]);
        $center = StudyCenter::create([
            'portal_user_id' => $portalUser->id,
            'name' => $centerName,
            'code' => $centerCode,
            'center_type' => 'Franchise Study Center',
            'email' => $email,
            'address' => '1 Test Road',
            'city' => 'Arambagh',
            'status' => 'Active',
            'is_portal_enabled' => true,
            'contact_person_name' => 'Center Manager',
            'contact_person_phone' => '9876500000',
            'contact_person_designation' => 'Center Manager',
            'contact_person_address' => '2 Test Road',
        ]);
        $course = Course::create([
            'name' => 'Biology Achiever',
            'code' => 'COURSE-'.$centerCode,
            'category' => 'NEET',
            'target_class' => 'Class XI',
            'duration' => '1 Year',
            'delivery_mode' => 'Both Offline & Online',
            'offline_fee' => 10000,
            'online_fee' => 8000,
            'admission_fee' => 1000,
            'status' => 'Active',
            'is_published' => true,
        ]);
        $student = Student::create([
            'study_center_id' => $center->id,
            'course_id' => $course->id,
            'student_code' => $studentCode,
            'student_name' => $studentName,
            'date_of_birth' => '2010-03-15',
            'gender' => 'Female',
            'student_phone' => '9876543210',
            'guardian_name' => 'Parent Name',
            'guardian_phone' => '9876543212',
            'current_class' => 'Class XI',
            'learning_mode' => 'Offline Classroom',
            'course_name' => $course->name,
            'course_category' => $course->category,
            'preferred_batch' => 'Morning Batch',
            'course_fee' => 10000,
            'admission_fee' => 1000,
            'total_fee' => 11000,
            'payment_plan' => 'Partial Payment',
            'paid_amount' => $paid,
            'balance_amount' => 11000 - $paid,
            'payment_mode' => 'Cash',
        ]);
        $invoice = StudentInvoice::create([
            'study_center_id' => $center->id,
            'student_id' => $student->id,
            'course_id' => $course->id,
            'invoice_number' => $invoiceNumber,
            'invoice_date' => now()->toDateString(),
            'course_name' => $course->name,
            'course_category' => $course->category,
            'learning_mode' => 'Offline Classroom',
            'preferred_batch' => 'Morning Batch',
            'course_fee' => 10000,
            'admission_fee' => 1000,
            'discount_amount' => 0,
            'total_fee' => 11000,
            'payment_plan' => 'Partial Payment',
            'paid_amount' => $paid,
            'balance_amount' => 11000 - $paid,
            'payment_mode' => 'Cash',
        ]);
        $receipt = StudentReceipt::create([
            'study_center_id' => $center->id,
            'student_id' => $student->id,
            'student_invoice_id' => $invoice->id,
            'receipt_number' => $receiptNumber,
            'receipt_date' => now()->toDateString(),
            'fee_head' => 'Course Fee',
            'amount' => $paid,
            'payment_mode' => 'Cash',
        ]);
        CenterExpense::create([
            'study_center_id' => $center->id,
            'voucher_number' => 'VCH-'.$centerCode,
            'title' => 'Electricity Bill',
            'category' => 'Electricity & Internet',
            'expense_date' => now()->toDateString(),
            'amount' => $expenseAmount,
            'payment_mode' => 'Cash',
            'vendor' => 'Electricity Board',
        ]);

        return [$center, $student, $invoice, $receipt];
    }
}
