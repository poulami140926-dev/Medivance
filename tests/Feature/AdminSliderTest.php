<?php

namespace Tests\Feature;

use App\Models\SliderSlide;
use App\Models\User;
use Database\Seeders\SliderSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AdminSliderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'admin']), 'admin');
    }

    public function test_homepage_renders_only_active_slides_in_order(): void
    {
        SliderSlide::create([
            'image_path' => 'img/later.png',
            'alt_text' => 'Later banner',
            'sort_order' => 2,
            'is_active' => true,
        ]);
        SliderSlide::create([
            'image_path' => 'img/hidden.png',
            'alt_text' => 'Hidden banner',
            'sort_order' => 0,
            'is_active' => false,
        ]);
        SliderSlide::create([
            'image_path' => 'img/first.png',
            'alt_text' => 'First banner',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->get(route('home'))->assertOk()
            ->assertSee('First banner')
            ->assertSee('Later banner')
            ->assertDontSee('Hidden banner');

        $this->assertLessThan(
            strpos($response->getContent(), 'Later banner'),
            strpos($response->getContent(), 'First banner')
        );
    }

    public function test_uploaded_image_url_uses_the_current_site_host(): void
    {
        $slide = SliderSlide::create([
            'image_path' => 'slides/uploaded-banner.png',
            'alt_text' => 'Uploaded banner',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        URL::forceRootUrl('http://medivance.test');

        $this->assertSame(
            'http://medivance.test/storage/slides/uploaded-banner.png',
            $slide->image_url
        );
    }

    public function test_admin_can_create_update_and_delete_a_slide(): void
    {
        $this->post(route('admin.slides.store'), [
            'image' => $this->validImage('first-banner.png'),
            'alt_text' => 'First banner',
            'sort_order' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('admin.slides.index'));

        $slide = SliderSlide::where('alt_text', 'First banner')->firstOrFail();
        $originalImage = $slide->image_path;
        Storage::disk('public')->assertExists($originalImage);

        $this->put(route('admin.slides.update', $slide), [
            'image' => $this->validImage('updated-banner.png'),
            'alt_text' => 'Updated banner',
            'sort_order' => 3,
        ])->assertRedirect(route('admin.slides.index'));

        $slide->refresh();
        $updatedImage = $slide->image_path;

        $this->assertSame('Updated banner', $slide->alt_text);
        $this->assertSame(3, $slide->sort_order);
        $this->assertFalse($slide->is_active);
        Storage::disk('public')->assertMissing($originalImage);
        Storage::disk('public')->assertExists($updatedImage);

        $this->delete(route('admin.slides.destroy', $slide))
            ->assertRedirect(route('admin.slides.index'));

        $this->assertDatabaseMissing('slider_slides', ['id' => $slide->id]);
        Storage::disk('public')->assertMissing($updatedImage);
    }

    public function test_slider_management_requires_an_admin(): void
    {
        auth('admin')->logout();
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student, 'admin')
            ->get(route('admin.slides.index'))
            ->assertForbidden();
    }

    public function test_slider_seeder_adds_the_current_homepage_banners_once(): void
    {
        $this->seed(SliderSeeder::class);
        $this->seed(SliderSeeder::class);

        $this->assertDatabaseCount('slider_slides', 4);
        $this->assertDatabaseHas('slider_slides', [
            'image_path' => 'img/s1.png',
            'sort_order' => 0,
            'is_active' => true,
        ]);
    }

    private function validImage(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            file_get_contents(public_path('img/s1.png'))
        );
    }
}
