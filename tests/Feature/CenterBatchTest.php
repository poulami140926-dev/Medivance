<?php

namespace Tests\Feature;

use App\Models\CenterBatch;
use App\Models\StudyCenter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CenterBatchTest extends TestCase
{
    use RefreshDatabase;

    public function test_center_can_create_a_batch_with_an_automatically_generated_code(): void
    {
        [$user] = $this->createCenter();

        $this->actingAs($user, 'center')
            ->get(route('center.batches'))
            ->assertOk()
            ->assertSee('Add New Batch')
            ->assertSee('Time From')
            ->assertSee('Time To')
            ->assertSee('Learning Mode');

        $this->actingAs($user, 'center')
            ->post(route('center.batches.store'), [
                'name' => 'Evening Biology',
                'start_time' => '17:30',
                'end_time' => '20:30',
                'delivery_mode' => 'Both',
                'status' => 'Active',
            ])
            ->assertRedirect(route('center.batches'))
            ->assertSessionHas('status', 'Batch created successfully.');

        $batch = CenterBatch::firstOrFail();
        $this->assertSame('Evening Biology', $batch->name);
        $this->assertMatchesRegularExpression('/^MB-BT-\d{2}-\d{3}$/', $batch->batch_code);
        $this->assertSame('Both', $batch->delivery_mode);
        $this->assertSame('Active', $batch->status);

        $this->actingAs($user, 'center')
            ->get(route('center.batches'))
            ->assertOk()
            ->assertSee($batch->batch_code)
            ->assertSee('Evening Biology')
            ->assertSee('Both')
            ->assertSee('Edit');

        $this->actingAs($user, 'center')
            ->get(route('center.batches.edit', $batch))
            ->assertOk()
            ->assertSee('Evening Biology')
            ->assertSee($batch->batch_code);

        $this->actingAs($user, 'center')
            ->put(route('center.batches.update', $batch), [
                'name' => 'Updated Evening Biology',
                'start_time' => '18:00',
                'end_time' => '21:00',
                'delivery_mode' => 'Online',
                'status' => 'Inactive',
            ])
            ->assertRedirect(route('center.batches'))
            ->assertSessionHas('status', 'Batch updated successfully.');

        $batch->refresh();
        $this->assertSame('Updated Evening Biology', $batch->name);
        $this->assertSame('18:00', substr($batch->start_time, 0, 5));
        $this->assertSame('MB-BT-'.now()->format('y').'-'.substr($batch->batch_code, -3), $batch->batch_code);
        $this->assertSame('Online', $batch->delivery_mode);
        $this->assertSame('Inactive', $batch->status);
    }

    public function test_batch_schedule_and_mode_values_are_validated(): void
    {
        [$user] = $this->createCenter();

        $this->actingAs($user, 'center')
            ->from(route('center.batches'))
            ->post(route('center.batches.store'), [
                'name' => 'Invalid Batch',
                'start_time' => '20:00',
                'end_time' => '19:00',
                'delivery_mode' => 'Hybrid',
                'status' => 'Paused',
            ])
            ->assertRedirect(route('center.batches'))
            ->assertSessionHasErrors(['end_time', 'delivery_mode', 'status']);

        $this->assertSame(0, CenterBatch::count());
    }

    public function test_center_only_lists_its_own_batches(): void
    {
        [$firstUser] = $this->createCenter();
        [$secondUser, $secondCenter] = $this->createCenter(
            'Other Center',
            'MV-26-2222',
            'other-portal@example.test',
        );
        CenterBatch::create([
            'study_center_id' => $secondCenter->id,
            'batch_code' => 'MB-BT-26-123',
            'name' => 'Private Batch',
            'start_time' => '08:00',
            'end_time' => '10:00',
            'delivery_mode' => 'Offline',
            'status' => 'Active',
        ]);

        $this->actingAs($firstUser, 'center')
            ->get(route('center.batches'))
            ->assertOk()
            ->assertDontSee('Private Batch');

        $this->actingAs($secondUser, 'center')
            ->get(route('center.batches'))
            ->assertOk()
            ->assertSee('Private Batch');
    }

    public function test_center_cannot_edit_another_centers_batch(): void
    {
        [$firstUser] = $this->createCenter();
        [, $secondCenter] = $this->createCenter(
            'Other Center',
            'MV-26-2222',
            'other-portal@example.test',
        );
        $batch = CenterBatch::create([
            'study_center_id' => $secondCenter->id,
            'batch_code' => 'MB-BT-26-123',
            'name' => 'Private Batch',
            'start_time' => '08:00',
            'end_time' => '10:00',
            'delivery_mode' => 'Offline',
            'status' => 'Active',
        ]);

        $this->actingAs($firstUser, 'center')
            ->get(route('center.batches.edit', $batch))
            ->assertNotFound();

        $this->actingAs($firstUser, 'center')
            ->put(route('center.batches.update', $batch), [
                'name' => 'Hijacked Batch',
                'start_time' => '08:00',
                'end_time' => '10:00',
                'delivery_mode' => 'Offline',
                'status' => 'Active',
            ])
            ->assertNotFound();

        $this->assertSame('Private Batch', $batch->fresh()->name);
    }

    private function createCenter(
        string $name = 'Batch Test Center',
        string $code = 'MV-26-1111',
        string $email = 'batch-portal@example.test',
    ): array {
        $user = User::factory()->create([
            'role' => 'center',
            'email' => $email,
        ]);
        $center = StudyCenter::create([
            'portal_user_id' => $user->id,
            'name' => $name,
            'code' => $code,
            'center_type' => 'Franchise Study Center',
            'email' => $name.'@example.test',
            'address' => '1 Test Road',
            'city' => 'Arambagh',
            'status' => 'Active',
            'is_portal_enabled' => true,
            'contact_person_name' => 'Center Manager',
            'contact_person_phone' => '9876500000',
            'contact_person_designation' => 'Center Manager',
            'contact_person_address' => '2 Test Road',
        ]);

        return [$user, $center];
    }
}
