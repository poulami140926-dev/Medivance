<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SliderSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SliderSlideController extends Controller
{
    public function index(): View
    {
        $slides = SliderSlide::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.slides.index', compact('slides'));
    }

    /**
     * Upload a new slider image.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'alt_text' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $directory = public_path('storage/slides');

        // Create directory if it does not exist.
        File::ensureDirectoryExists($directory);

        $file = $request->file('image');
        $filename = $file->hashName();

        // Save directly inside public/storage/slides.
        $file->move($directory, $filename);

        $imagePath = 'slides/' . $filename;

        SliderSlide::create([
            'alt_text' => $validated['alt_text'],
            'image_path' => $imagePath,
            'sort_order' => $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.slides.index')
            ->with('status', 'Slider slide added.');
    }

    public function edit(SliderSlide $slide): View
    {
        return view('admin.slides.edit', compact('slide'));
    }

    /**
     * Update slider details or replace its image.
     */
    public function update(Request $request, SliderSlide $slide): RedirectResponse
    {
        $validated = $request->validate([
            'alt_text' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $oldImagePath = $slide->image_path;

        if ($request->hasFile('image')) {
            $directory = public_path('storage/slides');

            File::ensureDirectoryExists($directory);

            $file = $request->file('image');
            $filename = $file->hashName();

            // Save replacement image directly in public folder.
            $file->move($directory, $filename);

            $slide->image_path = 'slides/' . $filename;
        }

        $slide->alt_text = $validated['alt_text'];
        $slide->sort_order = $validated['sort_order'];
        $slide->is_active = $request->boolean('is_active');

        $slide->save();

        if ($oldImagePath !== $slide->image_path) {
            $this->deleteUploadedImage($oldImagePath);
        }

        return redirect()
            ->route('admin.slides.index')
            ->with('status', 'Slider slide updated.');
    }

    /**
     * Delete a slider and its associated image.
     */
    public function destroy(SliderSlide $slide): RedirectResponse
    {
        $imagePath = $slide->image_path;

        $slide->delete();

        $this->deleteUploadedImage($imagePath);

        return redirect()
            ->route('admin.slides.index')
            ->with('status', 'Slider slide deleted.');
    }

    /**
     * Clean up images from both the new and old upload locations.
     */
    private function deleteUploadedImage(?string $imagePath): void
    {
        if (!$imagePath || !str_starts_with($imagePath, 'slides/')) {
            return;
        }

        $filename = basename($imagePath);

        // New upload location.
        $publicImage = public_path('storage/slides/' . $filename);

        if (File::exists($publicImage)) {
            File::delete($publicImage);
        }

        // Old Laravel storage location.
        Storage::disk('public')->delete('slides/' . $filename);
    }
}
