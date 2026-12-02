<!-- TOPBAR -->
<header class="sticky top-0 z-20 flex h-[72px] items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-7">

  <div class="flex items-center gap-3">
    <button onclick="toggleSidebar()" class="rounded-lg border border-slate-200 p-2 md:hidden">
      <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>

    <div>
      <p class="text-[10px] font-medium uppercase tracking-wider text-slate-400">
        MEDIVANCE / <span id="breadcrumb">@yield('breadcrumb', 'DASHBOARD')</span>
      </p>
      <h1 id="pageTitle" class="mt-1 text-lg font-bold text-navy">@yield('page_title', 'Dashboard Overview')</h1>
    </div>
  </div>

  <div class="flex items-center gap-3">

    <div class="hidden items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 sm:flex">
      <svg viewBox="0 0 24 24" class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>
      </svg>
      <input id="searchInput" placeholder="Search..." class="w-32 text-xs outline-none lg:w-44">
    </div>

    <button onclick="toast('No new notifications')" class="relative rounded-lg p-2 text-slate-500 hover:bg-slate-100">
      <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
      </svg>
      <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-red-500"></span>
    </button>

    <div class="flex items-center gap-2 border-l border-slate-200 pl-3">
      <div class="flex h-9 w-9 items-center justify-center rounded-full bg-navy text-xs font-bold text-white">AD</div>
      <div class="hidden sm:block">
        <p class="text-xs font-semibold">Admin</p>
        <p class="text-[10px] text-slate-400">Super Admin</p>
      </div>
    </div>
  </div>
</header>
