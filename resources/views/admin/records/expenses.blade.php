@extends('layouts.admin')

@section('title', 'All Center Expenses | Medivance Admin')
@section('breadcrumb', 'EXPENSES')
@section('page_title', 'All Center Expenses')

@section('content')
  @include('admin.records.partials.filters', ['filterRoute' => 'admin.expenses.index'])

  <section class="panel overflow-hidden">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
      <div>
        <h2 class="text-sm font-bold text-navy">Center Expense Ledger</h2>
        <p class="mt-1 text-[11px] text-slate-400">{{ number_format($expenses->total()) }} expense records</p>
      </div>
      <p class="text-sm font-extrabold text-rose-600">Page total: ₹{{ number_format($expenses->getCollection()->sum('amount')) }}</p>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full min-w-[900px] text-left text-xs">
        <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400">
          <tr>
            <th class="px-5 py-3">Date / Voucher</th>
            <th class="px-4 py-3">Expense</th>
            <th class="px-4 py-3">Study Center</th>
            <th class="px-4 py-3">Category / Vendor</th>
            <th class="px-4 py-3">Payment Mode</th>
            <th class="px-5 py-3 text-right">Amount</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse ($expenses as $expense)
            <tr class="hover:bg-slate-50/70">
              <td class="px-5 py-3.5">
                <p class="font-bold text-navy">{{ $expense->expense_date->format('d M Y') }}</p>
                <p class="text-[10px] text-slate-400">{{ $expense->voucher_number }}</p>
              </td>
              <td class="px-4 py-3.5">
                <p class="font-semibold text-slate-800">{{ $expense->title }}</p>
                @if ($expense->bill_number)<p class="text-[10px] text-slate-400">Bill: {{ $expense->bill_number }}</p>@endif
              </td>
              <td class="px-4 py-3.5">
                <p class="font-semibold text-navy">{{ $expense->studyCenter->name }}</p>
                <p class="text-[10px] text-slate-400">{{ $expense->studyCenter->code }}</p>
              </td>
              <td class="px-4 py-3.5">
                <p class="text-slate-700">{{ $expense->category }}</p>
                <p class="text-[10px] text-slate-400">{{ $expense->vendor ?: '—' }}</p>
              </td>
              <td class="px-4 py-3.5 text-slate-600">{{ $expense->payment_mode }}</td>
              <td class="px-5 py-3.5 text-right font-extrabold text-rose-600">−₹{{ number_format($expense->amount) }}</td>
            </tr>
          @empty
            <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">No expense records match this filter.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($expenses->hasPages())
      <div class="border-t border-slate-100 px-5 py-4">{{ $expenses->links() }}</div>
    @endif
  </section>
@endsection
