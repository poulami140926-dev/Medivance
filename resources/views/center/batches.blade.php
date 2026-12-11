@extends('layouts.center')

@section('title', 'Center Batches | Medivance Center Panel')
@section('breadcrumb', 'BATCHES')
@section('page_title', 'Center Batches')

@section('content')
  @if (session('status'))
    <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">
      {{ session('status') }}
    </div>
  @endif

  <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
    <section class="center-card p-5 sm:p-6 xl:col-span-5">
      <div class="flex items-center justify-between border-b border-slate-100 pb-4">
        <div>
          <h2 class="text-base font-extrabold text-navy">Add New Batch</h2>
          <p class="mt-0.5 text-xs text-slate-400">Create a center batch and set its schedule.</p>
        </div>
        <span class="rounded-lg bg-gold/20 px-2.5 py-1 text-[10px] font-bold text-navy">Code generated automatically</span>
      </div>

      <form method="POST" action="{{ route('center.batches.store') }}" class="mt-5 space-y-4">
        @csrf

        @if ($errors->any())
          <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">
            <p class="font-bold">Please correct the following:</p>
            <ul class="mt-1 list-inside list-disc">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div>
          <label for="batchName" class="center-label">Batch Name <span class="text-rose-500">*</span></label>
          <input id="batchName" name="name" value="{{ old('name') }}" class="center-input" maxlength="80" placeholder="e.g. Morning NEET Batch" required>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label for="batchStart" class="center-label">Time From <span class="text-rose-500">*</span></label>
            <input id="batchStart" type="time" name="start_time" value="{{ old('start_time') }}" class="center-input" required>
          </div>
          <div>
            <label for="batchEnd" class="center-label">Time To <span class="text-rose-500">*</span></label>
            <input id="batchEnd" type="time" name="end_time" value="{{ old('end_time') }}" class="center-input" required>
          </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label for="batchMode" class="center-label">Learning Mode <span class="text-rose-500">*</span></label>
            <select id="batchMode" name="delivery_mode" class="center-input" required>
              <option value="Offline" @selected(old('delivery_mode', 'Offline') === 'Offline')>Offline</option>
              <option value="Online" @selected(old('delivery_mode') === 'Online')>Online</option>
              <option value="Both" @selected(old('delivery_mode') === 'Both')>Both</option>
            </select>
          </div>
          <div>
            <label for="batchStatus" class="center-label">Status <span class="text-rose-500">*</span></label>
            <select id="batchStatus" name="status" class="center-input" required>
              <option value="Active" @selected(old('status', 'Active') === 'Active')>Active</option>
              <option value="Inactive" @selected(old('status') === 'Inactive')>Inactive</option>
            </select>
          </div>
        </div>

        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-navy px-4 py-3 text-xs font-bold uppercase tracking-wide text-white shadow-sm transition hover:bg-blue-950">
          <i class="bi bi-calendar-plus text-gold"></i> Save Batch
        </button>
      </form>
    </section>

    <section class="center-card overflow-hidden xl:col-span-7">
      <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
        <div>
          <h2 class="text-base font-extrabold text-navy">Batch Directory</h2>
          <p class="mt-0.5 text-xs text-slate-400">Batches registered at this center.</p>
        </div>
        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-600">{{ $batches->count() }} total</span>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full min-w-[620px] text-left">
          <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400">
            <tr>
              <th class="px-5 py-3">Batch</th>
              <th class="px-4 py-3">Schedule</th>
              <th class="px-4 py-3">Mode</th>
              <th class="px-4 py-3">Status</th>
              <th class="px-5 py-3 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-xs">
            @forelse ($batches as $batch)
              <tr class="hover:bg-slate-50/70">
                <td class="px-5 py-4">
                  <p class="font-bold text-navy">{{ $batch->name }}</p>
                  <p class="mt-0.5 text-[10px] font-semibold text-slate-400">{{ $batch->batch_code }}</p>
                </td>
                <td class="px-4 py-4 font-medium text-slate-700">
                  {{ \Carbon\Carbon::parse($batch->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($batch->end_time)->format('g:i A') }}
                </td>
                <td class="px-4 py-4 text-slate-600">{{ $batch->delivery_mode }}</td>
                <td class="px-4 py-4">
                  <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $batch->status === 'Active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                    {{ $batch->status }}
                  </span>
                </td>
                <td class="px-5 py-4 text-right">
                  <a href="{{ route('center.batches.edit', $batch) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-[11px] font-semibold text-navy hover:bg-slate-50">
                    <i class="bi bi-pencil-square"></i> Edit
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-5 py-10 text-center text-slate-500">No batches have been added to this center yet.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </div>
@endsection
