@extends('layouts.admin')

@section('title', 'All Center Admissions | Medivance Admin')
@section('breadcrumb', 'ADMISSIONS')
@section('page_title', 'All Center Admissions')

@section('content')
  <div class="mb-5">
    <p class="text-xs text-slate-500">Course registrations and additional admissions across every study center.</p>
  </div>

  @include('admin.records.partials.filters', ['filterRoute' => 'admin.admissions.index'])

  <section class="panel overflow-hidden">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
      <div>
        <h2 class="text-sm font-bold text-navy">Admission Register</h2>
        <p class="mt-1 text-[11px] text-slate-400">{{ number_format($admissions->total()) }} admission records</p>
      </div>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full min-w-[1000px] text-left text-xs">
        <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400">
          <tr>
            <th class="px-5 py-3">Date / Invoice</th>
            <th class="px-4 py-3">Student</th>
            <th class="px-4 py-3">Study Center</th>
            <th class="px-4 py-3">Course / Batch</th>
            <th class="px-4 py-3 text-right">Total Fee</th>
            <th class="px-4 py-3 text-right">Paid</th>
            <th class="px-4 py-3 text-right">Balance</th>
            <th class="px-5 py-3 text-right">Invoice</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse ($admissions as $admission)
            <tr class="hover:bg-slate-50/70">
              <td class="px-5 py-3.5">
                <p class="font-bold text-navy">{{ $admission->invoice_date->format('d M Y') }}</p>
                <p class="mt-0.5 text-[10px] text-slate-400">{{ $admission->invoice_number }}</p>
              </td>
              <td class="px-4 py-3.5">
                <p class="font-semibold text-slate-800">{{ $admission->student->student_name }}</p>
                <p class="text-[10px] text-slate-400">{{ $admission->student->student_code }} · {{ $admission->student->student_phone }}</p>
              </td>
              <td class="px-4 py-3.5">
                <p class="font-semibold text-navy">{{ $admission->studyCenter->name }}</p>
                <p class="text-[10px] text-slate-400">{{ $admission->studyCenter->code }}</p>
              </td>
              <td class="px-4 py-3.5">
                <p class="font-semibold text-slate-700">{{ $admission->course_name }}</p>
                <p class="text-[10px] text-slate-400">{{ $admission->learning_mode }} · {{ $admission->preferred_batch }}</p>
              </td>
              <td class="px-4 py-3.5 text-right font-semibold text-slate-700">₹{{ number_format($admission->total_fee) }}</td>
              <td class="px-4 py-3.5 text-right font-bold text-emerald-600">₹{{ number_format($admission->paid_amount) }}</td>
              <td class="px-4 py-3.5 text-right font-semibold text-rose-600">₹{{ number_format($admission->balance_amount) }}</td>
              <td class="px-5 py-3.5 text-right">
                <a href="{{ route('admin.invoices.show', $admission) }}" target="_blank" rel="noopener" class="rounded-md border border-blue-200 bg-blue-50 px-2.5 py-1.5 text-[10px] font-bold text-blue-800 hover:bg-blue-100">
                  View PDF
                </a>
              </td>
            </tr>
          @empty
            <tr><td colspan="8" class="px-5 py-10 text-center text-slate-500">No admission records match this filter.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($admissions->hasPages())
      <div class="border-t border-slate-100 px-5 py-4">{{ $admissions->links() }}</div>
    @endif
  </section>
@endsection
