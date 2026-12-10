@extends('layouts.center')

@section('title', 'Add Expense | Medivance Center Panel')
@section('breadcrumb', 'ADD EXPENSE')
@section('page_title', 'Center Expenses')

@section('content')
  @if (session('status'))
    <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">
      {{ session('status') }}
    </div>
  @endif

  <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
    <!-- Add Expense Form -->
    <div class="center-card p-5 sm:p-6 xl:col-span-5">
      <div class="flex items-center justify-between border-b border-slate-100 pb-4">
        <div>
          <h3 class="text-base font-extrabold text-navy">Add New Expense</h3>
          <p class="mt-0.5 text-xs text-slate-400">Record daily center operational or utility expense</p>
        </div>
        <span class="rounded-lg bg-rose-50 px-2.5 py-1 text-[10px] font-bold text-rose-600">Expense Voucher</span>
      </div>

      <form method="POST" action="{{ route('center.expenses.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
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
          <label class="center-label">Expense Title / Particulars <span class="text-rose-500">*</span></label>
          <input type="text" id="expTitle" name="title" value="{{ old('title') }}" class="center-input" placeholder="e.g. Monthly Electricity Bill / Study Material Print" maxlength="180" required>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label class="center-label">Expense Category <span class="text-rose-500">*</span></label>
            <select id="expCategory" name="category" class="center-input" required>
              <option @selected(old('category', 'Center Rent') === 'Center Rent')>Center Rent</option>
              <option @selected(old('category') === 'Electricity & Internet')>Electricity &amp; Internet</option>
              <option @selected(old('category') === 'Faculty Honorarium')>Faculty Honorarium</option>
              <option @selected(old('category') === 'Study Material & Printing')>Study Material &amp; Printing</option>
              <option @selected(old('category') === 'Marketing & Banners')>Marketing &amp; Banners</option>
              <option @selected(old('category') === 'Housekeeping & Maintenance')>Housekeeping &amp; Maintenance</option>
              <option @selected(old('category') === 'Office Stationery')>Office Stationery</option>
              <option @selected(old('category') === 'Miscellaneous')>Miscellaneous</option>
            </select>
          </div>
          <div>
            <label class="center-label">Expense Date <span class="text-rose-500">*</span></label>
            <input type="date" id="expDate" name="expense_date" class="center-input" value="{{ old('expense_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required>
          </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label class="center-label">Amount (₹) <span class="text-rose-500">*</span></label>
            <input type="number" id="expAmount" name="amount" value="{{ old('amount') }}" class="center-input font-bold text-rose-600" placeholder="0" min="1" max="100000000" required>
          </div>
          <div>
            <label class="center-label">Payment Mode</label>
            <select id="expMode" name="payment_mode" class="center-input" required>
              <option @selected(old('payment_mode', 'Cash') === 'Cash')>Cash</option>
              <option @selected(old('payment_mode') === 'UPI / QR')>UPI / QR</option>
              <option @selected(old('payment_mode') === 'Bank Transfer / NEFT')>Bank Transfer / NEFT</option>
              <option @selected(old('payment_mode') === 'Cheque')>Cheque</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label class="center-label">Paid To / Vendor</label>
            <input type="text" id="expVendor" name="vendor" value="{{ old('vendor') }}" class="center-input" placeholder="Vendor or staff name" maxlength="150">
          </div>
          <div>
            <label class="center-label">Bill / Voucher No.</label>
            <input type="text" id="expVoucher" name="bill_number" value="{{ old('bill_number') }}" class="center-input" placeholder="e.g. VCH-2026-109" maxlength="100">
          </div>
        </div>

        <div>
          <label class="center-label">Attach Bill / Invoice (Optional)</label>
          <label class="flex cursor-pointer items-center justify-between rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-3 text-xs text-slate-500 transition hover:border-navy">
            <span id="billFileName"><i class="bi bi-paperclip mr-1.5"></i>Upload bill photo or PDF</span>
            <span class="rounded-lg bg-white px-2.5 py-1 text-[11px] font-semibold text-navy shadow-sm">Browse</span>
            <input type="file" name="attachment" accept=".pdf,image/*" class="hidden" onchange="updateBillFileName(this)">
          </label>
        </div>

        <div>
          <label class="center-label">Remarks / Description</label>
          <textarea name="remarks" rows="2" class="center-input" maxlength="2000" placeholder="Add brief notes for audit & datewise report...">{{ old('remarks') }}</textarea>
        </div>

        <button type="submit"
          class="flex w-full items-center justify-center gap-2 rounded-xl bg-navy px-4 py-3 text-xs font-bold uppercase tracking-wide text-white shadow-sm transition hover:bg-blue-950">
          <i class="bi bi-plus-circle-fill text-gold"></i> Save Expense Entry
        </button>
      </form>
    </div>

    <!-- Right Column: Monthly Breakdown + Recent Expenses -->
    <div class="space-y-6 xl:col-span-7">
      <!-- Category Breakdown Cards -->
      <div class="center-card p-5 sm:p-6">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-base font-bold text-navy">{{ now()->format('F') }} Expense Summary</h3>
            <p class="mt-0.5 text-xs text-slate-400">Total spent this month: <strong class="text-rose-600">₹{{ number_format($monthlyTotal) }}</strong></p>
          </div>
          <a href="{{ route('center.reports') }}" class="text-xs font-semibold text-navy hover:underline">Datewise Report →</a>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
          @php($categoryColors = ['bg-navy', 'bg-gold', 'bg-blue-500', 'bg-rose-500', 'bg-emerald-500', 'bg-violet-500'])
          @forelse ($categoryTotals as $category => $amount)
            @php($percentage = $monthlyTotal > 0 ? (int) round($amount / $monthlyTotal * 100) : 0)
            <div>
              <div class="mb-1 flex justify-between gap-3 text-xs">
                <span class="font-medium text-slate-600">{{ $category }}</span>
                <span class="shrink-0 font-bold text-navy">₹{{ number_format($amount) }}</span>
              </div>
              <div class="h-2 rounded-full bg-slate-100">
                <div class="h-full rounded-full {{ $categoryColors[$loop->index % count($categoryColors)] }}"
                  style="width: {{ $percentage }}%"></div>
              </div>
            </div>
          @empty
            <p class="text-xs text-slate-500">No expenses recorded this month.</p>
          @endforelse
        </div>
      </div>

      <!-- Recent Expense Entries -->
      <div class="center-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
          <div>
            <h3 class="text-base font-bold text-navy">Recent Expense Vouchers</h3>
            <p class="mt-0.5 text-xs text-slate-400">Latest center expenditure entries</p>
          </div>
          <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-600">Last 6 entries</span>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full min-w-[600px] text-left">
            <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400">
              <tr>
                <th class="px-5 py-3">Date &amp; Voucher</th>
                <th class="px-4 py-3">Particulars</th>
                <th class="px-4 py-3">Category</th>
                <th class="px-4 py-3">Mode</th>
                <th class="px-5 py-3 text-right">Amount</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
              @forelse ($expenses as $expense)
                <tr class="hover:bg-slate-50/70">
                  <td class="px-5 py-3.5">
                    <p class="font-bold text-navy">{{ $expense->expense_date->format('d M Y') }}</p>
                    <p class="text-[10px] text-slate-400">{{ $expense->bill_number ?: $expense->voucher_number }}</p>
                  </td>
                  <td class="px-4 py-3.5">
                    <p class="font-semibold text-slate-800">{{ $expense->title }}</p>
                    <p class="text-[10px] text-slate-400">Paid to: {{ $expense->vendor ?: '—' }}</p>
                  </td>
                  <td class="px-4 py-3.5">
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-semibold text-slate-700">{{ $expense->category }}</span>
                  </td>
                  <td class="px-4 py-3.5 text-slate-600">{{ $expense->payment_mode }}</td>
                  <td class="px-5 py-3.5 text-right font-extrabold text-rose-600">-₹{{ number_format($expense->amount) }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="px-5 py-8 text-center text-slate-500">No expenses have been recorded yet.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  function updateBillFileName(input) {
    if (input.files && input.files[0]) {
      document.getElementById('billFileName').textContent = input.files[0].name;
    }
  }
</script>
@endpush
