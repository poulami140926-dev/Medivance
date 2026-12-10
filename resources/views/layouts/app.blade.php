<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Medivance Education | NEET JEE Coaching Institute')</title>
  <meta name="description"
    content="@yield('meta_description', 'Medivance Education - NEET, JEE, CBSE and Olympiad coaching and academic preparation.')" />
  <link rel="icon" type="image/png" href="{{ asset('img/medivance.png') }}" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
  @stack('styles')
</head>

<body>
  @include('partials.top-strip')
  @include('partials.navbar')

  <main>
    @yield('content')
  </main>

  @include('partials.footer')

  <!-- FLOATING ACTIONS -->
  <a href="https://wa.me/918697573049" class="floating-whatsapp" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
    <i class="bi bi-whatsapp"></i>
  </a>

  <a href="#home" class="back-top" aria-label="Back to top">
    <i class="bi bi-arrow-up"></i>
  </a>

  @stack('modals')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/script.js') }}"></script>
  @stack('scripts')
</body>

</html>
