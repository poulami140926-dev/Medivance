<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Student Portal | MEDIVANCE')</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}" />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
      rel="stylesheet"
    />

    <link rel="stylesheet" href="{{ asset('css/student-portal.css') }}?v={{ filemtime(public_path('css/student-portal.css')) }}" />
    <style>
      .sidebar form button.nav-link {
        width: 100%;
        border: 0;
        background: transparent;
        text-align: left;
      }
      .profile-dropdown-btn {
        background: transparent;
        border: 0;
        padding: 0;
        text-align: left;
      }
      .profile-dropdown-btn::after {
        display: none;
      }
    </style>
    @stack('styles')
  </head>

  <body>
    @include('partials.student.sidebar')

    <!-- MOBILE OVERLAY -->
    <div
      class="sidebar-overlay"
      id="sidebarOverlay"
      onclick="closeSidebar()"
    ></div>

    <!-- MAIN CONTENT -->
    <main class="main-content">
      @include('partials.student.topbar')

      <div class="dashboard-body">
        @yield('content')

        <!-- FOOTER -->
        <div class="text-center py-4 text-muted small">
          © {{ date('Y') }} MEDIVANCE. All Rights Reserved.
        </div>
      </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/student-portal.js') }}?v={{ filemtime(public_path('js/student-portal.js')) }}"></script>
    @stack('scripts')
  </body>
</html>
