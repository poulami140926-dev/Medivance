@extends('layouts.center')

@section('title', 'Fee Payments | Medivance Center Panel')
@section('breadcrumb', 'PAYMENTS')
@section('page_title', 'Fee Payment & Collection')

@section('content')
  <!-- Top Metrics -->
  <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="center-card p-5">
      <p class="text-xs font-semibold text-slate-500">Today's Total Collection</p>
      <h3 class="mt-2 text-2xl font-extrabold text-navy">₹1,56,000</h3>
      <p class="mt-2 text-[11px] font-semibold text-emerald-600">11 receipts generated today</p>
    </div>
    <div class="center-card p-5">
      <p class="text-xs font-semibold text-slate-500">Admission Fee Income (Dec)</p>
      <h3 class="mt-2 text-2xl font-extrabold text-navy">₹2,16,000</h3>
      <p class="mt-2 text-[11px] text-slate-400">From 42 new admissions</p>
    </div>
    <div class="center-card p-5">
      <p class="text-xs font-semibold text-slate-500">Course Fee Income (Dec)</p>
      <h3 class="mt-2 text-2xl font-extrabold text-navy">₹10,48,000</h3>
      <p class="mt-2 text-[11px] text-slate-400">Tuition &amp; installments</p>
    </div>
    <div class="center-card p-5">
      <p class="text-xs font-semibold text-slate-500">Pending Installments</p>
      <h3 class="mt-2 text-2xl font-extrabold text-rose-600">₹2,18,000</h3>
      <p class="mt-2 text-[11px] text-slate-400">19 students with due balance</p>
    </div>
  </section>

  <!-- Main Grid: Collect Fee Form + Recent Transactions -->
  <section class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-12">
    <!-- Quick Collect Payment Form -->
    <div class="center-card p-5 sm:p-6 xl:col-span-5">
      <div class="flex items-center justify-between border-b border-slate-100 pb-4">
        <div>
          <h3 class="text-base font-extrabold text-navy">Collect Student Fee</h3>
          <p class="mt-0.5 text-xs text-slate-400">Record admission fee or course installment</p>
        </div>
        <span class="rounded-lg bg-gold/25 px-2.5 py-1 text-[10px] font-bold text-navy">New Receipt</span>
      </div>

      <form onsubmit="event.preventDefault(); showCenterToast('Demo: Fee payment recorded & receipt ready'); openReceiptModal('Ananya Chatterjee', 'NEET Target', 'Course Fee (2nd Installment)', '₹30,000', 'UPI / QR', 'RCP-2026-8842', '10 Dec 2026');" class="mt-5 space-y-4">
        <div>
          <label class="center-label">Select Student / Search Roll No.</label>
          <select class="center-input">
            <option>MED-2026-0486 · Ananya Chatterjee (NEET Target · Due ₹30,000)</option>
            <option>MED-2026-0483 · Subhamay Mondal (NEET Repeater · Due ₹35,000)</option>
            <option>MED-2026-0481 · Arjun Chakraborty (JEE Target · Due ₹20,000)</option>
            <option>MED-2026-0478 · Ritwik Paul (NEET Achiever · Due ₹25,000)</option>
          </select>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label class="center-label">Fee Head / Type</label>
            <select class="center-input">
              <option>Course Fee (Installment)</option>
              <option>Admission Fee</option>
              <option>Admission + Course Fee</option>
              <option>Study Material / Test Series</option>
            </select>
          </div>
          <div>
            <label class="center-label">Payment Date</label>
            <input type="date" class="center-input" value="2026-12-10">
          </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label class="center-label">Amount Paying (₹)</label>
            <input type="number" class="center-input font-bold text-navy" value="30000" min="1">
          </div>
          <div>
            <label class="center-label">Payment Mode</label>
            <select class="center-input">
              <option>UPI / QR</option>
              <option>Cash</option>
              <option>Card / POS</option>
              <option>Bank Transfer / NEFT</option>
            </select>
          </div>
        </div>

        <div>
          <label class="center-label">Transaction / Reference ID</label>
          <input type="text" class="center-input" placeholder="e.g. UPI-9948271042" value="UPI-9948271042">
        </div>

        <div>
          <label class="center-label">Remarks (Optional)</label>
          <input type="text" class="center-input" placeholder="Installment note or collector remarks">
        </div>

        <button type="submit"
          class="flex w-full items-center justify-center gap-2 rounded-xl bg-gold px-4 py-3 text-xs font-extrabold uppercase tracking-wide text-navy shadow-sm transition hover:bg-yellow-400">
          <i class="bi bi-check-circle-fill"></i> Record Payment &amp; Preview Receipt
        </button>
      </form>
    </div>

    <!-- Payment Ledger Table -->
    <div class="center-card overflow-hidden xl:col-span-7">
      <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center">
        <div>
          <h3 class="text-base font-bold text-navy">Recent Fee Receipts</h3>
          <p class="mt-0.5 text-xs text-slate-400">Admission fees &amp; course fee payments</p>
        </div>
        <div class="flex flex-wrap gap-2">
          <select id="payTypeFilter" onchange="filterPayments()" class="center-input w-auto py-1.5 text-xs">
            <option value="all">All Fee Types</option>
            <option value="Admission Fee">Admission Fee</option>
            <option value="Course Fee">Course Fee</option>
          </select>
          <select id="payModeFilter" onchange="filterPayments()" class="center-input w-auto py-1.5 text-xs">
            <option value="all">All Modes</option>
            <option value="UPI / QR">UPI / QR</option>
            <option value="Cash">Cash</option>
            <option value="Card / POS">Card / POS</option>
            <option value="Bank / NEFT">Bank / NEFT</option>
          </select>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full min-w-[660px] text-left">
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
            @php
              $payments = [
                ['RCP-2026-8841', '10 Dec 2026', 'Ananya Chatterjee', 'NEET Target', 'Admission Fee', 'UPI / QR', '₹5,000'],
                ['RCP-2026-8840', '10 Dec 2026', 'Ananya Chatterjee', 'NEET Target', 'Course Fee', 'UPI / QR', '₹30,000'],
                ['RCP-2026-8839', '10 Dec 2026', 'Rohan Sen', 'JEE Achiever', 'Course Fee', 'Bank / NEFT', '₹55,000'],
                ['RCP-2026-8838', '10 Dec 2026', 'Rohan Sen', 'JEE Achiever', 'Admission Fee', 'Cash', '₹5,000'],
                ['RCP-2026-8837', '09 Dec 2026', 'Sritama Roy', 'Foundation (Class IX)', 'Course Fee', 'UPI / QR', '₹12,000'],
                ['RCP-2026-8836', '08 Dec 2026', 'Subhamay Mondal', 'NEET Repeater', 'Course Fee', 'Card / POS', '₹40,000'],
                ['RCP-2026-8835', '08 Dec 2026', 'Ishita Mukherjee', 'Board Excellence', 'Admission Fee', 'Cash', '₹3,000'],
              ];
            @endphp

            @foreach ($payments as [$rcp, $date, $student, $course, $head, $mode, $amt])
              <tr class="pay-row hover:bg-slate-50/70" data-type="{{ $head }}" data-mode="{{ $mode }}">
                <td class="px-5 py-3.5">
                  <p class="font-bold text-navy">{{ $rcp }}</p>
                  <p class="text-[10px] text-slate-400">{{ $date }}</p>
                </td>
                <td class="px-4 py-3.5">
                  <p class="font-semibold text-slate-800">{{ $student }}</p>
                  <p class="text-[10px] text-slate-400">{{ $course }}</p>
                </td>
                <td class="px-4 py-3.5">
                  <span class="rounded-full {{ $head === 'Admission Fee' ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700' }} px-2.5 py-1 text-[10px] font-bold">
                    {{ $head }}
                  </span>
                </td>
                <td class="px-4 py-3.5 text-slate-600">{{ $mode }}</td>
                <td class="px-4 py-3.5 text-right font-extrabold text-emerald-600">{{ $amt }}</td>
                <td class="px-5 py-3.5 text-right">
                  <button type="button"
                    onclick="openReceiptModal('{{ $student }}', '{{ $course }}', '{{ $head }}', '{{ $amt }}', '{{ $mode }}', '{{ $rcp }}', '{{ $date }}')"
                    class="rounded-lg border border-slate-200 px-2.5 py-1 text-[11px] font-semibold text-navy hover:bg-navy hover:text-white">
                    <i class="bi bi-receipt"></i> View
                  </button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- Receipt Preview Modal -->
  <div id="receiptModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-[1px]">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
      <div class="flex items-start justify-between border-b border-slate-100 pb-4">
        <div>
          <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Medivance Education · Arambagh</p>
          <h3 class="mt-1 text-lg font-extrabold text-navy">Fee Payment Receipt</h3>
        </div>
        <button type="button" onclick="closeReceiptModal()" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-navy">
          <i class="bi bi-x-lg"></i>
        </button>
      </div>

      <div class="mt-4 space-y-2.5 rounded-xl bg-slate-50 p-4 text-xs">
        <div class="flex justify-between"><span class="text-slate-500">Receipt No</span><strong id="rcpNo" class="text-navy">—</strong></div>
        <div class="flex justify-between"><span class="text-slate-500">Date</span><strong id="rcpDate" class="text-slate-700">—</strong></div>
        <div class="flex justify-between"><span class="text-slate-500">Student Name</span><strong id="rcpStudent" class="text-navy">—</strong></div>
        <div class="flex justify-between"><span class="text-slate-500">Course</span><strong id="rcpCourse" class="text-slate-700">—</strong></div>
        <div class="flex justify-between"><span class="text-slate-500">Fee Head</span><strong id="rcpHead" class="text-slate-700">—</strong></div>
        <div class="flex justify-between"><span class="text-slate-500">Payment Mode</span><strong id="rcpMode" class="text-slate-700">—</strong></div>
        <div class="flex justify-between border-t border-slate-200 pt-2.5 text-sm font-extrabold text-navy">
          <span>Amount Received</span>
          <span id="rcpAmount" class="text-emerald-600">—</span>
        </div>
      </div>

      <div class="mt-5 flex justify-end gap-2">
        <button type="button" onclick="closeReceiptModal()"
          class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
          Close
        </button>
        <button type="button" onclick="window.print()"
          class="rounded-xl bg-gold px-4 py-2 text-xs font-bold text-navy hover:bg-yellow-400">
          <i class="bi bi-printer mr-1"></i> Print Receipt
        </button>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  function filterPayments() {
    const type = document.getElementById('payTypeFilter').value;
    const mode = document.getElementById('payModeFilter').value;
    document.querySelectorAll('.pay-row').forEach(row => {
      const okType = type === 'all' || row.dataset.type === type;
      const okMode = mode === 'all' || row.dataset.mode === mode;
      row.style.display = (okType && okMode) ? '' : 'none';
    });
  }

  function openReceiptModal(student, course, head, amt, mode, no, date) {
    document.getElementById('rcpNo').textContent = no;
    document.getElementById('rcpDate').textContent = date;
    document.getElementById('rcpStudent').textContent = student;
    document.getElementById('rcpCourse').textContent = course;
    document.getElementById('rcpHead').textContent = head;
    document.getElementById('rcpMode').textContent = mode;
    document.getElementById('rcpAmount').textContent = amt;
    const modal = document.getElementById('receiptModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function closeReceiptModal() {
    const modal = document.getElementById('receiptModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }
</script>
@endpush
