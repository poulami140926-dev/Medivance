<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <a href="{{ route('student.dashboard') }}" class="brand">
    <div class="brand-icon">
      <i class="bi bi-mortarboard-fill"></i>
    </div>

    <div class="brand-text">
      <strong>MEDIVANCE</strong>
      <small>NEET | JEE | CBSE</small>
    </div>
  </a>

  <!-- MAIN MENU -->
  <div class="sidebar-label">MAIN MENU</div>

  <nav class="nav flex-column">
    <a
      href="{{ route('student.dashboard') }}"
      class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}"
      title="Dashboard"
    >
      <i class="bi bi-grid-fill"></i>
      <span>Dashboard</span>
    </a>

    <div class="nav-item">
      <a
        href="#subjectSubmenu"
        class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('student.exam') ? 'active' : '' }}"
        data-bs-toggle="collapse"
        role="button"
        aria-expanded="{{ request()->routeIs('student.exam') ? 'true' : 'false' }}"
      >
        <span>
          <i class="bi bi-book-half"></i>
          <span>Subject</span>
        </span>

        <i class="bi bi-chevron-down submenu-arrow"></i>
      </a>

      <div class="collapse {{ request()->routeIs('student.exam') ? 'show' : '' }}" id="subjectSubmenu">
        <div class="submenu">
          <a href="{{ route('student.exam', ['subject' => 'physics']) }}" class="nav-link">
            <i class="bi bi-dot"></i>
            <span>Physics</span>
          </a>

          <a href="{{ route('student.exam', ['subject' => 'chemistry']) }}" class="nav-link">
            <i class="bi bi-dot"></i>
            <span>Chemistry</span>
          </a>

          <a href="{{ route('student.exam', ['subject' => 'biology']) }}" class="nav-link">
            <i class="bi bi-dot"></i>
            <span>Biology</span>
          </a>
        </div>
      </div>
    </div>

    <a
      href="{{ route('student.results') }}"
      class="nav-link {{ request()->routeIs('student.results') ? 'active' : '' }}"
      title="My Results"
    >
      <i class="bi bi-bar-chart-line"></i>
      <span>My Results</span>
    </a>

    <a
      href="{{ route('student.account') }}"
      class="nav-link {{ request()->routeIs('student.account') ? 'active' : '' }}"
      title="Courses & Fees"
    >
      <i class="bi bi-receipt-cutoff"></i>
      <span>Courses &amp; Fees</span>
    </a>

    <div class="sidebar-label mt-3">ACCOUNT</div>

    <a
      href="{{ route('student.profile') }}"
      class="nav-link {{ request()->routeIs('student.profile') ? 'active' : '' }}"
      title="My Profile"
    >
      <i class="bi bi-person-circle"></i>
      <span>My Profile</span>
    </a>

    <a
      href="{{ route('student.settings') }}"
      class="nav-link {{ request()->routeIs('student.settings') ? 'active' : '' }}"
      title="Settings"
    >
      <i class="bi bi-gear"></i>
      <span>Settings</span>
    </a>

    <form method="POST" action="{{ route('student.logout') }}">
      @csrf
      <button type="submit" class="nav-link" title="Logout">
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
      </button>
    </form>
  </nav>

  <!-- PREMIUM -->
  <div class="premium-box">
    <i class="bi bi-mortarboard-fill"></i>

    <h5>Upgrade to Premium</h5>

    <p>
      <i class="bi bi-check-circle-fill"></i> Unlimited Mock Tests<br />
      <i class="bi bi-check-circle-fill"></i> Detailed Analysis<br />
      <i class="bi bi-check-circle-fill"></i> All India Rank
    </p>

    <a href="{{ route('courses') }}" class="premium-btn text-decoration-none d-inline-flex align-items-center justify-content-center gap-1">
      Explore Courses <i class="bi bi-arrow-right"></i>
    </a>
  </div>
</aside>
