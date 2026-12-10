<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEnquiryFilterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'admin']), 'admin');
    }

    public function test_admin_can_filter_enquiries_by_source_date_range_and_search(): void
    {
        $this->createEnquiry(
            'Needle Student',
            'Admission popup',
            '2026-03-10 23:59:00'
        );
        $this->createEnquiry(
            'Needle Before Date',
            'Admission popup',
            '2026-03-09 23:59:00'
        );
        $this->createEnquiry(
            'Needle After Date',
            'Admission popup',
            '2026-03-11 00:01:00'
        );
        $this->createEnquiry(
            'Needle Other Source',
            'Contact page form',
            '2026-03-10 12:00:00'
        );

        $this->get(route('admin.enquiries.index', [
            'search' => 'Needle',
            'source_form' => 'Admission popup',
            'date_from' => '2026-03-10',
            'date_to' => '2026-03-10',
        ]))
            ->assertOk()
            ->assertSee('Needle Student')
            ->assertDontSee('Needle Before Date')
            ->assertDontSee('Needle After Date')
            ->assertDontSee('Needle Other Source');
    }

    public function test_end_date_cannot_be_before_start_date(): void
    {
        $this->from(route('admin.enquiries.index'))
            ->get(route('admin.enquiries.index', [
                'date_from' => '2026-03-11',
                'date_to' => '2026-03-10',
            ]))
            ->assertRedirect(route('admin.enquiries.index'))
            ->assertSessionHasErrors('date_to');
    }

    private function createEnquiry(string $name, string $sourceForm, string $createdAt): void
    {
        $timestamp = Carbon::parse($createdAt);

        $enquiry = Enquiry::create([
            'name' => $name,
            'phone' => '9876543210',
            'course' => 'NEET',
            'source_page' => $sourceForm === 'Contact page form' ? 'Contact' : 'Home',
            'source_form' => $sourceForm,
        ]);

        $enquiry->created_at = $timestamp;
        $enquiry->save();
    }
}
