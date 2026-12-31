<!-- SIDEBAR -->
<aside id="sidebar"
class="sidebar fixed left-0 top-0 z-40 flex h-screen w-[255px] flex-col bg-[#091e3d]">

  <a href="{{ route('home') }}" class="relative flex h-[86px] items-center justify-center border-b border-white/10 px-4">
    <img src="{{ asset('img/medivance.webp') }}" class="max-h-[58px] w-full rounded-lg bg-white p-1.5 object-contain" alt="Medivance Education" width="520" height="174" decoding="async">
    <button type="button" onclick="event.preventDefault(); toggleSidebar()" class="absolute right-2 top-2 text-white md:hidden">✕</button>
  </a>

  <div class="px-5 pb-3 pt-6 text-[10px] font-bold uppercase tracking-widest text-slate-500">
    Main Menu
  </div>

  <nav class="flex-1 space-y-1 overflow-y-auto px-3">

    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <rect x="3" y="3" width="8" height="8" rx="1"/>
        <rect x="14" y="3" width="7" height="5" rx="1"/>
        <rect x="14" y="11" width="7" height="10" rx="1"/>
        <rect x="3" y="14" width="8" height="7" rx="1"/>
      </svg> Dashboard
    </a>

    <a href="{{ route('admin.centers.index') }}" class="nav-item {{ request()->routeIs('admin.centers.index') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M3 21h18"/>
        <path d="M5 21V7l7-4 7 4v14"/>
        <path d="M9 9h1m4 0h1m-6 4h1m4 0h1m-3 8v-4"/>
      </svg> Centers List
      <span class="ml-auto rounded-full {{ request()->routeIs('admin.centers.index') ? 'bg-navy/15 text-navy' : 'bg-white/10 text-slate-300' }} px-2 py-0.5 text-[10px]">4</span>
    </a>

    <a href="{{ route('admin.centers.create') }}" class="nav-item {{ request()->routeIs('admin.centers.create') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M3 21h18M5 21V7l7-4 7 4v14"/>
        <path d="M12 11v6m-3-3h6"/>
      </svg> Add Center
    </a>

    <a href="{{ route('admin.admissions.index') }}" class="nav-item {{ request()->routeIs('admin.admissions.*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <circle cx="9" cy="7" r="4"/>
        <path d="M2 21v-2a7 7 0 0114 0v2M19 8v6m3-3h-6"/>
      </svg> Admissions
    </a>

    <a href="{{ route('admin.students.index') }}" class="nav-item {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M2 9l10-5 10 5-10 5z"/>
        <path d="M6 11v5c4 3 8 3 12 0v-5"/>
      </svg> Students
    </a>

    <a href="{{ route('admin.courses.index') }}" class="nav-item {{ request()->routeIs('admin.courses.index') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M4 19.5A2.5 2.5 0 016.5 17H20"/>
        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
      </svg> Course List
      <span class="ml-auto rounded-full {{ request()->routeIs('admin.courses.index') ? 'bg-navy/15 text-navy' : 'bg-white/10 text-slate-300' }} px-2 py-0.5 text-[10px]">{{ $availableCourses->count() }}</span>
    </a>

    <a href="{{ route('admin.courses.create') }}" class="nav-item {{ request()->routeIs('admin.courses.create') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M4 19.5A2.5 2.5 0 016.5 17H20"/>
        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
        <path d="M12 8v6m-3-3h6"/>
      </svg> Add Course
    </a>

    <a href="#" onclick="navigate('Faculty',this)" class="nav-item">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <circle cx="12" cy="8" r="4"/>
        <path d="M4 21a8 8 0 0116 0"/>
      </svg> Faculty
    </a>

    <a href="#" onclick="navigate('Scholarships',this)" class="nav-item">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M12 3L3 8l9 5 9-5-9-5z"/>
        <path d="M5 10v6c4 3 10 3 14 0v-6"/>
      </svg> Scholarships
    </a>

    <a href="{{ route('admin.enquiries.index') }}" class="nav-item {{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M21 11.5a8.5 8.5 0 01-12 7.6L3 21l1.9-5.7A8.5 8.5 0 1112 20"/>
      </svg> Enquiries
    </a>

    <div class="px-3 pb-2 pt-7 text-[10px] font-bold uppercase tracking-widest text-slate-500">
      Management
    </div>

    <a href="{{ route('admin.receipts.index') }}" class="nav-item {{ request()->routeIs('admin.receipts.*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/>
        <path d="M9 8h6M9 12h6M9 16h3"/>
      </svg> Fee Receipts
    </a>

    <a href="{{ route('admin.expenses.index') }}" class="nav-item {{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M4 5h16M6 5v15h12V5M9 9h6M9 13h6"/>
        <path d="m8 3 2 2m4-2 2 2"/>
      </svg> Center Expenses
    </a>

    <a href="#" onclick="navigate('Reviews',this)" class="nav-item">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="m12 3 3 6 6 1-4.5 4.5 1 6.5-5.5-3-5.5 3 1-6.5L3 10l6-1z"/>
      </svg> Reviews
    </a>

    <a href="{{ route('admin.slides.index') }}" class="nav-item {{ request()->routeIs('admin.slides.*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <rect x="3" y="4" width="18" height="16" rx="2"/>
        <path d="M3 9h18M8 4v5"/>
      </svg> Home Slider
    </a>

    <a href="{{ route('admin.reports') }}" class="nav-item {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M4 20V4m0 16h17M8 15l4-4 3 2 5-7"/>
      </svg> Reports
    </a>

    <a href="#" onclick="navigate('Settings',this)" class="nav-item">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <circle cx="12" cy="12" r="3"/>
        <path d="M19 13a7 7 0 000-2l2-1-2-4-2 1a8 8 0 00-2-1l-.5-2h-5L9 6a8 8 0 00-2 1L5 6 3 10l2 1a7 7 0 000 2l-2 1 2 4 2-1a8 8 0 002 1l.5 2h5l.5-2a8 8 0 002-1l2 1 2-4z"/>
      </svg> Settings
    </a>

  </nav>

  <div class="border-t border-white/10 p-4">
    <div class="flex items-center gap-3 rounded-lg bg-white/5 p-3">
      <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gold font-bold text-navy">AD</div>
      <div class="min-w-0 flex-1">
        <p class="text-xs font-semibold text-white">{{ auth('admin')->user()->name }}</p>
        <p class="text-[10px] text-slate-400">Super Administrator</p>
      </div>
      <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" title="Sign Out" class="rounded-md p-1.5 text-slate-400 transition hover:bg-white/10 hover:text-gold">
        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
          <polyline points="16 17 21 12 16 7"/>
          <line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
        </button>
      </form>
    </div>
  </div>
</aside>
