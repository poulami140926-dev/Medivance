@extends('layouts.admin')

@section('title', 'Admission Enquiries | Medivance Admin')
@section('breadcrumb', 'ENQUIRIES')
@section('page_title', 'Admission Enquiries')

@section('content')
  @if ($errors->any())
    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
      {{ $errors->first() }}
    </div>
  @endif

  <form method="GET" action="{{ route('admin.enquiries.index') }}" class="panel mb-5 grid gap-4 p-5 sm:grid-cols-2 xl:grid-cols-5">
    <label class="text-xs font-semibold text-slate-600 xl:col-span-2">
      Search
      <input type="search" name="search" value="{{ $filters['search'] ?? '' }}"
        placeholder="Name, phone, email, course..."
        class="mt-2 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm font-normal">
    </label>

    <label class="text-xs font-semibold text-slate-600">
      Source
      <select name="source_form" class="mt-2 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm font-normal">
        <option value="">All sources</option>
        @foreach ($sourceOptions as $value => $label)
          <option value="{{ $value }}" @selected(($filters['source_form'] ?? '') === $value)>{{ $label }}</option>
        @endforeach
      </select>
    </label>

    <label class="text-xs font-semibold text-slate-600">
      From date
      <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}"
        class="mt-2 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm font-normal">
    </label>

    <label class="text-xs font-semibold text-slate-600">
      To date
      <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}"
        class="mt-2 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm font-normal">
    </label>

    <div class="flex items-end gap-2 xl:col-span-5">
      <button type="submit" class="rounded-lg bg-gold px-4 py-2.5 text-xs font-bold text-navy hover:bg-yellow-400">
        Apply filters
      </button>
      <a href="{{ route('admin.enquiries.index') }}"
        class="rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
        Clear
      </a>
      <span class="ml-auto self-center text-xs text-slate-400">{{ $enquiries->total() }} matching enquiries</span>
    </div>
  </form>

  <div class="space-y-4">
    @forelse ($enquiries as $enquiry)
      <article class="panel p-5 sm:p-6">
        <div class="flex flex-col justify-between gap-3 border-b border-slate-100 pb-4 sm:flex-row sm:items-start">
          <div>
            <h2 class="text-base font-bold text-navy">{{ $enquiry->name }}</h2>
            <p class="mt-1 text-xs text-slate-500">
              {{ $enquiry->source_page }} · {{ $enquiry->source_form }}
            </p>
          </div>
          <time class="text-xs text-slate-400" datetime="{{ $enquiry->created_at->toIso8601String() }}">
            {{ $enquiry->created_at->format('d M Y, h:i A') }}
          </time>
        </div>

        <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
          <div>
            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Phone</dt>
            <dd class="mt-1 text-slate-700">{{ $enquiry->phone }}</dd>
          </div>
          <div>
            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Email</dt>
            <dd class="mt-1 break-all text-slate-700">{{ $enquiry->email ?: 'Not provided' }}</dd>
          </div>
          <div>
            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Parent / Guardian</dt>
            <dd class="mt-1 text-slate-700">{{ $enquiry->parent_name ?: 'Not provided' }}</dd>
          </div>
          <div>
            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">City</dt>
            <dd class="mt-1 text-slate-700">{{ $enquiry->city ?: 'Not provided' }}</dd>
          </div>
          <div>
            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Course</dt>
            <dd class="mt-1 text-slate-700">{{ $enquiry->course ?: 'Not specified' }}</dd>
          </div>
          <div>
            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Current class</dt>
            <dd class="mt-1 text-slate-700">{{ $enquiry->current_class ?: 'Not provided' }}</dd>
          </div>
          <div>
            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Learning mode</dt>
            <dd class="mt-1 text-slate-700">{{ $enquiry->learning_mode ?: 'Not specified' }}</dd>
          </div>
          <div>
            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Enquiry type</dt>
            <dd class="mt-1 text-slate-700">{{ $enquiry->enquiry_type ?: 'Not specified' }}</dd>
          </div>
          <div>
            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Transaction ID</dt>
            <dd class="mt-1 break-all text-slate-700">{{ $enquiry->transaction_id ?: 'Not provided' }}</dd>
          </div>
        </dl>

        @if ($enquiry->message)
          <div class="mt-4 rounded-lg bg-slate-50 p-4">
            <h3 class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Message</h3>
            <p class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $enquiry->message }}</p>
          </div>
        @endif
      </article>
    @empty
      <div class="panel px-5 py-12 text-center">
        <h2 class="text-sm font-bold text-navy">No enquiries received yet</h2>
        <p class="mt-1 text-xs text-slate-500">Try changing or clearing the filters.</p>
      </div>
    @endforelse
  </div>

  <div class="mt-5">
    {{ $enquiries->links() }}
  </div>
@endsection
