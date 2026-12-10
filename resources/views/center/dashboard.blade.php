@extends('layouts.center')

@section('title', 'Center Dashboard | Medivance Education')
@section('breadcrumb', 'DASHBOARD')
@section('page_title', 'Center Dashboard')

@section('content')
  <!-- Welcome Hero Strip -->
  <div class="mb-6 flex flex-col justify-between gap-4 rounded-2xl bg-gradient-to-r from-[#0b2347] via-[#103060] to-[#163f78] p-6 text-white shadow-card sm:flex-row sm:items-center">
    <div>
      <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-[11px] font-semibold text-gold">
        <i class="bi bi-building-check"></i>
        {{ auth('center')->user()->studyCenter->name }} · Session 2026–27
      </div>
      <h2 class="mt-2.5 text-xl font-extrabold tracking-tight sm:text-2xl">
        Welcome back, {{ auth('center')->user()->name }}
      </h2>
      <p class="mt-1 text-xs text-slate-300 sm:text-sm">
        Track student admissions, course fee collections, daily expenses, and center reports in one place.
      </p>
    </div>

    <div class="flex flex-wrap gap-2.5">
      <a href="{{ route('center.register') }}"
        class="inline-flex items-center gap-2 rounded-xl bg-gold px-4 py-2.5 text-xs font-bold text-navy shadow-sm transition hover:bg-yellow-400">
        <i class="bi bi-person-plus-fill"></i> Register Student
      </a>
      <a href="{{ route('center.payments') }}"
        class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-white/20">
        <i class="bi bi-wallet2"></i> Collect Fee
      </a>
      <a href="{{ route('center.expenses') }}"
        class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-white/20">
        <i class="bi bi-plus-circle"></i> Add Expense
      </a>
    </div>
  </div>

  <!-- KPI Summary Cards -->
  <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="center-card p-5 transition hover:-translate-y-0.5">
      <div class="flex items-start justify-between">
        <div>
          <p class="text-xs font-semibold text-slate-500">Total Center Students</p>
          <h3 class="mt-2.5 text-3xl font-extrabold tracking-tight text-navy">486</h3>
        </div>
        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
          <i class="bi bi-mortarboard-fill text-lg"></i>
        </span>
      </div>
      <div class="mt-3 flex items-center gap-2 text-[11px]">
        <span class="rounded-full bg-emerald-50 px-2 py-0.5 font-semibold text-emerald-700">+28 this month</span>
        <span class="text-slate-400">92% attendance</span>
      </div>
    </div>

    <div class="center-card p-5 transition hover:-translate-y-0.5">
      <div class="flex items-start justify-between">
        <div>
          <p class="text-xs font-semibold text-slate-500">Monthly Fee Income</p>
          <h3 class="mt-2.5 text-3xl font-extrabold tracking-tight text-navy">₹12,64,000</h3>
        </div>
        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
          <i class="bi bi-cash-stack text-lg"></i>
        </span>
      </div>
      <div class="mt-3 flex items-center gap-2 text-[11px]">
        <span class="rounded-full bg-emerald-50 px-2 py-0.5 font-semibold text-emerald-700">↑ 14.2%</span>
        <span class="text-slate-400">Admission + Course Fee</span>
      </div>
    </div>

    <div class="center-card p-5 transition hover:-translate-y-0.5">
      <div class="flex items-start justify-between">
        <div>
          <p class="text-xs font-semibold text-slate-500">Monthly Expenses</p>
          <h3 class="mt-2.5 text-3xl font-extrabold tracking-tight text-navy">₹2,84,500</h3>
        </div>
        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
          <i class="bi bi-receipt text-lg"></i>
        </span>
      </div>
      <div class="mt-3 flex items-center gap-2 text-[11px]">
        <span class="rounded-full bg-amber-50 px-2 py-0.5 font-semibold text-amber-700">18 vouchers</span>
        <span class="text-slate-400">Rent, utilities, staff</span>
      </div>
    </div>

    <div class="center-card p-5 transition hover:-translate-y-0.5">
      <div class="flex items-start justify-between">
        <div>
          <p class="text-xs font-semibold text-slate-500">Pending Fee Dues</p>
          <h3 class="mt-2.5 text-3xl font-extrabold tracking-tight text-navy">₹2,18,000</h3>
        </div>
        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
          <i class="bi bi-clock-history text-lg"></i>
        </span>
      </div>
      <div class="mt-3 flex items-center gap-2 text-[11px]">
        <span class="rounded-full bg-rose-50 px-2 py-0.5 font-semibold text-rose-600">19 students</span>
        <span class="text-slate-400">Installments due</span>
      </div>
    </div>
  </section>

  <!-- Income vs Expense Chart + Quick Shortcuts -->
  <section class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-3">
    <div class="center-card p-5 sm:p-6 xl:col-span-2">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h3 class="text-base font-bold text-navy">Income vs Expense Overview</h3>
          <p class="mt-0.5 text-xs text-slate-400">Last 7 days collection (Admission &amp; Course Fee) vs center expenses</p>
        </div>
        <a href="{{ route('center.reports') }}"
          class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-navy hover:bg-slate-50">
          Full Datewise Report <i class="bi bi-arrow-right"></i>
        </a>
      </div>

      <div class="mt-4 flex flex-wrap gap-5 text-xs text-slate-600">
        <span class="inline-flex items-center gap-2">
          <span class="h-2.5 w-2.5 rounded-sm bg-navy"></span>
          Fee Income (Admission + Course)
        </span>
        <span class="inline-flex items-center gap-2">
          <span class="h-2.5 w-2.5 rounded-sm bg-gold"></span>
          Center Expense
        </span>
      </div>

      @php
        $dailyBars = [
          ['04 Dec', 72, 24, '₹1,12,000', '₹18,500'],
          ['05 Dec', 58, 18, '₹89,000', '₹12,200'],
          ['06 Dec', 85, 32, '₹1,34,000', '₹28,000'],
          ['07 Dec', 46, 15, '₹71,500', '₹9,800'],
          ['08 Dec', 91, 29, '₹1,48,000', '₹24,500'],
          ['09 Dec', 79, 21, '₹1,21,000', '₹16,000'],
          ['10 Dec', 95, 22, '₹1,56,000', '₹19,400'],
        ];
      @endphp

      <div class="mt-6 flex h-[220px] items-end gap-3 border-b border-l border-slate-200 px-3 pb-2 sm:gap-6">
        @foreach ($dailyBars as [$day, $incPct, $expPct, $incAmt, $expAmt])
          <div class="group relative flex h-full flex-1 flex-col items-center justify-end">
            <div class="flex h-full w-full items-end justify-center gap-1.5">
              <div style="height: {{ $incPct }}%"
                title="Income: {{ $incAmt }}"
                class="w-3 rounded-t-md bg-navy transition-all group-hover:bg-blue-900 sm:w-5"></div>
              <div style="height: {{ $expPct }}%"
                title="Expense: {{ $expAmt }}"
                class="w-3 rounded-t-md bg-gold transition-all group-hover:bg-yellow-400 sm:w-5"></div>
            </div>
          </div>
        @endforeach
      </div>
      <div class="mt-2.5 flex justify-between px-3 text-[11px] font-medium text-slate-500">
        @foreach ($dailyBars as [$day])
          <span class="flex-1 text-center">{{ $day }}</span>
        @endforeach
      </div>
    </div>

    <!-- Today's Cashbook & Quick Actions -->
    <div class="center-card flex flex-col justify-between p-5 sm:p-6">
      <div>
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-base font-bold text-navy">Today's Snapshot</h3>
            <p class="mt-0.5 text-xs text-slate-400">10 December 2026</p>
          </div>
          <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700">Live Ledger</span>
        </div>

        <div class="mt-4 space-y-3">
          <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3.5 py-3">
            <div class="flex items-center gap-2.5">
              <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-100 text-blue-700">
                <i class="bi bi-person-check-fill"></i>
              </span>
              <div>
                <p class="text-xs font-semibold text-slate-700">Admission Fees</p>
                <p class="text-[10px] text-slate-400">4 new admissions today</p>
              </div>
            </div>
            <span class="text-sm font-bold text-emerald-600">+₹32,000</span>
          </div>

          <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3.5 py-3">
            <div class="flex items-center gap-2.5">
              <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                <i class="bi bi-journal-check"></i>
              </span>
              <div>
                <p class="text-xs font-semibold text-slate-700">Course Fee Collection</p>
                <p class="text-[10px] text-slate-400">7 installment receipts</p>
              </div>
            </div>
            <span class="text-sm font-bold text-emerald-600">+₹1,24,000</span>
          </div>

          <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3.5 py-3">
            <div class="flex items-center gap-2.5">
              <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-rose-100 text-rose-600">
                <i class="bi bi-cash-coin"></i>
              </span>
              <div>
                <p class="text-xs font-semibold text-slate-700">Center Expenses</p>
                <p class="text-[10px] text-slate-400">3 expense entries</p>
              </div>
            </div>
            <span class="text-sm font-bold text-rose-600">-₹19,400</span>
          </div>
        </div>
      </div>

      <div class="mt-4 rounded-xl border border-navy/10 bg-navy/5 p-3.5">
        <div class="flex items-center justify-between">
          <span class="text-xs font-semibold text-navy">Today's Net Balance</span>
          <span class="text-base font-extrabold text-navy">₹1,36,600</span>
        </div>
      </div>
    </div>
  </section>

  <!-- Recent Registrations & Active Course Batches -->
  <section class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-3">
    <div class="center-card overflow-hidden xl:col-span-2">
      <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
        <div>
          <h3 class="text-base font-bold text-navy">Recent Student Admissions</h3>
          <p class="mt-0.5 text-xs text-slate-400">Latest registrations processed at this center</p>
        </div>
        <a href="{{ route('center.students') }}" class="text-xs font-semibold text-navy hover:underline">View All →</a>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full min-w-[620px] text-left">
          <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400">
            <tr>
              <th class="px-5 py-3">Student</th>
              <th class="px-4 py-3">Course &amp; Mode</th>
              <th class="px-4 py-3">Admission Date</th>
              <th class="px-4 py-3">Fee Paid</th>
              <th class="px-5 py-3 text-right">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-xs">
            <tr class="hover:bg-slate-50/70">
              <td class="px-5 py-3.5">
                <p class="font-bold text-navy">Ananya Chatterjee</p>
                <p class="text-[10px] text-slate-400">MED-2026-0486 · +91 98304 11290</p>
              </td>
              <td class="px-4 py-3.5">
                <p class="font-semibold text-slate-700">NEET Target</p>
                <p class="text-[10px] text-slate-400">Offline · Morning Batch</p>
              </td>
              <td class="px-4 py-3.5 text-slate-500">10 Dec 2026</td>
              <td class="px-4 py-3.5 font-semibold text-navy">₹35,000 <span class="text-[10px] font-normal text-slate-400">/ ₹65,000</span></td>
              <td class="px-5 py-3.5 text-right">
                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-semibold text-amber-700">1st Installment</span>
              </td>
            </tr>
            <tr class="hover:bg-slate-50/70">
              <td class="px-5 py-3.5">
                <p class="font-bold text-navy">Rohan Sen</p>
                <p class="text-[10px] text-slate-400">MED-2026-0485 · +91 97482 33018</p>
              </td>
              <td class="px-4 py-3.5">
                <p class="font-semibold text-slate-700">JEE Achiever</p>
                <p class="text-[10px] text-slate-400">Offline · Evening Batch</p>
              </td>
              <td class="px-4 py-3.5 text-slate-500">10 Dec 2026</td>
              <td class="px-4 py-3.5 font-semibold text-navy">₹60,000 <span class="text-[10px] font-normal text-slate-400">/ ₹60,000</span></td>
              <td class="px-5 py-3.5 text-right">
                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-semibold text-emerald-700">Full Paid</span>
              </td>
            </tr>
            <tr class="hover:bg-slate-50/70">
              <td class="px-5 py-3.5">
                <p class="font-bold text-navy">Sritama Roy</p>
                <p class="text-[10px] text-slate-400">MED-2026-0484 · +91 89102 44812</p>
              </td>
              <td class="px-4 py-3.5">
                <p class="font-semibold text-slate-700">Foundation (Class IX)</p>
                <p class="text-[10px] text-slate-400">Online · Weekend Batch</p>
              </td>
              <td class="px-4 py-3.5 text-slate-500">09 Dec 2026</td>
              <td class="px-4 py-3.5 font-semibold text-navy">₹12,000 <span class="text-[10px] font-normal text-slate-400">/ ₹12,000</span></td>
              <td class="px-5 py-3.5 text-right">
                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-semibold text-emerald-700">Full Paid</span>
              </td>
            </tr>
            <tr class="hover:bg-slate-50/70">
              <td class="px-5 py-3.5">
                <p class="font-bold text-navy">Subhamay Mondal</p>
                <p class="text-[10px] text-slate-400">MED-2026-0483 · +91 90511 77420</p>
              </td>
              <td class="px-4 py-3.5">
                <p class="font-semibold text-slate-700">NEET Repeater</p>
                <p class="text-[10px] text-slate-400">Offline · Morning Batch</p>
              </td>
              <td class="px-4 py-3.5 text-slate-500">08 Dec 2026</td>
              <td class="px-4 py-3.5 font-semibold text-navy">₹40,000 <span class="text-[10px] font-normal text-slate-400">/ ₹75,000</span></td>
              <td class="px-5 py-3.5 text-right">
                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-semibold text-amber-700">Due ₹35,000</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Course Seat Occupancy & Quick Navigation -->
    <div class="center-card p-5 sm:p-6">
      <div class="flex items-center justify-between">
        <div>
          <h3 class="text-base font-bold text-navy">Center Course Occupancy</h3>
          <p class="mt-0.5 text-xs text-slate-400">Active batches capacity</p>
        </div>
        <a href="{{ route('center.courses') }}" class="text-xs font-semibold text-navy hover:underline">Courses →</a>
      </div>

      <div class="mt-5 space-y-4">
        <div>
          <div class="mb-1.5 flex justify-between text-xs">
            <span class="font-semibold text-slate-700">NEET Classroom (All Batches)</span>
            <span class="font-bold text-navy">192 / 220</span>
          </div>
          <div class="h-2 overflow-hidden rounded-full bg-slate-100">
            <div class="h-full w-[87%] rounded-full bg-navy"></div>
          </div>
        </div>

        <div>
          <div class="mb-1.5 flex justify-between text-xs">
            <span class="font-semibold text-slate-700">JEE Classroom (All Batches)</span>
            <span class="font-bold text-navy">146 / 180</span>
          </div>
          <div class="h-2 overflow-hidden rounded-full bg-slate-100">
            <div class="h-full w-[81%] rounded-full bg-gold"></div>
          </div>
        </div>

        <div>
          <div class="mb-1.5 flex justify-between text-xs">
            <span class="font-semibold text-slate-700">Foundation (Classes VII–X)</span>
            <span class="font-bold text-navy">98 / 140</span>
          </div>
          <div class="h-2 overflow-hidden rounded-full bg-slate-100">
            <div class="h-full w-[70%] rounded-full bg-blue-500"></div>
          </div>
        </div>

        <div>
          <div class="mb-1.5 flex justify-between text-xs">
            <span class="font-semibold text-slate-700">Board &amp; Olympiad</span>
            <span class="font-bold text-navy">50 / 80</span>
          </div>
          <div class="h-2 overflow-hidden rounded-full bg-slate-100">
            <div class="h-full w-[62%] rounded-full bg-emerald-500"></div>
          </div>
        </div>
      </div>

      <div class="mt-6 grid grid-cols-2 gap-2.5 border-t border-slate-100 pt-4">
        <a href="{{ route('center.register') }}"
          class="flex items-center justify-center gap-1.5 rounded-xl bg-slate-50 px-3 py-2.5 text-xs font-semibold text-navy transition hover:bg-navy hover:text-white">
          <i class="bi bi-ui-checks"></i> Step Register
        </a>
        <a href="{{ route('center.reports') }}"
          class="flex items-center justify-center gap-1.5 rounded-xl bg-slate-50 px-3 py-2.5 text-xs font-semibold text-navy transition hover:bg-navy hover:text-white">
          <i class="bi bi-calendar3"></i> Datewise Report
        </a>
      </div>
    </div>
  </section>
@endsection
