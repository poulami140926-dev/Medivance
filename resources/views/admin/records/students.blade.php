@extends('layouts.admin')

@section('title', 'All Center Students | Medivance Admin')
@section('breadcrumb', 'STUDENTS')
@section('page_title', 'All Center Students')

@section('content')
  @include('admin.records.partials.filters', ['filterRoute' => 'admin.students.index'])

  <section class="panel overflow-hidden">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
      <div>
        <h2 class="text-sm font-bold text-navy">Student Directory</h2>
        <p class="mt-1 text-[11px] text-slate-400">{{ number_format($students->total()) }} students across the center network</p>
      </div>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full min-w-[1000px] text-left text-xs">
        <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400">
          <tr>
            <th class="px-5 py-3">Student</th>
            <th class="px-4 py-3">Contact</th>
            <th class="px-4 py-3">Study Center</th>
            <th class="px-4 py-3">Current Course / Batch</th>
            <th class="px-4 py-3 text-right">Total Fee</th>
            <th class="px-4 py-3 text-right">Paid</th>
            <th class="px-5 py-3 text-right">Balance</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse ($students as $student)
            <tr class="hover:bg-slate-50/70">
              <td class="px-5 py-3.5">
                <p class="font-bold text-navy">{{ $student->student_name }}</p>
                <p class="mt-0.5 text-[10px] text-slate-400">{{ $student->student_code }} · {{ $student->current_class }}</p>
              </td>
              <td class="px-4 py-3.5">
                <p class="font-medium text-slate-700">{{ $student->student_phone }}</p>
                <p class="text-[10px] text-slate-400">Guardian: {{ $student->guardian_name }}</p>
              </td>
              <td class="px-4 py-3.5">
                <p class="font-semibold text-navy">{{ $student->studyCenter->name }}</p>
                <p class="text-[10px] text-slate-400">{{ $student->studyCenter->code }}</p>
              </td>
              <td class="px-4 py-3.5">
                <p class="font-semibold text-slate-700">{{ $student->course_name }}</p>
                <p class="text-[10px] text-slate-400">{{ $student->learning_mode }} · {{ $student->preferred_batch }}</p>
              </td>
              <td class="px-4 py-3.5 text-right font-semibold text-slate-700">₹{{ number_format($student->total_fee) }}</td>
              <td class="px-4 py-3.5 text-right font-bold text-emerald-600">₹{{ number_format($student->paid_amount) }}</td>
              <td class="px-5 py-3.5 text-right font-semibold {{ $student->balance_amount > 0 ? 'text-rose-600' : 'text-slate-500' }}">₹{{ number_format($student->balance_amount) }}</td>
            </tr>
          @empty
            <tr><td colspan="7" class="px-5 py-10 text-center text-slate-500">No students match this filter.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($students->hasPages())
      <div class="border-t border-slate-100 px-5 py-4">{{ $students->links() }}</div>
    @endif
  </section>
@endsection
