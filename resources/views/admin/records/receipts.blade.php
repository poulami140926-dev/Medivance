@extends('layouts.admin')

@section('title', 'All Center Receipts | Medivance Admin')
@section('breadcrumb', 'RECEIPTS')
@section('page_title', 'All Center Fee Receipts')

@section('content')
  @include('admin.records.partials.filters', ['filterRoute' => 'admin.receipts.index'])

  <section class="panel overflow-hidden">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
      <div>
        <h2 class="text-sm font-bold text-navy">Receipt Ledger</h2>
        <p class="mt-1 text-[11px] text-slate-400">{{ number_format($receipts->total()) }} receipts across the center network</p>
      </div>
      <p class="text-sm font-extrabold text-emerald-600">Page total: ₹{{ number_format($receipts->getCollection()->sum('amount')) }}</p>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full min-w-[1000px] text-left text-xs">
        <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400">
          <tr>
            <th class="px-5 py-3">Receipt / Date</th>
            <th class="px-4 py-3">Student</th>
            <th class="px-4 py-3">Study Center</th>
            <th class="px-4 py-3">Course / Fee Head</th>
            <th class="px-4 py-3">Payment Mode</th>
            <th class="px-4 py-3 text-right">Amount</th>
            <th class="px-5 py-3 text-right">Receipt</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse ($receipts as $receipt)
            <tr class="hover:bg-slate-50/70">
              <td class="px-5 py-3.5">
                <p class="font-bold text-navy">{{ $receipt->receipt_number }}</p>
                <p class="text-[10px] text-slate-400">{{ $receipt->receipt_date->format('d M Y') }}</p>
              </td>
              <td class="px-4 py-3.5">
                <p class="font-semibold text-slate-800">{{ $receipt->student->student_name }}</p>
                <p class="text-[10px] text-slate-400">{{ $receipt->student->student_code }}</p>
              </td>
              <td class="px-4 py-3.5">
                <p class="font-semibold text-navy">{{ $receipt->studyCenter->name }}</p>
                <p class="text-[10px] text-slate-400">{{ $receipt->studyCenter->code }}</p>
              </td>
              <td class="px-4 py-3.5">
                <p class="font-semibold text-slate-700">{{ $receipt->invoice->course_name }}</p>
                <p class="text-[10px] text-slate-400">{{ $receipt->fee_head }}</p>
              </td>
              <td class="px-4 py-3.5 text-slate-600">{{ $receipt->payment_mode }}</td>
              <td class="px-4 py-3.5 text-right font-extrabold text-emerald-600">+₹{{ number_format($receipt->amount) }}</td>
              <td class="px-5 py-3.5 text-right">
                <a href="{{ route('admin.receipts.show', $receipt) }}" target="_blank" rel="noopener" class="rounded-md border border-blue-200 bg-blue-50 px-2.5 py-1.5 text-[10px] font-bold text-blue-800 hover:bg-blue-100">
                  View PDF
                </a>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="px-5 py-10 text-center text-slate-500">No fee receipts match this filter.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($receipts->hasPages())
      <div class="border-t border-slate-100 px-5 py-4">{{ $receipts->links() }}</div>
    @endif
  </section>
@endsection
