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

        $filename = $this->storeOptimizedImage($request->file('image'), $directory);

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

            $filename = $this->storeOptimizedImage($request->file('image'), $directory);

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

    /**
     * Resize and convert uploaded slider images to WebP when GD WebP is available.
     */
    private function storeOptimizedImage(\Illuminate\Http\UploadedFile $file, string $directory): string
    {
        if (function_exists('imagewebp')) {
            $realPath = $file->getRealPath();
            $info = @getimagesize($realPath);
            $mime = $info['mime'] ?? '';
            $image = match ($mime) {
                'image/png' => @imagecreatefrompng($realPath),
                'image/jpeg' => @imagecreatefromjpeg($realPath),
                'image/webp' => @imagecreatefromwebp($realPath),
                default => false,
            };

            if ($image !== false) {
                imagepalettetotruecolor($image);
                imagealphablending($image, true);
                imagesavealpha($image, true);

                $width = imagesx($image);
                $height = imagesy($image);
                $maxWidth = 1600;

                if ($width > $maxWidth) {
                    $newWidth = $maxWidth;
                    $newHeight = (int) round($height * ($maxWidth / $width));
                    $resized = imagecreatetruecolor($newWidth, $newHeight);
                    imagealphablending($resized, false);
                    imagesavealpha($resized, true);
                    $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
                    imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);
                    imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                    imagedestroy($image);
                    $image = $resized;
                }

                $filename = pathinfo($file->hashName(), PATHINFO_FILENAME) . '.webp';
                imagewebp($image, $directory . DIRECTORY_SEPARATOR . $filename, 82);
                imagedestroy($image);

                return $filename;
            }
        }

        $filename = $file->hashName();
        $file->move($directory, $filename);

        return $filename;
    }
}
