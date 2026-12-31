<!doctype html>
<html lang="en">


<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>@yield('title', 'Medivance Education | NEET JEE Coaching Institute | Best NEET Coaching Centre at Arambagh')</title>

    <meta name="description"
        content="@yield('meta_description', 'Medivance Education is focused on helping students prepare for medical and engineering entrance examinations through structured NEET and JEE coaching.')" />

    <meta name="keywords"
        content="Best NEET Coaching Centre at Arambagh, Best JEE Coaching Centre at Arambagh, NEET Coaching in West Bengal, JEE Coaching in West Bengal, Top NEET Institute at Arambagh, Top JEE Institute at Arambagh, Affordable NEET Coaching at Arambagh, Affordable JEE Coaching at Arambagh, NEET Classes Near Me, JEE Classes Near Me, Medical Entrance Coaching at Arambagh, Engineering Entrance Coaching at Arambagh, Best NEET Preparation Institute for Class 11 and 12, Best Coaching for NEET Dropper Students, JEE Main and Advanced Preparation Classes, NEET Online and Offline Coaching Classes, Experienced Faculty for NEET and JEE Preparation, Small Batch NEET Coaching Centre, NEET Mock Test and Practice Classes, JEE Main Previous Year Question Practice, Complete NEET and JEE Foundation Course, Affordable Medical and Engineering Entrance Coaching, NEET Admission 2027, JEE Admission 2027, NEET Coaching Admission Open, JEE Coaching Admission Open, NEET Scholarship Test, JEE Scholarship Admission, NEET Crash Course 2027, JEE Crash Course 2027, NEET Repeater Batch Admission, JEE Repeater Batch Admission" />

    <meta name="robots" content="index, follow" />
    <meta name="googlebot" content="index, follow" />
    <meta name="author" content="Medivance Education" />

    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}" />

    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.min.css') }}?v={{ filemtime(public_path('css/style.min.css')) }}" />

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

  <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script defer src="{{ asset('js/script.min.js') }}?v={{ filemtime(public_path('js/script.min.js')) }}"></script>
  @stack('scripts')
</body>

</html>
