@extends('layouts.center')

@section('title', 'Fee Payments | Medivance Center Panel')
@section('breadcrumb', 'PAYMENTS')
@section('page_title', 'Fee Payment & Collection')

@section('content')
  @if (session('status'))
    <div role="status" class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">
      <span>{{ session('status') }}</span>
      @if (session('created_receipt_id'))
        <a href="{{ route('center.receipts.show', session('created_receipt_id')) }}" target="_blank" rel="noopener" class="font-bold underline">
          View receipt
        </a>
      @endif
    </div>
  @endif

  @if ($errors->any())
    <div role="alert" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">
      <p class="font-bold">Please correct the following:</p>
      <ul class="mt-1 list-inside list-disc">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="center-card p-5">
      <p class="text-xs font-semibold text-slate-500">Today's Collection</p>
      <h3 class="mt-2 text-2xl font-extrabold text-navy">
        @include('center.currency-icon', ['size' => 'inline-block h-5 w-5 align-[-3px]'])
        {{ number_format($todayCollection) }}
      </h3>
      <p class="mt-2 text-[11px] font-semibold text-emerald-600">{{ $todayReceiptCount }} receipts today</p>
    </div>
    <div class="center-card p-5">
      <p class="text-xs font-semibold text-slate-500">Collection This Month</p>
      <h3 class="mt-2 text-2xl font-extrabold text-navy">
        @include('center.currency-icon', ['size' => 'inline-block h-5 w-5 align-[-3px]'])
        {{ number_format($monthCollection) }}
      </h3>
      <p class="mt-2 text-[11px] text-slate-400">Across all recorded receipts</p>
    </div>
    <div class="center-card p-5">
      <p class="text-xs font-semibold text-slate-500">Pending Invoice Balance</p>
      <h3 class="mt-2 text-2xl font-extrabold text-rose-600">
        @include('center.currency-icon', ['size' => 'inline-block h-5 w-5 align-[-3px]'])
        {{ number_format($pendingCollection) }}
      </h3>
      <p class="mt-2 text-[11px] text-slate-400">{{ $invoices->count() }} invoices with balance due</p>
    </div>
    <div class="center-card p-5">
      <p class="text-xs font-semibold text-slate-500">Receipts Recorded</p>
      <h3 class="mt-2 text-2xl font-extrabold text-navy">{{ number_format($receipts->count()) }}</h3>
      <p class="mt-2 text-[11px] text-slate-400">All student fee receipts</p>
    </div>
  </section>

  <section class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-12">
    <div class="center-card p-5 sm:p-6 xl:col-span-5">
      <div class="flex items-center justify-between border-b border-slate-100 pb-4">
        <div>
          <h3 class="text-base font-extrabold text-navy">Collect Student Fee</h3>
          <p class="mt-0.5 text-xs text-slate-400">Record a payment against an invoice with an outstanding balance.</p>
        </div>
        <span class="rounded-lg bg-gold/25 px-2.5 py-1 text-[10px] font-bold text-navy">New Receipt</span>
      </div>

      <form method="POST" action="{{ route('center.payments.store') }}" class="mt-5 space-y-4">
        @csrf
        <div>
          <label for="paymentInvoice" class="center-label">Student &amp; Course Invoice <span class="text-rose-500">*</span></label>
          <select id="paymentInvoice" name="invoice_id" class="center-input" required>
            <option value="">Select an invoice with balance due</option>
            @foreach ($invoices as $invoice)
              <option value="{{ $invoice->id }}" data-balance="{{ $invoice->balance_amount }}" @selected((string) old('invoice_id', $selectedInvoiceId) === (string) $invoice->id)>
                {{ $invoice->invoice_number }} · {{ $invoice->student->student_code }} · {{ $invoice->student->student_name }} · {{ $invoice->course_name }} · Due INR {{ number_format($invoice->balance_amount) }}
              </option>
            @endforeach
          </select>
          <p id="paymentDueHint" class="mt-1.5 text-[10px] font-semibold text-rose-600" aria-live="polite"></p>
          @if ($invoices->isEmpty())
            <p class="mt-1.5 text-[10px] text-slate-500">There are no unpaid invoices to collect right now.</p>
          @endif
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label for="paymentFeeHead" class="center-label">Fee Head <span class="text-rose-500">*</span></label>
            <select id="paymentFeeHead" name="fee_head" class="center-input" required>
              @foreach (['Course Fee', 'Admission Fee', 'Admission + Course Fee'] as $feeHead)
                <option value="{{ $feeHead }}" @selected(old('fee_head', 'Course Fee') === $feeHead)>{{ $feeHead }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label for="paymentDate" class="center-label">Payment Date <span class="text-rose-500">*</span></label>
            <input id="paymentDate" type="date" name="receipt_date" value="{{ old('receipt_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" class="center-input" required>
          </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label for="paymentAmount" class="center-label">Amount Received <span class="text-rose-500">*</span></label>
            <input id="paymentAmount" type="number" name="amount" value="{{ old('amount') }}" min="1" max="10000000" class="center-input font-bold text-navy" placeholder="Enter amount" required>
          </div>
          <div>
            <label for="paymentMode" class="center-label">Payment Mode <span class="text-rose-500">*</span></label>
            <select id="paymentMode" name="payment_mode" class="center-input" required>
              @foreach (['UPI / QR', 'Cash', 'Card / POS', 'Bank / NEFT'] as $mode)
                <option value="{{ $mode }}" @selected(old('payment_mode', 'UPI / QR') === $mode)>{{ $mode }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div>
          <label for="paymentReference" class="center-label">Transaction / Reference ID</label>
          <input id="paymentReference" type="text" name="transaction_reference" value="{{ old('transaction_reference') }}" maxlength="100" class="center-input" placeholder="Optional transaction reference">
        </div>

        <div>
          <label for="paymentRemarks" class="center-label">Remarks</label>
          <input id="paymentRemarks" type="text" name="remarks" value="{{ old('remarks') }}" maxlength="1000" class="center-input" placeholder="Optional payment note">
        </div>

        <button type="submit" @disabled($invoices->isEmpty())
          class="flex w-full items-center justify-center gap-2 rounded-xl bg-gold px-4 py-3 text-xs font-extrabold uppercase tracking-wide text-navy shadow-sm transition hover:bg-yellow-400 disabled:cursor-not-allowed disabled:opacity-50">
          <i class="bi bi-receipt-cutoff"></i> Record Payment &amp; Generate Receipt
        </button>
      </form>
    </div>

    <div class="center-card overflow-hidden xl:col-span-7">
      <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center">
        <div>
          <h3 class="text-base font-bold text-navy">All Fee Receipts</h3>
          <p class="mt-0.5 text-xs text-slate-400">Registration, admission, and later fee payments.</p>
        </div>
        <div class="flex flex-wrap gap-2">
          <select id="receiptTypeFilter" onchange="filterReceipts()" class="center-input w-auto py-1.5 text-xs">
            <option value="all">All Fee Heads</option>
            <option value="Course Fee">Course Fee</option>
            <option value="Admission Fee">Admission Fee</option>
            <option value="Admission + Course Fee">Admission + Course Fee</option>
          </select>
          <select id="receiptModeFilter" onchange="filterReceipts()" class="center-input w-auto py-1.5 text-xs">
            <option value="all">All Modes</option>
            @foreach (['UPI / QR', 'Cash', 'Card / POS', 'Bank / NEFT'] as $mode)
              <option value="{{ $mode }}">{{ $mode }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full min-w-[700px] text-left">
          <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400">
            <tr>
              <th class="px-5 py-3">Receipt &amp; Date</th>
              <th class="px-4 py-3">Student &amp; Course</th>
              <th class="px-4 py-3">Fee Head</th>
              <th class="px-4 py-3">Mode</th>
              <th class="px-4 py-3 text-right">Amount</th>
              <th class="px-5 py-3 text-right">Receipt</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-xs">
            @forelse ($receipts as $receipt)
              <tr class="receipt-row hover:bg-slate-50/70" data-type="{{ $receipt->fee_head }}" data-mode="{{ $receipt->payment_mode }}">
                <td class="px-5 py-3.5">
                  <p class="font-bold text-navy">{{ $receipt->receipt_number }}</p>
                  <p class="text-[10px] text-slate-400">{{ $receipt->receipt_date->format('d M Y') }}</p>
                  @if ($receipt->remarks)
                    <p class="mt-0.5 max-w-[180px] truncate text-[10px] text-slate-500">{{ $receipt->remarks }}</p>
                  @endif
                </td>
                <td class="px-4 py-3.5">
                  <p class="font-semibold text-slate-800">{{ $receipt->student->student_name }}</p>
                  <p class="text-[10px] text-slate-400">{{ $receipt->student->student_code }} · {{ $receipt->invoice->course_name }}</p>
                </td>
                <td class="px-4 py-3.5">
                  <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold text-blue-700">{{ $receipt->fee_head }}</span>
                </td>
                <td class="px-4 py-3.5 text-slate-600">{{ $receipt->payment_mode }}</td>
                <td class="px-4 py-3.5 text-right font-extrabold text-emerald-600">INR {{ number_format($receipt->amount) }}</td>
                <td class="px-5 py-3.5 text-right">
                  <a href="{{ route('center.receipts.show', $receipt) }}" target="_blank" rel="noopener"
                    class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-2.5 py-1.5 text-[11px] font-semibold text-navy hover:bg-navy hover:text-white">
                    <i class="bi bi-file-earmark-pdf"></i> View
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-5 py-10 text-center text-slate-500">No fee receipts have been generated yet.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  function updateInvoiceDue() {
    const invoice = document.getElementById('paymentInvoice').selectedOptions[0];
    const balance = Number(invoice?.dataset.balance || 0);
    const amount = document.getElementById('paymentAmount');
    amount.max = balance || 10000000;
    document.getElementById('paymentDueHint').textContent = balance
      ? `Outstanding balance: INR ${new Intl.NumberFormat('en-IN').format(balance)}`
      : '';
  }

  function filterReceipts() {
    const type = document.getElementById('receiptTypeFilter').value;
    const mode = document.getElementById('receiptModeFilter').value;
    document.querySelectorAll('.receipt-row').forEach(row => {
      const matchesType = type === 'all' || row.dataset.type === type;
      const matchesMode = mode === 'all' || row.dataset.mode === mode;
      row.style.display = matchesType && matchesMode ? '' : 'none';
    });
  }

  document.getElementById('paymentInvoice').addEventListener('change', updateInvoiceDue);
  updateInvoiceDue();
</script>
@endpush
