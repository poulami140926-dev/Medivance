@extends('layouts.admin')

@section('title', 'Manage Home Slider | Medivance Admin')
@section('breadcrumb', 'HOME SLIDER')
@section('page_title', 'Manage Home Slider')

@section('content')
  @if (session('status'))
    <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
      {{ session('status') }}
    </div>
  @endif

  @if ($errors->any())
    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
      <ul class="list-inside list-disc">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <section class="panel mb-6 p-5">
    <h2 class="text-sm font-bold text-navy">Add a slide</h2>
    <p class="mt-1 text-xs text-slate-500">Use a JPG, PNG, or WebP image up to 5 MB.</p>

    <form action="{{ route('admin.slides.store') }}" method="POST" enctype="multipart/form-data"
      class="mt-5 grid gap-4 md:grid-cols-2">
      @csrf

      <label class="text-xs font-semibold text-slate-700">
        Banner image
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required
          class="mt-2 block w-full rounded-lg border border-slate-200 bg-white p-2 text-xs">
      </label>

      <label class="text-xs font-semibold text-slate-700">
        Image description (alt text)
        <input type="text" name="alt_text" value="{{ old('alt_text') }}" maxlength="255" required
          class="mt-2 block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
      </label>

      <label class="text-xs font-semibold text-slate-700">
        Display order
        <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" required
          class="mt-2 block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
      </label>

      <div class="flex items-center justify-between gap-4">
        <input type="hidden" name="is_active" value="0">
        <label class="inline-flex items-center gap-2 text-xs text-slate-700">
          <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))
            class="h-4 w-4 rounded border-slate-300 text-navy focus:ring-navy">
          Show on homepage
        </label>
        <button type="submit" class="rounded-lg bg-gold px-4 py-2.5 text-xs font-bold text-navy hover:bg-yellow-400">
          Add slide
        </button>
      </div>
    </form>
  </section>

  <section class="panel overflow-hidden">
    <div class="border-b border-slate-100 p-5">
      <h2 class="text-sm font-bold text-navy">Current slides</h2>
      <p class="mt-1 text-xs text-slate-500">Slides are shown by display order; inactive slides stay hidden.</p>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[640px] text-left">
        <thead class="bg-slate-50 text-[10px] uppercase text-slate-400">
          <tr>
            <th class="px-5 py-3">Image</th>
            <th class="px-4 py-3">Description</th>
            <th class="px-4 py-3">Order</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-5 py-3 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-xs">
          @forelse ($slides as $slide)
            <tr>
              <td class="px-5 py-3">
                <img src="{{ $slide->image_url }}" alt="{{ $slide->alt_text }}"
                  class="h-12 w-24 rounded-md object-cover">
              </td>
              <td class="px-4 py-3 font-medium text-slate-700">{{ $slide->alt_text }}</td>
              <td class="px-4 py-3">{{ $slide->sort_order }}</td>
              <td class="px-4 py-3">
                <span class="rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $slide->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                  {{ $slide->is_active ? 'Active' : 'Hidden' }}
                </span>
              </td>
              <td class="px-5 py-3 text-right">
                <div class="inline-flex items-center gap-3">
                  <a href="{{ route('admin.slides.edit', $slide) }}"
                    class="font-semibold text-navy hover:underline">Edit</a>
                  <form action="{{ route('admin.slides.destroy', $slide) }}" method="POST"
                    onsubmit="return confirm('Delete this slide?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="font-semibold text-red-600 hover:underline">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-5 py-8 text-center text-slate-500">No slides yet. Add one above.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection
