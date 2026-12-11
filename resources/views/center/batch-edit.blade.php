@extends('layouts.center')

@section('title', 'Edit Batch | Medivance Center Panel')
@section('breadcrumb', 'BATCHES / EDIT')
@section('page_title', 'Edit Center Batch')

@section('content')
  <div class="mx-auto max-w-2xl">
    <section class="center-card p-5 sm:p-6">
      <div class="flex items-center justify-between border-b border-slate-100 pb-4">
        <div>
          <h2 class="text-base font-extrabold text-navy">Edit Batch</h2>
          <p class="mt-0.5 text-xs text-slate-400">Update the batch name, schedule, mode, or status.</p>
        </div>
        <span class="rounded-lg bg-navy/5 px-2.5 py-1 text-[10px] font-bold text-navy">{{ $batch->batch_code }}</span>
      </div>

      @if ($errors->any())
        <div role="alert" class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">
          <p class="font-bold">Please correct the following:</p>
          <ul class="mt-1 list-inside list-disc">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('center.batches.update', $batch) }}" class="mt-5 space-y-4">
        @csrf
        @method('PUT')

        <div>
          <label for="batchName" class="center-label">Batch Name <span class="text-rose-500">*</span></label>
          <input id="batchName" name="name" value="{{ old('name', $batch->name) }}" class="center-input" maxlength="80" required>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label for="batchStart" class="center-label">Time From <span class="text-rose-500">*</span></label>
            <input id="batchStart" type="time" name="start_time" value="{{ old('start_time', substr($batch->start_time, 0, 5)) }}" class="center-input" required>
          </div>
          <div>
            <label for="batchEnd" class="center-label">Time To <span class="text-rose-500">*</span></label>
            <input id="batchEnd" type="time" name="end_time" value="{{ old('end_time', substr($batch->end_time, 0, 5)) }}" class="center-input" required>
          </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label for="batchMode" class="center-label">Learning Mode <span class="text-rose-500">*</span></label>
            <select id="batchMode" name="delivery_mode" class="center-input" required>
              <option value="Offline" @selected(old('delivery_mode', $batch->delivery_mode) === 'Offline')>Offline</option>
              <option value="Online" @selected(old('delivery_mode', $batch->delivery_mode) === 'Online')>Online</option>
              <option value="Both" @selected(old('delivery_mode', $batch->delivery_mode) === 'Both')>Both</option>
            </select>
          </div>
          <div>
            <label for="batchStatus" class="center-label">Status <span class="text-rose-500">*</span></label>
            <select id="batchStatus" name="status" class="center-input" required>
              <option value="Active" @selected(old('status', $batch->status) === 'Active')>Active</option>
              <option value="Inactive" @selected(old('status', $batch->status) === 'Inactive')>Inactive</option>
            </select>
          </div>
        </div>

        <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
          <a href="{{ route('center.batches') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">Cancel</a>
          <button type="submit" class="rounded-xl bg-navy px-5 py-2.5 text-xs font-bold text-white hover:bg-blue-950">
            Save Changes
          </button>
        </div>
      </form>
    </section>
  </div>
@endsection
