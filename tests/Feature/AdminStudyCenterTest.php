<?php

namespace Tests\Feature;

use App\Models\StudyCenter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminStudyCenterTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_update_a_center_without_changing_its_form_fields(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin, 'admin');

        $form = $this->get(route('admin.centers.create'))->assertOk();
        $this->assertMatchesRegularExpression(
            '/name="center_code" type="text" value="MV-\d{2}-\d{4}" required readonly/',
            $form->getContent()
        );
        foreach ([
            'center_name',
            'center_code',
            'email',
            'center_phone',
            'address',
            'city',
            'state',
            'pin_code',
            'center_type',
            'status',
            'cp_name',
            'cp_phone',
            'cp_email',
            'cp_designation',
            'cp_address',
            'login_email',
            'password',
            'password_confirmation',
            'portal_enabled',
        ] as $field) {
            $form->assertSee('name="' . $field . '"', false);
        }

        $this->post(route('admin.centers.store'), $this->centerData())
            ->assertRedirect(route('admin.centers.index'));

        $center = StudyCenter::where('code', 'MV-26-1234')->firstOrFail();
        $portalUser = User::findOrFail($center->portal_user_id);

        $this->assertSame('center', $portalUser->role);
        $this->assertSame('portal.arambagh@example.test', $portalUser->email);
        $this->assertTrue(Hash::check('center-password-123', $portalUser->password));
        $this->assertSame('9876543210', $center->contact_person_phone);

        $this->get(route('admin.centers.index'))
            ->assertOk()
            ->assertSee('Medivance Arambagh Center')
            ->assertSee('MV-26-1234')
            ->assertSee('Ananya Manager');

        $this->get(route('admin.centers.edit', $center))
            ->assertOk()
            ->assertSee('Edit Study Center')
            ->assertSee('Ananya Manager')
            ->assertSee('portal.arambagh@example.test');

        $this->put(route('admin.centers.update', $center), $this->centerData([
            'center_name' => 'Medivance Arambagh Main Center',
            'center_code' => 'MV-26-9999',
            'status' => 'Pending Setup',
            'portal_enabled' => '0',
            'password' => '',
            'password_confirmation' => '',
        ]))->assertRedirect(route('admin.centers.index'));

        $this->assertDatabaseHas('study_centers', [
            'id' => $center->id,
            'name' => 'Medivance Arambagh Main Center',
            'code' => 'MV-26-1234',
            'status' => 'Pending Setup',
            'is_portal_enabled' => 0,
        ]);
        $this->assertTrue(Hash::check('center-password-123', $portalUser->fresh()->password));
    }

    public function test_center_code_and_login_email_must_be_unique(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin, 'admin');
        $this->post(route('admin.centers.store'), $this->centerData())
            ->assertRedirect(route('admin.centers.index'));

        $this->from(route('admin.centers.create'))
            ->post(route('admin.centers.store'), $this->centerData([
                'center_name' => 'Another Center',
                'email' => 'another@example.test',
                'login_email' => 'another-login@example.test',
            ]))
            ->assertRedirect(route('admin.centers.create'))
            ->assertSessionHasErrors('center_code');

        $this->from(route('admin.centers.create'))
            ->post(route('admin.centers.store'), $this->centerData([
                'center_name' => 'A Third Center',
                'center_code' => 'MV-26-1235',
                'email' => 'third-center@example.test',
            ]))
            ->assertRedirect(route('admin.centers.create'))
            ->assertSessionHasErrors('login_email');

        $this->assertSame(2, User::count());
        $this->assertSame(1, StudyCenter::count());
    }

    private function centerData(array $overrides = []): array
    {
        return array_replace([
            'center_name' => 'Medivance Arambagh Center',
            'center_code' => 'MV-26-1234',
            'email' => 'arambagh@example.test',
            'center_phone' => '03225260000',
            'address' => '1 Link Road',
            'city' => 'Arambagh',
            'state' => 'West Bengal',
            'pin_code' => '712601',
            'center_type' => 'Franchise Study Center',
            'status' => 'Active',
            'cp_name' => 'Ananya Manager',
            'cp_phone' => '9876543210',
            'cp_email' => 'ananya@example.test',
            'cp_designation' => 'Center Manager',
            'cp_address' => '2 Link Road',
            'login_email' => 'portal.arambagh@example.test',
            'password' => 'center-password-123',
            'password_confirmation' => 'center-password-123',
            'portal_enabled' => '1',
        ], $overrides);
    }
}
