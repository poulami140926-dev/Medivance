<?php

namespace Tests\Feature;

use App\Models\CenterExpense;
use App\Models\StudyCenter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CenterExpenseTest extends TestCase
{
    use RefreshDatabase;

    public function test_center_can_save_an_expense_with_a_private_attachment_and_dynamic_totals(): void
    {
        Storage::fake('local');
        [$user, $center] = $this->createCenter();

        $form = $this->actingAs($user, 'center')->get(route('center.expenses'))->assertOk();
        foreach ([
            'title',
            'category',
            'expense_date',
            'amount',
            'payment_mode',
            'vendor',
            'bill_number',
            'attachment',
            'remarks',
        ] as $field) {
            $form->assertSee('name="' . $field . '"', false);
        }

        $this->from(route('center.expenses'))
            ->post(route('center.expenses.store'), [
                'title' => 'Monthly Electricity Bill',
                'category' => 'Electricity & Internet',
                'expense_date' => now()->toDateString(),
                'amount' => 4900,
                'payment_mode' => 'Bank Transfer / NEFT',
                'vendor' => 'WBSEDCL',
                'bill_number' => 'WB-DEC-4900',
                'attachment' => UploadedFile::fake()->create('electricity.pdf', 100, 'application/pdf'),
                'remarks' => 'December electricity bill',
            ])
            ->assertRedirect(route('center.expenses'))
            ->assertSessionHas('status', 'Expense saved successfully.');

        $expense = CenterExpense::firstOrFail();
        $this->assertSame($center->id, $expense->study_center_id);
        $this->assertSame('VCH-' . now()->format('Y') . '-0001', $expense->voucher_number);
        $this->assertSame('WB-DEC-4900', $expense->bill_number);
        $this->assertSame(4900, $expense->amount);
        Storage::disk('local')->assertExists($expense->attachment_path);

        $this->get(route('center.expenses'))
            ->assertOk()
            ->assertSee('Monthly Electricity Bill')
            ->assertSee('WBSEDCL')
            ->assertSee('WB-DEC-4900')
            ->assertSee('₹4,900')
            ->assertSee('₹4,900')
            ->assertSee('Electricity & Internet');
    }

    public function test_center_cannot_view_expenses_belonging_to_another_center(): void
    {
        [$firstUser] = $this->createCenter();
        [$secondUser, $secondCenter] = $this->createCenter([
            'name' => 'Another Expense Center',
            'code' => 'MV-26-2222',
            'email' => 'another-center@example.test',
        ], 'another-portal@example.test');

        CenterExpense::create([
            'study_center_id' => $secondCenter->id,
            'voucher_number' => 'VCH-2026-0001',
            'title' => 'Private Center Expense',
            'category' => 'Center Rent',
            'expense_date' => now()->toDateString(),
            'amount' => 12345,
            'payment_mode' => 'Cash',
        ]);

        $this->actingAs($firstUser, 'center')
            ->get(route('center.expenses'))
            ->assertOk()
            ->assertDontSee('Private Center Expense')
            ->assertSee('₹0');
    }

    public function test_expense_validation_rejects_unknown_categories_and_future_dates(): void
    {
        [$user] = $this->createCenter();

        $this->actingAs($user, 'center')
            ->from(route('center.expenses'))
            ->post(route('center.expenses.store'), [
                'title' => 'Invalid Expense',
                'category' => 'Unapproved Category',
                'expense_date' => now()->addDay()->toDateString(),
                'amount' => 100,
                'payment_mode' => 'Cash',
            ])
            ->assertRedirect(route('center.expenses'))
            ->assertSessionHasErrors(['category', 'expense_date']);

        $this->assertSame(0, CenterExpense::count());
    }

    private function createCenter(array $centerOverrides = [], string $portalEmail = 'expense-center@example.test'): array
    {
        $user = User::factory()->create([
            'role' => 'center',
            'email' => $portalEmail,
        ]);

        $center = StudyCenter::create(array_replace([
            'portal_user_id' => $user->id,
            'name' => 'Expense Test Center',
            'code' => 'MV-26-1111',
            'center_type' => 'Franchise Study Center',
            'email' => 'expense@example.test',
            'address' => '1 Test Road',
            'city' => 'Arambagh',
            'status' => 'Active',
            'is_portal_enabled' => true,
            'contact_person_name' => 'Center Manager',
            'contact_person_phone' => '9876543210',
            'contact_person_designation' => 'Center Manager',
            'contact_person_address' => '2 Test Road',
        ], $centerOverrides));

        return [$user, $center];
    }
}
