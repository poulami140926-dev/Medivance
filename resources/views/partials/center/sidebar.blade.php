<!-- CENTER PANEL SIDEBAR -->
@php($center = auth('center')->user()->studyCenter)
<aside id="centerSidebar"
  class="center-sidebar no-print fixed left-0 top-0 z-40 flex h-screen w-[264px] flex-col bg-gradient-to-b from-[#091e3d] via-[#0b2347] to-[#081a35] text-white shadow-xl">

  <!-- Brand -->
  <a href="{{ route('center.dashboard') }}" class="relative flex h-[92px] flex-col items-center justify-center gap-1.5 border-b border-white/10 px-4">
    <img src="{{ asset('img/medivance.webp') }}" class="max-h-[58px] w-full rounded-lg bg-white p-1.5 object-contain" alt="Medivance Education" width="520" height="174" decoding="async">
    <span class="text-[9px] font-bold uppercase tracking-[2.6px] text-gold">Center Panel</span>
    <button type="button" onclick="event.preventDefault(); toggleCenterSidebar()"
      class="absolute right-2 top-2 rounded-lg p-1.5 text-slate-300 hover:bg-white/10 hover:text-white lg:hidden" aria-label="Close menu">
      <i class="bi bi-x-lg text-sm"></i>
    </button>
  </a>

  <!-- Active Branch Badge -->
  <div class="mx-3 mt-4 rounded-xl border border-white/10 bg-white/5 px-3.5 py-2.5">
    <div class="flex items-center justify-between">
      <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Active Center</span>
      <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/20 px-2 py-0.5 text-[10px] font-semibold text-emerald-300">
        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span> Online
      </span>
    </div>
    <p class="mt-1 truncate text-xs font-bold text-white">{{ $center->name }}</p>
    <p class="text-[10px] text-slate-400">Code: {{ $center->code }} · {{ $center->city }}</p>
  </div>

  <!-- Navigation -->
  <nav class="mt-4 flex-1 space-y-1 overflow-y-auto px-3 pb-4">
    <p class="px-3 pb-1.5 pt-2 text-[10px] font-bold uppercase tracking-widest text-slate-400/80">
      Center Overview
    </p>

    <a href="{{ route('center.dashboard') }}"
      class="center-nav-item {{ request()->routeIs('center.dashboard') ? 'active' : '' }}">
      <i class="bi bi-grid-1x2-fill text-[15px]"></i>
      <span>Dashboard</span>
    </a>

    <a href="{{ route('center.register') }}"
      class="center-nav-item {{ request()->routeIs('center.register') ? 'active' : '' }}">
      <i class="bi bi-person-plus-fill text-[15px]"></i>
      <span>Student Register</span>
    </a>

    <a href="{{ route('center.admissions.create') }}"
      class="center-nav-item {{ request()->routeIs('center.admissions.*') ? 'active' : '' }}">
      <i class="bi bi-journal-plus text-[15px]"></i>
      <span>Add Admission</span>
    </a>

    <a href="{{ route('center.students') }}"
      class="center-nav-item {{ request()->routeIs('center.students') ? 'active' : '' }}">
      <i class="bi bi-people-fill text-[15px]"></i>
      <span>Students Directory</span>
    </a>

    <a href="{{ route('center.courses') }}"
      class="center-nav-item {{ request()->routeIs('center.courses') ? 'active' : '' }}">
      <i class="bi bi-journal-bookmark-fill text-[15px]"></i>
      <span>Course List</span>
    </a>

    <a href="{{ route('center.batches') }}"
      class="center-nav-item {{ request()->routeIs('center.batches*') ? 'active' : '' }}">
      <i class="bi bi-calendar2-week-fill text-[15px]"></i>
      <span>Batches</span>
    </a>

    <p class="px-3 pb-1.5 pt-5 text-[10px] font-bold uppercase tracking-widest text-slate-400/80">
      Accounts &amp; Finance
    </p>

    <a href="{{ route('center.payments') }}"
      class="center-nav-item {{ request()->routeIs('center.payments') ? 'active' : '' }}">
      <i class="bi bi-credit-card-2-front-fill text-[15px]"></i>
      <span>Payment</span>
    </a>

    <a href="{{ route('center.expenses') }}"
      class="center-nav-item {{ request()->routeIs('center.expenses') ? 'active' : '' }}">
      <i class="bi bi-receipt-cutoff text-[15px]"></i>
      <span>Add Expense</span>
    </a>

    <a href="{{ route('center.reports') }}"
      class="center-nav-item {{ request()->routeIs('center.reports') ? 'active' : '' }}">
      <i class="bi bi-bar-chart-line-fill text-[15px]"></i>
      <span>Report</span>
      <span class="ml-auto rounded-full {{ request()->routeIs('center.reports') ? 'bg-navy/15 text-navy' : 'bg-white/10 text-slate-300' }} px-2 py-0.5 text-[9.5px] font-semibold">
        Datewise
      </span>
    </a>
  </nav>

  <!-- Bottom Center Coordinator Profile -->
  <div class="border-t border-white/10 p-3.5">
    <div class="flex items-center gap-3 rounded-xl bg-white/5 p-2.5">
      <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gold text-xs font-extrabold text-navy">
        CM
      </div>
      <div class="min-w-0 flex-1">
        <p class="truncate text-xs font-semibold text-white">{{ auth('center')->user()->name }}</p>
        <p class="truncate text-[10px] text-slate-400">{{ auth('center')->user()->email }}</p>
      </div>
      <form method="POST" action="{{ route('center.logout') }}">
        @csrf
        <button type="submit" title="Sign out"
          class="rounded-lg p-1.5 text-slate-400 transition hover:bg-white/10 hover:text-gold">
          <i class="bi bi-box-arrow-right text-sm"></i>
        </button>
      </form>
      <a href="{{ route('home') }}" title="Back to Website"
        class="rounded-lg p-1.5 text-slate-400 transition hover:bg-white/10 hover:text-gold">
        <i class="bi bi-house text-sm"></i>
      </a>
    </div>
  </div>
</aside>
