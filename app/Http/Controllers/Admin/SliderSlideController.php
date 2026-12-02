<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SliderSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'alt_text' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $imagePath = $request->file('image')->store('slides', 'public');
        if ($imagePath === false) {
            throw new \RuntimeException('The slider image could not be saved.');
        }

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
            $imagePath = $request->file('image')->store('slides', 'public');
            if ($imagePath === false) {
                throw new \RuntimeException('The slider image could not be saved.');
            }

            $slide->image_path = $imagePath;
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

    public function destroy(SliderSlide $slide): RedirectResponse
    {
        $imagePath = $slide->image_path;
        $slide->delete();
        $this->deleteUploadedImage($imagePath);

        return redirect()
            ->route('admin.slides.index')
            ->with('status', 'Slider slide deleted.');
    }

    private function deleteUploadedImage(string $imagePath): void
    {
        if (str_starts_with($imagePath, 'slides/')) {
            Storage::disk('public')->delete($imagePath);
        }
    }
}
