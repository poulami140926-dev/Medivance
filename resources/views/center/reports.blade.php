@extends($reportLayout)

@section('title', 'Datewise Expense & Income Report | Medivance '.($isAdminReport ? 'Admin' : 'Center').' Panel')
@section('breadcrumb', $isAdminReport ? 'REPORTS' : 'REPORT')
@section('page_title', 'Datewise Income & Expense Report')

@if ($isAdminReport)
  @push('styles')
  <style>
    .center-card { background: #fff; border: 1px solid #e8edf3; border-radius: 11px; }
    .center-label { display: block; margin-bottom: 6px; color: #64748b; font-size: 11px; font-weight: 600; }
    .center-input { width: 100%; border: 1px solid #e2e8f0; border-radius: 9px; background: #f8fafc; padding: 9px 11px; font-size: 12px; outline: none; }
    .center-input:focus { border-color: #0b2347; background: #fff; }
  </style>
  @endpush
@endif

@section('content')
  @if ($errors->any())
    <div role="alert" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">
      <p class="font-bold">Please check the report filters:</p>
      <ul class="mt-1 list-inside list-disc">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="center-card p-5">
      <div class="flex items-center justify-between">
        <p class="text-xs font-semibold text-slate-500">Total Fee Income</p>
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
          <i class="bi bi-arrow-down-left-circle-fill text-base"></i>
        </span>
      </div>
      <h3 class="mt-2.5 text-2xl font-extrabold text-emerald-600">₹{{ number_format($totalIncome) }}</h3>
      <div class="mt-2 flex flex-wrap gap-2 text-[10px] font-semibold">
        <span class="rounded-md bg-blue-50 px-2 py-0.5 text-blue-700">Admission: ₹{{ number_format($admissionIncome) }}</span>
        <span class="rounded-md bg-emerald-50 px-2 py-0.5 text-emerald-700">Course Fee: ₹{{ number_format($courseIncome) }}</span>
      </div>
    </div>

    <div class="center-card p-5">
      <div class="flex items-center justify-between">
        <p class="text-xs font-semibold text-slate-500">Total Center Expenses</p>
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
          <i class="bi bi-arrow-up-right-circle-fill text-base"></i>
        </span>
      </div>
      <h3 class="mt-2.5 text-2xl font-extrabold text-rose-600">₹{{ number_format($totalExpenses) }}</h3>
      <p class="mt-2 text-[11px] text-slate-400">Expenses recorded during this period</p>
    </div>

    <div class="center-card border-navy/15 bg-gradient-to-br from-[#0b2347] to-[#133569] p-5 text-white">
      <div class="flex items-center justify-between">
        <p class="text-xs font-semibold text-slate-300">Net Center Surplus</p>
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 text-gold">
          <i class="bi bi-wallet2 text-base"></i>
        </span>
      </div>
      <h3 class="mt-2.5 text-2xl font-extrabold text-gold">{{ $netSurplus >= 0 ? '+' : '−' }}₹{{ number_format(abs($netSurplus)) }}</h3>
      <p class="mt-2 text-[11px] text-slate-300">{{ number_format($netMargin, 1) }}% net operating margin</p>
    </div>

    <div class="center-card p-5">
      <div class="flex items-center justify-between">
        <p class="text-xs font-semibold text-slate-500">Period Range</p>
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
          <i class="bi bi-calendar-range text-base"></i>
        </span>
      </div>
      <h3 class="mt-2.5 text-lg font-extrabold text-navy">
        {{ \Illuminate\Support\Carbon::parse($dateFrom)->format('d M Y') }} – {{ \Illuminate\Support\Carbon::parse($dateTo)->format('d M Y') }}
      </h3>
      <p class="mt-2 text-[11px] text-slate-400">Datewise cashflow ledger</p>
    </div>
  </section>

  <section class="center-card no-print mt-6 p-5">
    <form method="GET" action="{{ route($reportRoute) }}">
      <div class="grid grid-cols-1 gap-4 md:grid-cols-2 {{ $isAdminReport ? 'xl:grid-cols-7' : 'xl:grid-cols-6' }}">
        <div>
          <label for="repDateFrom" class="center-label">From Date</label>
          <input type="date" id="repDateFrom" name="date_from" value="{{ old('date_from', $dateFrom) }}" max="{{ now()->toDateString() }}" class="center-input py-2 text-xs">
        </div>
        <div>
          <label for="repDateTo" class="center-label">To Date</label>
          <input type="date" id="repDateTo" name="date_to" value="{{ old('date_to', $dateTo) }}" max="{{ now()->toDateString() }}" class="center-input py-2 text-xs">
        </div>
        @if ($isAdminReport)
          <div>
            <label for="reportCenterFilter" class="center-label">Study Center</label>
            <select id="reportCenterFilter" name="center_id" class="center-input py-2 text-xs">
              <option value="">All Centers</option>
              @foreach ($centers as $center)
                <option value="{{ $center->id }}" @selected((string) $selectedCenterId === (string) $center->id)>{{ $center->name }} ({{ $center->code }})</option>
              @endforeach
            </select>
          </div>
        @endif
        <div>
          <label for="repTypeFilter" class="center-label">Entry Type</label>
          <select id="repTypeFilter" name="type" onchange="filterReportRows()" class="center-input py-2 text-xs">
            <option value="all" @selected($type === 'all')>All (Income &amp; Expense)</option>
            <option value="income" @selected($type === 'income')>Income Only</option>
            <option value="admission" @selected($type === 'admission')>Admission Fee</option>
            <option value="course" @selected($type === 'course')>Course Fee</option>
            <option value="combined" @selected($type === 'combined')>Admission + Course Fee</option>
            <option value="expense" @selected($type === 'expense')>Expense Only</option>
          </select>
        </div>
        <div>
          <label for="repSearch" class="center-label">Search Student / Vendor</label>
          <input type="text" id="repSearch" name="search" value="{{ $search }}" oninput="filterReportRows()" placeholder="Name, course, voucher..." class="center-input py-2 text-xs">
        </div>
        <div class="flex items-end gap-2 xl:col-span-2">
          <button type="submit"
            class="flex-1 rounded-xl bg-navy px-4 py-2.5 text-xs font-bold text-white hover:bg-blue-950">
            <i class="bi bi-funnel mr-1"></i> Apply Filter
          </button>
          <button type="button" onclick="window.print()"
            class="rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-navy hover:bg-slate-50">
            <i class="bi bi-printer mr-1"></i> Print
          </button>
          <button type="submit" name="export" value="csv"
            class="rounded-xl bg-gold px-3.5 py-2.5 text-xs font-bold text-navy hover:bg-yellow-400">
            <i class="bi bi-download mr-1"></i> Export
          </button>
        </div>
      </div>
    </form>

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
        <span class="inline-flex items-center gap-1.5 font-semibold text-blue-700"><span class="h-2 w-2 rounded-full bg-blue-600"></span> Admission Fee</span>
        <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-700"><span class="h-2 w-2 rounded-full bg-emerald-600"></span> Course Fee</span>
        <span class="inline-flex items-center gap-1.5 font-semibold text-amber-700"><span class="h-2 w-2 rounded-full bg-amber-500"></span> Combined Fee</span>
        <span class="inline-flex items-center gap-1.5 font-semibold text-rose-600"><span class="h-2 w-2 rounded-full bg-rose-600"></span> Center Expense</span>
      </div>
    </div>
  </section>

  <section id="reportDetailedPanel" class="center-card mt-6 overflow-hidden">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
      <div>
        <h3 class="text-base font-bold text-navy">Datewise Expense &amp; Fee Income Statement</h3>
        <p class="mt-0.5 text-xs text-slate-400">Itemized receipts and center expenses for the selected period</p>
      </div>
      <span class="rounded-full bg-slate-100 px-3 py-1 text-[11px] font-bold text-slate-600">{{ $entries->count() }} entries</span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[{{ $isAdminReport ? '1040px' : '880px' }}] text-left">
        <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400">
          <tr>
            <th class="px-5 py-3.5">Date &amp; Ref No.</th>
            @if ($isAdminReport)
              <th class="px-4 py-3.5">Center</th>
            @endif
            <th class="px-4 py-3.5">Particulars (Student / Vendor)</th>
            <th class="px-4 py-3.5">Head / Type</th>
            <th class="px-4 py-3.5">Course / Category</th>
            <th class="px-4 py-3.5">Mode</th>
            <th class="px-4 py-3.5 text-right">Income (+₹)</th>
            <th class="px-5 py-3.5 text-right">Expense (-₹)</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-xs">
          @forelse ($entries as $entry)
            <tr class="report-row hover:bg-slate-50/70"
              data-kind="{{ $entry['kind'] }}"
              data-search="{{ strtolower($entry['date_label'].' '.$entry['center'].' '.$entry['reference'].' '.$entry['party'].' '.$entry['description'].' '.$entry['category']) }}"
              data-income="{{ $entry['income'] }}"
              data-expense="{{ $entry['expense'] }}">
              <td class="px-5 py-3.5">
                <p class="font-bold text-navy">{{ $entry['date_label'] }}</p>
                <p class="text-[10px] font-semibold text-slate-400">{{ $entry['reference'] }}</p>
              </td>
              @if ($isAdminReport)
                <td class="px-4 py-3.5">
                  <p class="font-semibold text-slate-700">{{ $entry['center'] }}</p>
                </td>
              @endif
              <td class="px-4 py-3.5">
                <p class="font-bold text-slate-800">{{ $entry['party'] }}</p>
                <p class="text-[10px] text-slate-400">{{ $entry['description'] }}</p>
              </td>
              <td class="px-4 py-3.5">
                <span class="rounded-full px-2.5 py-1 text-[10px] font-bold
                  {{ $entry['kind'] === 'admission' ? 'bg-blue-50 text-blue-700' : '' }}
                  {{ $entry['kind'] === 'course' ? 'bg-emerald-50 text-emerald-700' : '' }}
                  {{ $entry['kind'] === 'combined' ? 'bg-amber-50 text-amber-700' : '' }}
                  {{ $entry['kind'] === 'expense' ? 'bg-rose-50 text-rose-600' : '' }}">
                  {{ $entry['badge'] }}
                </span>
              </td>
              <td class="px-4 py-3.5 font-medium text-slate-700">{{ $entry['category'] }}</td>
              <td class="px-4 py-3.5 text-slate-500">{{ $entry['mode'] }}</td>
              <td class="px-4 py-3.5 text-right font-extrabold {{ $entry['income'] > 0 ? 'text-emerald-600' : 'text-slate-300' }}">
                {{ $entry['income'] > 0 ? '+₹'.number_format($entry['income']) : '—' }}
              </td>
              <td class="px-5 py-3.5 text-right font-extrabold {{ $entry['expense'] > 0 ? 'text-rose-600' : 'text-slate-300' }}">
                {{ $entry['expense'] > 0 ? '-₹'.number_format($entry['expense']) : '—' }}
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="{{ $isAdminReport ? 8 : 7 }}" class="px-5 py-10 text-center text-slate-500">No income or expenses were recorded for this period.</td>
            </tr>
          @endforelse
          <tr id="filteredReportEmpty" class="hidden">
            <td colspan="{{ $isAdminReport ? 8 : 7 }}" class="px-5 py-10 text-center text-slate-500">No entries match the selected type and search.</td>
          </tr>
        </tbody>
        <tfoot class="border-t-2 border-slate-200 bg-slate-50 text-xs font-extrabold text-navy">
          <tr>
            <td colspan="{{ $isAdminReport ? 6 : 5 }}" class="px-5 py-3.5 text-right uppercase tracking-wider text-slate-500">Shown Entries Subtotal</td>
            <td id="ledgerIncomeTotal" class="px-4 py-3.5 text-right text-emerald-700">+₹{{ number_format($entries->sum('income')) }}</td>
            <td id="ledgerExpenseTotal" class="px-5 py-3.5 text-right text-rose-600">-₹{{ number_format($entries->sum('expense')) }}</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </section>

  <section id="reportSummaryPanel" class="center-card mt-6 hidden overflow-hidden">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
      <div>
        <h3 class="text-base font-bold text-navy">Datewise Daily Net Summary</h3>
        <p class="mt-0.5 text-xs text-slate-400">Daily admission/course fee income, expenses, and net balance</p>
      </div>
      <span class="rounded-full bg-navy/5 px-3 py-1 text-[11px] font-bold text-navy">{{ $dailyRows->count() }} transaction days</span>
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
          @forelse ($dailyRows as $day)
            <tr class="hover:bg-slate-50/70">
              <td class="px-5 py-3.5 font-bold text-navy">{{ $day['date_label'] }}</td>
              <td class="px-4 py-3.5 text-right font-semibold text-blue-700">₹{{ number_format($day['admission_income']) }}</td>
              <td class="px-4 py-3.5 text-right font-semibold text-emerald-700">₹{{ number_format($day['course_income']) }}</td>
              <td class="px-4 py-3.5 text-right font-extrabold text-emerald-600">+₹{{ number_format($day['income']) }}</td>
              <td class="px-4 py-3.5 text-right font-extrabold text-rose-600">-₹{{ number_format($day['expense']) }}</td>
              <td class="px-5 py-3.5 text-right font-extrabold {{ $day['net'] >= 0 ? 'text-navy' : 'text-rose-600' }}">
                {{ $day['net'] >= 0 ? '+' : '−' }}₹{{ number_format(abs($day['net'])) }}
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-5 py-10 text-center text-slate-500">No daily totals are available for this period.</td>
            </tr>
          @endforelse
        </tbody>
        <tfoot class="border-t-2 border-slate-200 bg-slate-50 text-xs font-extrabold text-navy">
          <tr>
            <td class="px-5 py-3.5">Period Total</td>
            <td class="px-4 py-3.5 text-right text-blue-700">₹{{ number_format($admissionIncomeTotal) }}</td>
            <td class="px-4 py-3.5 text-right text-emerald-700">₹{{ number_format($courseIncomeTotal) }}</td>
            <td class="px-4 py-3.5 text-right text-emerald-600">+₹{{ number_format($incomeTotal) }}</td>
            <td class="px-4 py-3.5 text-right text-rose-600">-₹{{ number_format($expenseTotal) }}</td>
            <td class="px-5 py-3.5 text-right {{ $netTotal >= 0 ? 'text-navy' : 'text-rose-600' }}">{{ $netTotal >= 0 ? '+' : '−' }}₹{{ number_format(abs($netTotal)) }}</td>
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
    const detailedSelected = tab === 'detailed';

    detailed.classList.toggle('hidden', !detailedSelected);
    summary.classList.toggle('hidden', detailedSelected);
    btnDet.className = detailedSelected
      ? 'rounded-lg bg-white px-4 py-1.5 text-xs font-bold text-navy shadow-sm'
      : 'rounded-lg px-4 py-1.5 text-xs font-semibold text-slate-600 hover:text-navy';
    btnSum.className = detailedSelected
      ? 'rounded-lg px-4 py-1.5 text-xs font-semibold text-slate-600 hover:text-navy'
      : 'rounded-lg bg-white px-4 py-1.5 text-xs font-bold text-navy shadow-sm';
  }

  function filterReportRows() {
    const type = document.getElementById('repTypeFilter').value;
    const query = document.getElementById('repSearch').value.trim().toLowerCase();
    let income = 0;
    let expense = 0;
    let visibleRows = 0;

    document.querySelectorAll('.report-row').forEach(row => {
      const kind = row.dataset.kind;
      const typeMatch = type === 'all'
        || (type === 'income' && ['admission', 'course', 'combined'].includes(kind))
        || kind === type;
      const searchMatch = !query || row.dataset.search.includes(query);
      const visible = typeMatch && searchMatch;

      row.style.display = visible ? '' : 'none';
      if (visible) {
        visibleRows++;
        income += Number(row.dataset.income);
        expense += Number(row.dataset.expense);
      }
    });

    document.getElementById('filteredReportEmpty').classList.toggle('hidden', visibleRows > 0);
    document.getElementById('ledgerIncomeTotal').textContent = `+₹${new Intl.NumberFormat('en-IN').format(income)}`;
    document.getElementById('ledgerExpenseTotal').textContent = `-₹${new Intl.NumberFormat('en-IN').format(expense)}`;
  }

  filterReportRows();
</script>
@endpush
