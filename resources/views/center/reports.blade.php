@extends('layouts.center')

@section('title', 'Datewise Expense & Income Report | Medivance Center Panel')
@section('breadcrumb', 'REPORT')
@section('page_title', 'Datewise Income & Expense Report')

@section('content')
  <!-- Top Financial Summary Strip -->
  <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="center-card p-5">
      <div class="flex items-center justify-between">
        <p class="text-xs font-semibold text-slate-500">Total Fee Income</p>
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
          <i class="bi bi-arrow-down-left-circle-fill text-base"></i>
        </span>
      </div>
      <h3 class="mt-2.5 text-2xl font-extrabold text-emerald-600">₹12,64,000</h3>
      <div class="mt-2 flex flex-wrap gap-2 text-[10px] font-semibold">
        <span class="rounded-md bg-blue-50 px-2 py-0.5 text-blue-700">Admission: ₹2,16,000</span>
        <span class="rounded-md bg-emerald-50 px-2 py-0.5 text-emerald-700">Course Fee: ₹10,48,000</span>
      </div>
    </div>

    <div class="center-card p-5">
      <div class="flex items-center justify-between">
        <p class="text-xs font-semibold text-slate-500">Total Center Expenses</p>
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
          <i class="bi bi-arrow-up-right-circle-fill text-base"></i>
        </span>
      </div>
      <h3 class="mt-2.5 text-2xl font-extrabold text-rose-600">₹2,84,500</h3>
      <p class="mt-2 text-[11px] text-slate-400">Rent, faculty payouts, utilities &amp; print</p>
    </div>

    <div class="center-card border-navy/15 bg-gradient-to-br from-[#0b2347] to-[#133569] p-5 text-white">
      <div class="flex items-center justify-between">
        <p class="text-xs font-semibold text-slate-300">Net Center Surplus</p>
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 text-gold">
          <i class="bi bi-wallet2 text-base"></i>
        </span>
      </div>
      <h3 class="mt-2.5 text-2xl font-extrabold text-gold">+₹9,79,500</h3>
      <p class="mt-2 text-[11px] text-slate-300">77.5% net operating margin</p>
    </div>

    <div class="center-card p-5">
      <div class="flex items-center justify-between">
        <p class="text-xs font-semibold text-slate-500">Period Range</p>
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
          <i class="bi bi-calendar-range text-base"></i>
        </span>
      </div>
      <h3 class="mt-2.5 text-lg font-extrabold text-navy">01 Dec – 10 Dec 2026</h3>
      <p class="mt-2 text-[11px] text-slate-400">Showing datewise cashflow ledger</p>
    </div>
  </section>

  <!-- Filter Bar & View Switcher -->
  <section class="center-card no-print mt-6 p-5">
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-6">
      <div>
        <label class="center-label">From Date</label>
        <input type="date" id="repDateFrom" value="2026-12-01" class="center-input py-2 text-xs">
      </div>
      <div>
        <label class="center-label">To Date</label>
        <input type="date" id="repDateTo" value="2026-12-10" class="center-input py-2 text-xs">
      </div>
      <div>
        <label class="center-label">Entry Type</label>
        <select id="repTypeFilter" onchange="filterReportRows()" class="center-input py-2 text-xs">
          <option value="all">All (Income &amp; Expense)</option>
          <option value="income">Income Only (Admission / Course Fee)</option>
          <option value="admission">Admission Fee Only</option>
          <option value="course">Course Fee Only</option>
          <option value="expense">Expense Only</option>
        </select>
      </div>
      <div>
        <label class="center-label">Search Student / Vendor</label>
        <input type="text" id="repSearch" oninput="filterReportRows()" placeholder="Name, course, voucher..." class="center-input py-2 text-xs">
      </div>
      <div class="flex items-end gap-2 xl:col-span-2">
        <button type="button" onclick="showCenterToast('Report filters applied for 01–10 Dec 2026')"
          class="flex-1 rounded-xl bg-navy px-4 py-2.5 text-xs font-bold text-white hover:bg-blue-950">
          <i class="bi bi-funnel mr-1"></i> Apply Filter
        </button>
        <button type="button" onclick="window.print()"
          class="rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-navy hover:bg-slate-50">
          <i class="bi bi-printer mr-1"></i> Print
        </button>
        <button type="button" onclick="showCenterToast('Demo: Exporting Datewise Report CSV')"
          class="rounded-xl bg-gold px-3.5 py-2.5 text-xs font-bold text-navy hover:bg-yellow-400">
          <i class="bi bi-download mr-1"></i> Export
        </button>
      </div>
    </div>

    <!-- Toggle: Detailed Datewise Ledger vs Datewise Daily Summary -->
    <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
      <div class="inline-flex rounded-xl bg-slate-100 p-1">
        <button type="button" id="tabDetailedBtn" onclick="switchReportTab('detailed')"
          class="rounded-lg bg-white px-4 py-1.5 text-xs font-bold text-navy shadow-sm">
          Datewise Detailed Ledger
        </button>
        <button type="button" id="tabSummaryBtn" onclick="switchReportTab('summary')"
          class="rounded-lg px-4 py-1.5 text-xs font-semibold text-slate-600 hover:text-navy">
          Datewise Daily Summary
        </button>
      </div>

      <div class="flex flex-wrap items-center gap-4 text-[11px]">
        <span class="inline-flex items-center gap-1.5 font-semibold text-blue-700">
          <span class="h-2 w-2 rounded-full bg-blue-600"></span> Admission Fee
        </span>
        <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-700">
          <span class="h-2 w-2 rounded-full bg-emerald-600"></span> Course Fee
        </span>
        <span class="inline-flex items-center gap-1.5 font-semibold text-rose-600">
          <span class="h-2 w-2 rounded-full bg-rose-600"></span> Center Expense
        </span>
      </div>
    </div>
  </section>

  <!-- VIEW 1: DATEWISE DETAILED LEDGER -->
  <section id="reportDetailedPanel" class="center-card mt-6 overflow-hidden">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
      <div>
        <h3 class="text-base font-bold text-navy">Datewise Expense &amp; Fee Income Statement</h3>
        <p class="mt-0.5 text-xs text-slate-400">Itemized datewise transactions for Admission Fees, Course Fees, and Center Expenses</p>
      </div>
      <span class="rounded-full bg-slate-100 px-3 py-1 text-[11px] font-bold text-slate-600">12 Recent Entries</span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[880px] text-left">
        <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400">
          <tr>
            <th class="px-5 py-3.5">Date &amp; Ref No.</th>
            <th class="px-4 py-3.5">Particulars (Student / Vendor)</th>
            <th class="px-4 py-3.5">Head / Type</th>
            <th class="px-4 py-3.5">Course / Category</th>
            <th class="px-4 py-3.5">Mode</th>
            <th class="px-4 py-3.5 text-right">Income (+₹)</th>
            <th class="px-5 py-3.5 text-right">Expense (-₹)</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-xs">
          @php
            $ledger = [
              ['10 Dec 2026', 'RCP-8841', 'Ananya Chatterjee', 'Admission Fee (New Registration)', 'admission', 'Admission Fee', 'NEET Target', 'UPI / QR', 5000, 0],
              ['10 Dec 2026', 'RCP-8840', 'Ananya Chatterjee', 'Course Fee · 1st Installment', 'course', 'Course Fee', 'NEET Target', 'UPI / QR', 30000, 0],
              ['10 Dec 2026', 'RCP-8839', 'Rohan Sen', 'Course Fee · Lump Sum', 'course', 'Course Fee', 'JEE Achiever', 'Bank / NEFT', 55000, 0],
              ['10 Dec 2026', 'RCP-8838', 'Rohan Sen', 'Admission Fee (New Registration)', 'admission', 'Admission Fee', 'JEE Achiever', 'Cash', 5000, 0],
              ['10 Dec 2026', 'VCH-108', 'Print House Arambagh', 'NEET Test Series Booklet Printing', 'expense', 'Expense', 'Study Material & Printing', 'UPI / QR', 0, 12500],
              ['10 Dec 2026', 'VCH-107', 'WBSEDCL', 'Electricity Bill (Main Wing)', 'expense', 'Expense', 'Electricity & Internet', 'Bank Transfer', 0, 4900],
              ['10 Dec 2026', 'VCH-106', 'Saha Stationers', 'Whiteboard Markers & Paper', 'expense', 'Expense', 'Office Stationery', 'Cash', 0, 2000],
              ['09 Dec 2026', 'RCP-8837', 'Sritama Roy', 'Course Fee · Annual Plan', 'course', 'Course Fee', 'Foundation (Class IX)', 'UPI / QR', 12000, 0],
              ['09 Dec 2026', 'VCH-105', 'Dr. A. Sen', 'Guest Biology Seminar Honorarium', 'expense', 'Expense', 'Faculty Honorarium', 'Bank Transfer', 0, 16000],
              ['08 Dec 2026', 'RCP-8836', 'Subhamay Mondal', 'Course Fee · 1st Installment', 'course', 'Course Fee', 'NEET Repeater', 'Card / POS', 40000, 0],
              ['08 Dec 2026', 'RCP-8835', 'Ishita Mukherjee', 'Admission Fee (New Registration)', 'admission', 'Admission Fee', 'Board Excellence', 'Cash', 3000, 0],
              ['08 Dec 2026', 'VCH-104', 'Pixel Graphics', 'Hooghly Admission Banners & Flex', 'expense', 'Expense', 'Marketing & Banners', 'UPI / QR', 0, 14500],
            ];
          @endphp

          @foreach ($ledger as [$date, $ref, $party, $desc, $kind, $badge, $cat, $mode, $inc, $exp])
            <tr class="report-row hover:bg-slate-50/70"
              data-kind="{{ $kind }}"
              data-search="{{ strtolower($date . ' ' . $ref . ' ' . $party . ' ' . $desc . ' ' . $cat) }}">
              <td class="px-5 py-3.5">
                <p class="font-bold text-navy">{{ $date }}</p>
                <p class="text-[10px] font-semibold text-slate-400">{{ $ref }}</p>
              </td>
              <td class="px-4 py-3.5">
                <p class="font-bold text-slate-800">{{ $party }}</p>
                <p class="text-[10px] text-slate-400">{{ $desc }}</p>
              </td>
              <td class="px-4 py-3.5">
                @if ($kind === 'admission')
                  <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold text-blue-700">{{ $badge }}</span>
                @elseif ($kind === 'course')
                  <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700">{{ $badge }}</span>
                @else
                  <span class="rounded-full bg-rose-50 px-2.5 py-1 text-[10px] font-bold text-rose-600">{{ $badge }}</span>
                @endif
              </td>
              <td class="px-4 py-3.5 font-medium text-slate-700">{{ $cat }}</td>
              <td class="px-4 py-3.5 text-slate-500">{{ $mode }}</td>
              <td class="px-4 py-3.5 text-right font-extrabold {{ $inc > 0 ? 'text-emerald-600' : 'text-slate-300' }}">
                {{ $inc > 0 ? '+₹' . number_format($inc) : '—' }}
              </td>
              <td class="px-5 py-3.5 text-right font-extrabold {{ $exp > 0 ? 'text-rose-600' : 'text-slate-300' }}">
                {{ $exp > 0 ? '-₹' . number_format($exp) : '—' }}
              </td>
            </tr>
          @endforeach
        </tbody>
        <tfoot class="border-t-2 border-slate-200 bg-slate-50 text-xs font-extrabold text-navy">
          <tr>
            <td colspan="5" class="px-5 py-3.5 text-right uppercase tracking-wider text-slate-500">Shown Entries Subtotal</td>
            <td class="px-4 py-3.5 text-right text-emerald-700">+₹1,50,000</td>
            <td class="px-5 py-3.5 text-right text-rose-600">-₹49,900</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </section>

  <!-- VIEW 2: DATEWISE DAILY SUMMARY -->
  <section id="reportSummaryPanel" class="center-card mt-6 hidden overflow-hidden">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
      <div>
        <h3 class="text-base font-bold text-navy">Datewise Daily Net Summary</h3>
        <p class="mt-0.5 text-xs text-slate-400">Day-by-day totals splitting Admission Fee Income, Course Fee Income, and Center Expenses</p>
      </div>
      <span class="rounded-full bg-navy/5 px-3 py-1 text-[11px] font-bold text-navy">10 Days Breakdown</span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[780px] text-left">
        <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400">
          <tr>
            <th class="px-5 py-3.5">Date</th>
            <th class="px-4 py-3.5 text-right">Admission Fee</th>
            <th class="px-4 py-3.5 text-right">Course Fee</th>
            <th class="px-4 py-3.5 text-right">Total Income</th>
            <th class="px-4 py-3.5 text-right">Total Expense</th>
            <th class="px-5 py-3.5 text-right">Net Day Balance</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-xs">
          @php
            $dailyRows = [
              ['10 Dec 2026', 32000, 124000, 19400],
              ['09 Dec 2026', 18000, 103000, 16000],
              ['08 Dec 2026', 25000, 123000, 24500],
              ['07 Dec 2026', 10000, 61500, 9800],
              ['06 Dec 2026', 28000, 106000, 28000],
              ['05 Dec 2026', 15000, 74000, 12200],
              ['04 Dec 2026', 22000, 90000, 18500],
            ];
          @endphp

          @foreach ($dailyRows as [$dDate, $adm, $crs, $exp])
            @php
              $totInc = $adm + $crs;
              $net = $totInc - $exp;
            @endphp
            <tr class="hover:bg-slate-50/70">
              <td class="px-5 py-3.5 font-bold text-navy">{{ $dDate }}</td>
              <td class="px-4 py-3.5 text-right font-semibold text-blue-700">₹{{ number_format($adm) }}</td>
              <td class="px-4 py-3.5 text-right font-semibold text-emerald-700">₹{{ number_format($crs) }}</td>
              <td class="px-4 py-3.5 text-right font-extrabold text-emerald-600">+₹{{ number_format($totInc) }}</td>
              <td class="px-4 py-3.5 text-right font-extrabold text-rose-600">-₹{{ number_format($exp) }}</td>
              <td class="px-5 py-3.5 text-right font-extrabold text-navy">+₹{{ number_format($net) }}</td>
            </tr>
          @endforeach
        </tbody>
        <tfoot class="border-t-2 border-slate-200 bg-slate-50 text-xs font-extrabold text-navy">
          <tr>
            <td class="px-5 py-3.5">7-Day Total</td>
            <td class="px-4 py-3.5 text-right text-blue-700">₹1,50,000</td>
            <td class="px-4 py-3.5 text-right text-emerald-700">₹6,81,500</td>
            <td class="px-4 py-3.5 text-right text-emerald-600">+₹8,31,500</td>
            <td class="px-4 py-3.5 text-right text-rose-600">-₹1,28,400</td>
            <td class="px-5 py-3.5 text-right text-navy">+₹7,03,100</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  function switchReportTab(tab) {
    const detailed = document.getElementById('reportDetailedPanel');
    const summary = document.getElementById('reportSummaryPanel');
    const btnDet = document.getElementById('tabDetailedBtn');
    const btnSum = document.getElementById('tabSummaryBtn');

    if (tab === 'detailed') {
      detailed.classList.remove('hidden');
      summary.classList.add('hidden');
      btnDet.className = 'rounded-lg bg-white px-4 py-1.5 text-xs font-bold text-navy shadow-sm';
      btnSum.className = 'rounded-lg px-4 py-1.5 text-xs font-semibold text-slate-600 hover:text-navy';
    } else {
      detailed.classList.add('hidden');
      summary.classList.remove('hidden');
      btnSum.className = 'rounded-lg bg-white px-4 py-1.5 text-xs font-bold text-navy shadow-sm';
      btnDet.className = 'rounded-lg px-4 py-1.5 text-xs font-semibold text-slate-600 hover:text-navy';
    }
  }

  function filterReportRows() {
    const type = document.getElementById('repTypeFilter').value;
    const q = document.getElementById('repSearch').value.trim().toLowerCase();

    document.querySelectorAll('.report-row').forEach(row => {
      const kind = row.dataset.kind;
      let typeMatch = true;
      if (type === 'income') typeMatch = (kind === 'admission' || kind === 'course');
      else if (type !== 'all') typeMatch = (kind === type);

      const qMatch = !q || row.dataset.search.includes(q);
      row.style.display = (typeMatch && qMatch) ? '' : 'none';
    });
  }
</script>
@endpush
