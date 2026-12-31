<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Medivance | Center Panel')</title>
<link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script>
tailwind.config = {
  theme: {
    extend: {
      fontFamily: { sans: ['Inter', 'sans-serif'] },
      colors: {
        navy: '#0b2347',
        navyDeep: '#091e3d',
        gold: '#f8c832',
        canvas: '#f4f7fb'
      },
      boxShadow: {
        card: '0 1px 3px rgba(11, 35, 71, 0.05), 0 6px 20px rgba(11, 35, 71, 0.03)',
        elevated: '0 10px 30px rgba(11, 35, 71, 0.08)'
      }
    }
  }
}
</script>
<style>
  * { scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent; }
  body { font-family: 'Inter', sans-serif; }
  .center-sidebar { transition: transform .25s cubic-bezier(.4, 0, .2, 1); }
  .center-nav-item {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 10px 13px;
    border-radius: 10px;
    color: #c5d0df;
    font-size: 13px;
    font-weight: 500;
    transition: all .18s ease;
  }
  .center-nav-item:hover {
    background: rgba(255, 255, 255, 0.08);
    color: #ffffff;
  }
  .center-nav-item.active {
    background: #f8c832;
    color: #0b2347;
    font-weight: 700;
    box-shadow: 0 4px 14px rgba(248, 200, 50, 0.25);
  }
  .center-card {
    background: #ffffff;
    border: 1px solid #e6ecf4;
    border-radius: 14px;
    box-shadow: 0 1px 3px rgba(11, 35, 71, 0.04);
  }
  .center-input {
    width: 100%;
    border-radius: 10px;
    border: 1px solid #dce4ef;
    background: #f8fafc;
    padding: 10px 13px;
    font-size: 13.5px;
    color: #0f172a;
    outline: none;
    transition: all .15s ease;
  }
  .center-input:focus {
    background: #ffffff;
    border-color: #0b2347;
    box-shadow: 0 0 0 3px rgba(11, 35, 71, 0.08);
  }
  .center-label {
    display: block;
    margin-bottom: 6px;
    font-size: 12px;
    font-weight: 600;
    color: #334155;
  }
  @media (max-width: 1023px) {
    .center-sidebar { transform: translateX(-100%); }
    .center-sidebar.open { transform: translateX(0); }
    .center-overlay.show { display: block; }
  }
  @media print {
    .no-print { display: none !important; }
    main { margin-left: 0 !important; }
  }
</style>
@stack('styles')
</head>

<body class="bg-canvas text-slate-800 antialiased">

  <div id="centerOverlay" onclick="toggleCenterSidebar()"
    class="center-overlay no-print fixed inset-0 z-30 hidden bg-slate-900/50 backdrop-blur-[1px] lg:hidden"></div>

  @include('partials.center.sidebar')

  <main class="min-h-screen lg:ml-[264px]">
    @include('partials.center.topbar')

    <div class="mx-auto max-w-[1480px] p-4 sm:p-6 lg:p-8">
      @yield('content')

      <footer class="no-print mt-10 flex flex-col items-center justify-between gap-2 border-t border-slate-200/80 pt-5 text-xs text-slate-400 sm:flex-row">
        <p>© {{ date('Y') }} Medivance Education · Center Management Panel</p>
        <div class="flex items-center gap-4">
          <span>{{ auth('center')->user()->studyCenter->name }} ({{ auth('center')->user()->studyCenter->code }})</span>
          <a href="{{ route('home') }}" class="font-medium text-navy hover:underline">Public Website</a>
        </div>
      </footer>
    </div>
  </main>

  <!-- Toast Notification -->
  <div id="centerToast"
    class="no-print fixed bottom-5 right-5 z-[70] hidden max-w-sm items-center gap-2.5 rounded-xl bg-navy px-4 py-3 text-xs font-semibold text-white shadow-elevated">
    <i class="bi bi-check-circle-fill text-gold text-sm"></i>
    <span id="centerToastText"></span>
  </div>

  <script>
    function toggleCenterSidebar() {
      const sidebar = document.getElementById('centerSidebar');
      const overlay = document.getElementById('centerOverlay');
      sidebar.classList.toggle('open');
      overlay.classList.toggle('show');
    }

    function showCenterToast(message) {
      const box = document.getElementById('centerToast');
      const text = document.getElementById('centerToastText');
      text.textContent = message;
      box.classList.remove('hidden');
      box.classList.add('flex');

      clearTimeout(window.centerToastTimer);
      window.centerToastTimer = setTimeout(() => {
        box.classList.add('hidden');
        box.classList.remove('flex');
      }, 2800);
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        const sidebar = document.getElementById('centerSidebar');
        const overlay = document.getElementById('centerOverlay');
        if (sidebar) sidebar.classList.remove('open');
        if (overlay) overlay.classList.remove('show');
      }
    });
  </script>
  @stack('scripts')
</body>
</html>
