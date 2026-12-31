<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\User;
use App\Models\VisitorCounter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnquirySubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_counter_starts_at_317_and_increments_once_per_session(): void
    {
        $this->assertSame(317, VisitorCounter::main()->total_visits);

        $this->get(route('home'))->assertOk();
        $this->get(route('home'))->assertOk();

        $this->assertSame(318, VisitorCounter::main()->fresh()->total_visits);

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('318');
    }

    public function test_home_and_contact_pages_point_forms_to_submission_routes(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('action="'.route('enquiries.home-popup').'"', false)
            ->assertSee('action="'.route('enquiries.home-bottom').'"', false)
            ->assertSee('name="popup[website]"', false)
            ->assertSee('name="home[website]"', false)
            ->assertSee('img/medivance-qr.webp')
            ->assertSee('name="home[transaction_id]"', false)
            ->assertSee('info@medivanceedu.in')
            ->assertSee('Your Ambition. Your Academic Pathway.')
            ->assertSee('Explore NEET-UG')
            ->assertSee('img/neet-heart.webp')
            ->assertSee('JEE Main & Advanced')
            ->assertSee('img/jee-engineering.webp')
            ->assertDontSee('bi bi-gear-wide-connected', false)
            ->assertSee('CBSE & School Examinations')
            ->assertSee('Olympiad Preparation')
            ->assertSee('href="'.route('terms').'"', false)
            ->assertSee('Terms and Conditions')
            ->assertSee('data-terms-consent', false)
            ->assertSee('data-terms-checkbox', false)
            ->assertSee('id="terms-home-bottom"', false)
            ->assertSee('id="terms-popup"', false)
            ->assertDontSee('name="terms_accepted"', false)
            ->assertSee('+91 62901 97875')
            ->assertDontSee('6290 197 875')
            ->assertSee('8697573049')
            ->assertSee('wa.me/918697573049');

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('action="'.route('enquiries.contact').'"', false)
            ->assertSee('name="contact[website]"', false)
            ->assertSee('img/medivance-qr.webp')
            ->assertSee('name="contact[transaction_id]"', false)
            ->assertSee('data-terms-consent', false)
            ->assertSee('data-terms-checkbox', false)
            ->assertSee('id="terms-contact"', false)
            ->assertSee('wa.me/918697573049');

        $this->get(route('scholarship'))
            ->assertOk()
            ->assertSee('wa.me/918697573049')
            ->assertSee('+91 62901 97875')
            ->assertDontSee('6290 197 875')
            ->assertSee('8697573049');
    }

    public function test_terms_and_conditions_are_available_as_an_html_page(): void
    {
        $this->get(route('terms'))
            ->assertOk()
            ->assertSee('Terms & Conditions')
            ->assertSee('Scholarships & Student Support')
            ->assertSee('Admission, Withdrawal & Refund')
            ->assertSee('The centre will not impose a blanket')
            ->assertSee('Applicable rules')
            ->assertDontSee('application/pdf');
    }

    public function test_home_popup_submission_is_saved_with_its_source(): void
    {
        $this->post(route('enquiries.home-popup'), [
            'popup' => [
                'name' => 'Asha Student',
                'email' => 'asha@example.test',
                'phone' => '9876543210',
                'city' => 'Arambagh',
                'course' => 'NEET',
                'website' => '',
            ],
        ])->assertRedirect(route('home'))
            ->assertSessionHas('enquiry_success_popup');

        $this->assertDatabaseHas('enquiries', [
            'name' => 'Asha Student',
            'email' => 'asha@example.test',
            'phone' => '9876543210',
            'city' => 'Arambagh',
            'course' => 'NEET',
            'source_page' => 'Home',
            'source_form' => 'Admission popup',
        ]);
    }

    public function test_home_bottom_and_contact_forms_save_their_source_and_details(): void
    {
        $this->post(route('enquiries.home-bottom'), [
            'home' => [
                'name' => 'Ravi Student',
                'phone' => '9876543211',
                'course' => 'JEE',
                'current_class' => 'Class 12',
                'transaction_id' => 'TXN-HOME-2026-1234',
                'message' => 'Please call in the evening.',
                'website' => '',
            ],
        ])->assertRedirect(route('home').'#contact');

        $this->post(route('enquiries.contact'), [
            'contact' => [
                'name' => 'Mira Student',
                'parent_name' => 'Mira Parent',
                'phone' => '9876543212',
                'email' => 'mira@example.test',
                'current_class' => 'Class XI',
                'course' => 'NEET-UG',
                'learning_mode' => 'Offline',
                'enquiry_type' => 'New Admission',
                'transaction_id' => 'TXN-2026-1234',
                'message' => 'Please share the batch schedule.',
                'website' => '',
            ],
        ])->assertRedirect(route('contact').'#contact-enquiry-form');

        $this->assertDatabaseHas('enquiries', [
            'name' => 'Ravi Student',
            'current_class' => 'Class 12',
            'transaction_id' => 'TXN-HOME-2026-1234',
            'source_page' => 'Home',
            'source_form' => 'Bottom enquiry form',
        ]);
        $this->assertDatabaseHas('enquiries', [
            'name' => 'Mira Student',
            'parent_name' => 'Mira Parent',
            'learning_mode' => 'Offline',
            'transaction_id' => 'TXN-2026-1234',
            'source_page' => 'Contact',
            'source_form' => 'Contact page form',
        ]);
    }

    public function test_honeypot_submission_is_rejected_without_saving_an_enquiry(): void
    {
        $this->from(route('home'))->post(route('enquiries.home-bottom'), [
            'home' => [
                'name' => 'Bot',
                'phone' => '9876543210',
                'course' => 'NEET',
                'website' => 'https://spam.example.test',
            ],
        ])->assertRedirect(route('home').'#contact')
            ->assertSessionHasErrorsIn('home', 'home.website');

        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_admin_can_view_enquiries_and_their_form_source(): void
    {
        Enquiry::create([
            'name' => 'Admin View Student',
            'phone' => '9876543213',
            'course' => 'Foundation',
            'source_page' => 'Home',
            'source_form' => 'Bottom enquiry form',
            'transaction_id' => 'TXN-ADMIN-1234',
            'message' => 'Send course details.',
        ]);

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.enquiries.index'))
            ->assertOk()
            ->assertSee('Admin View Student')
            ->assertSee('Home · Bottom enquiry form')
            ->assertSee('TXN-ADMIN-1234')
            ->assertSee('Send course details.');

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Admin View Student');
    }
}
