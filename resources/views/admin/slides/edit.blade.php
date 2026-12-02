@extends('layouts.admin')

@section('title', 'Edit Home Slider | Medivance Admin')
@section('breadcrumb', 'HOME SLIDER / EDIT')
@section('page_title', 'Edit Slider Slide')

@section('content')
  @if ($errors->any())
    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
      <ul class="list-inside list-disc">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <section class="panel max-w-3xl p-5 sm:p-7">
    <img src="{{ $slide->image_url }}" alt="{{ $slide->alt_text }}"
      class="mb-6 aspect-[3/1] w-full rounded-lg object-cover">

    <form action="{{ route('admin.slides.update', $slide) }}" method="POST" enctype="multipart/form-data"
      class="space-y-5">
      @csrf
      @method('PUT')

      <label class="block text-xs font-semibold text-slate-700">
        Replace banner image (optional)
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
          class="mt-2 block w-full rounded-lg border border-slate-200 bg-white p-2 text-xs">
      </label>

      <label class="block text-xs font-semibold text-slate-700">
        Image description (alt text)
        <input type="text" name="alt_text" value="{{ old('alt_text', $slide->alt_text) }}" maxlength="255" required
          class="mt-2 block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
      </label>

      <label class="block text-xs font-semibold text-slate-700">
        Display order
        <input type="number" name="sort_order" value="{{ old('sort_order', $slide->sort_order) }}" min="0" required
          class="mt-2 block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
      </label>

      <input type="hidden" name="is_active" value="0">
      <label class="inline-flex items-center gap-2 text-xs text-slate-700">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $slide->is_active))
          class="h-4 w-4 rounded border-slate-300 text-navy focus:ring-navy">
        Show on homepage
      </label>

      <div class="flex gap-3 border-t border-slate-100 pt-5">
        <button type="submit" class="rounded-lg bg-gold px-4 py-2.5 text-xs font-bold text-navy hover:bg-yellow-400">
          Save changes
        </button>
        <a href="{{ route('admin.slides.index') }}"
          class="rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
          Cancel
        </a>
      </div>
    </form>
  </section>
@endsection
