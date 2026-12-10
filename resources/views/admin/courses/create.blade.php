@extends('layouts.admin')

@php($editing = $course->exists)

@section('title', ($editing ? 'Edit Course' : 'Add Course') . ' | Medivance Admin')
@section('breadcrumb', $editing ? 'EDIT COURSE' : 'ADD COURSE')
@section('page_title', $editing ? 'Edit Course' : 'Add New Course')

@section('content')
  <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
      <span class="inline-flex items-center gap-1.5 rounded-full bg-navy/5 px-3 py-1 text-[11px] font-bold text-navy">
        <span class="h-1.5 w-1.5 rounded-full bg-gold"></span>
        Academic Curriculum Setup
      </span>
      <h2 class="mt-2 text-2xl font-bold tracking-tight text-navy">
        {{ $editing ? 'Edit Course Programme' : 'Add New Course Programme' }}
      </h2>
      <p class="mt-1 text-xs text-slate-500">Configure course details, fees, availability, and visibility.</p>
    </div>
    <a href="{{ route('admin.courses.index') }}"
      class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold text-navy hover:bg-slate-50">
      <i class="bi bi-arrow-left"></i> Back to Course List
    </a>
  </div>

  @if ($errors->any())
    <div role="alert" class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">
      <p class="font-bold">Please correct the following:</p>
      <ul class="mt-1 list-inside list-disc">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST"
    action="{{ $editing ? route('admin.courses.update', $course) : route('admin.courses.store') }}"
    class="space-y-4">
    @csrf
    @if ($editing)
      @method('PUT')
    @endif

    <section class="panel p-4 sm:p-5">
      <div class="mb-4 border-b border-slate-100 pb-3">
        <h3 class="text-sm font-bold text-navy">Basic Course Information</h3>
        <p class="mt-1 text-[11px] text-slate-400">Course title, code, category, target class, and delivery mode.</p>
      </div>
      <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <div>
          <label for="courseName" class="mb-1.5 block text-xs font-semibold text-slate-700">Course Name *</label>
          <input id="courseName" name="name" value="{{ old('name', $course->name) }}" required maxlength="150"
            class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm outline-none focus:border-navy focus:bg-white">
        </div>
        <div>
          <label for="courseCode" class="mb-1.5 block text-xs font-semibold text-slate-700">Course Code *</label>
          <input id="courseCode" name="code" value="{{ $course->code }}" required maxlength="50" readonly
            class="w-full cursor-not-allowed rounded-lg border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm font-semibold uppercase text-navy outline-none">
          <p class="mt-1 text-[10px] text-slate-400">Generated automatically</p>
        </div>
        <div>
          <label for="courseCategory" class="mb-1.5 block text-xs font-semibold text-slate-700">Course Category *</label>
          <input id="courseCategory" name="category" value="{{ old('category', $course->category) }}" required maxlength="80"
            placeholder="e.g. NEET, JEE, Foundation"
            class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm outline-none focus:border-navy focus:bg-white">
        </div>
        <div>
          <label for="courseLevel" class="mb-1.5 block text-xs font-semibold text-slate-700">Target Class / Eligibility *</label>
          <input id="courseLevel" name="target_class" value="{{ old('target_class', $course->target_class) }}" required maxlength="100"
            placeholder="e.g. Class XI or Classes VII–X"
            class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm outline-none focus:border-navy focus:bg-white">
        </div>
        <div>
          <label for="courseDuration" class="mb-1.5 block text-xs font-semibold text-slate-700">Course Duration *</label>
          <select id="courseDuration" name="duration" required
            class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm outline-none focus:border-navy focus:bg-white">
            @foreach (['6 Months', '1 Year', '1.5 Years', '2 Years', '2.5 Years', '3 Years'] as $duration)
              <option value="{{ $duration }}" @selected(old('duration', $course->duration ?: '6 Months') === $duration)>
                {{ $duration }}
              </option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="courseMode" class="mb-1.5 block text-xs font-semibold text-slate-700">Delivery Mode *</label>
          <select id="courseMode" name="delivery_mode" required
            class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm outline-none focus:border-navy focus:bg-white">
            @foreach (['Both Offline & Online', 'Offline Classroom Only', 'Online Live Only'] as $mode)
              <option value="{{ $mode }}" @selected(old('delivery_mode', $course->delivery_mode ?: 'Both Offline & Online') === $mode)>{{ $mode }}</option>
            @endforeach
          </select>
        </div>
        <div class="sm:col-span-2">
          <label for="courseDesc" class="mb-1.5 block text-xs font-semibold text-slate-700">Course Description</label>
          <textarea id="courseDesc" name="description" rows="3" maxlength="2000"
            class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm outline-none focus:border-navy focus:bg-white">{{ old('description', $course->description) }}</textarea>
        </div>
      </div>
    </section>

    <section class="panel p-4 sm:p-5">
      <div class="mb-4 border-b border-slate-100 pb-3">
        <h3 class="text-sm font-bold text-navy">Fee Structure &amp; Availability</h3>
        <p class="mt-1 text-[11px] text-slate-400">Set fees, batch schedule, and course status.</p>
      </div>
      <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div>
          <label for="offlineFee" class="mb-1.5 block text-xs font-semibold text-slate-700">Offline Annual Fee (₹)</label>
          <input id="offlineFee" name="offline_fee" type="number" min="0" value="{{ old('offline_fee', $course->offline_fee) }}"
            class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-bold text-navy outline-none focus:border-navy focus:bg-white">
        </div>
        <div>
          <label for="onlineFee" class="mb-1.5 block text-xs font-semibold text-slate-700">Online Annual Fee (₹)</label>
          <input id="onlineFee" name="online_fee" type="number" min="0" value="{{ old('online_fee', $course->online_fee) }}"
            class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-bold text-blue-700 outline-none focus:border-navy focus:bg-white">
        </div>
        <div>
          <label for="courseStatus" class="mb-1.5 block text-xs font-semibold text-slate-700">Course Status *</label>
          <select id="courseStatus" name="status" required
            class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm outline-none focus:border-navy focus:bg-white">
            @foreach (['Active', 'Upcoming', 'Inactive'] as $status)
              <option value="{{ $status }}" @selected(old('status', $course->status ?: 'Active') === $status)>{{ $status }}</option>
            @endforeach
          </select>
        </div>
        <label class="flex cursor-pointer items-center gap-2 self-end rounded-lg border border-slate-200 p-3 text-xs font-medium text-slate-700">
          <input type="hidden" name="is_published" value="0">
          <input type="checkbox" name="is_published" value="1"
            @checked(old('is_published', $course->exists ? $course->is_published : true))
            class="h-4 w-4 rounded border-slate-300 text-navy focus:ring-navy">
          Show on public and center pages
        </label>
      </div>
      <div class="mt-4 flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-4">
        <a href="{{ route('admin.courses.index') }}"
          class="rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
          Cancel
        </a>
        <button type="submit"
          class="inline-flex items-center gap-2 rounded-lg bg-gold px-5 py-2.5 text-xs font-extrabold uppercase tracking-wide text-navy shadow-sm hover:bg-yellow-400">
          <i class="bi bi-journal-plus"></i> {{ $editing ? 'Update Course' : 'Save Course' }}
        </button>
      </div>
    </section>
  </form>
@endsection
