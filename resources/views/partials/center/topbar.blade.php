<!-- CENTER PANEL TOPBAR -->
<header class="no-print sticky top-0 z-20 flex h-[76px] items-center justify-between border-b border-slate-200/80 bg-white/95 px-4 backdrop-blur sm:px-7">
  <div class="flex items-center gap-3">
    <button type="button" onclick="toggleCenterSidebar()"
      class="rounded-xl border border-slate-200 bg-white p-2 text-navy hover:bg-slate-50 lg:hidden" aria-label="Open menu">
      <i class="bi bi-list text-lg"></i>
    </button>

    <div>
      <div class="flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
        <span>MEDIVANCE CENTER</span>
        <i class="bi bi-chevron-right text-[8px]"></i>
        <span class="text-navy/70">@yield('breadcrumb', 'DASHBOARD')</span>
      </div>
      <h1 class="mt-0.5 text-lg font-bold tracking-tight text-navy sm:text-xl">@yield('page_title', 'Center Dashboard')</h1>
    </div>
  </div>

  <div class="flex items-center gap-2.5 sm:gap-3">
    <div class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 md:flex">
      <i class="bi bi-search text-xs text-slate-400"></i>
      <input type="text" placeholder="Quick search student, receipt..."
        onkeydown="if(event.key==='Enter' && this.value.trim()){ showCenterToast('Search preview: ' + this.value.trim()); }"
        class="w-44 bg-transparent text-xs text-slate-700 outline-none placeholder:text-slate-400 lg:w-56">
    </div>

    <a href="{{ route('center.register') }}"
      class="inline-flex items-center gap-1.5 rounded-xl bg-gold px-3.5 py-2 text-xs font-bold text-navy shadow-sm transition hover:bg-yellow-400">
      <i class="bi bi-person-plus-fill"></i>
      <span class="hidden sm:inline">New Registration</span>
    </a>

    <a href="{{ route('center.reports') }}"
      class="hidden items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-navy transition hover:bg-slate-50 sm:inline-flex">
      <i class="bi bi-file-earmark-bar-graph"></i>
      <span>Reports</span>
    </a>

    <button type="button" onclick="showCenterToast('All center systems synced for today')"
      class="relative rounded-xl border border-slate-200 bg-white p-2 text-slate-500 transition hover:bg-slate-50 hover:text-navy" aria-label="Notifications">
      <i class="bi bi-bell text-base"></i>
      <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-rose-500 ring-2 ring-white"></span>
    </button>
  </div>
</header>
