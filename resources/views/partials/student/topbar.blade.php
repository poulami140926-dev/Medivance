@php
  $portalStudent = auth('student')->user();
  $portalName = $portalStudent?->student_name ?? 'Student';
  $portalCategory = $portalStudent?->course_category ?: ($portalStudent?->course_name ?: 'Student');
  $portalAvatarUrl = 'https://ui-avatars.com/api/?name='.urlencode($portalName).'&background=1768cf&color=fff';
@endphp

<!-- TOPBAR -->
<header class="topbar">
  <div class="d-flex align-items-center gap-3">
    <!-- SIDEBAR TOGGLE -->
    <button
      type="button"
      class="sidebar-toggle"
      id="sidebarToggle"
      onclick="toggleSidebar()"
      aria-label="Toggle Sidebar"
      aria-controls="sidebar"
      aria-expanded="true"
    >
      <i class="bi bi-list" id="sidebarToggleIcon"></i>
    </button>

    <div class="search-box">
      <i class="bi bi-search"></i>
      <input
        type="text"
        placeholder="Search tests, topics or questions..."
      />
    </div>
  </div>

  <div class="profile-area">
    <div class="notification">
      <i class="bi bi-bell"></i>
      <span></span>
    </div>

    <div class="dropdown">
      <button
        type="button"
        class="profile profile-dropdown-btn dropdown-toggle"
        data-bs-toggle="dropdown"
        aria-expanded="false"
      >
        <img src="{{ $portalAvatarUrl }}" alt="{{ $portalName }}" />

        <div>
          <strong>{{ $portalName }}</strong>
          <small>{{ $portalCategory }}</small>
        </div>

        <i class="bi bi-chevron-down ms-2"></i>
      </button>

      <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
        <li>
          <a class="dropdown-item" href="{{ route('student.profile') }}">
            <i class="bi bi-person-circle me-2"></i>My Profile
          </a>
        </li>
        <li>
          <a class="dropdown-item" href="{{ route('student.account') }}">
            <i class="bi bi-receipt-cutoff me-2"></i>Courses &amp; Fees
          </a>
        </li>
        <li>
          <a class="dropdown-item" href="{{ route('student.settings') }}">
            <i class="bi bi-gear me-2"></i>Settings
          </a>
        </li>
        <li><hr class="dropdown-divider" /></li>
        <li>
          <form method="POST" action="{{ route('student.logout') }}">
            @csrf
            <button type="submit" class="dropdown-item text-danger">
              <i class="bi bi-box-arrow-right me-2"></i>Logout
            </button>
          </form>
        </li>
      </ul>
    </div>
  </div>
</header>
