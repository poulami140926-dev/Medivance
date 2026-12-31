<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg main-nav">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">
      <img src="{{ asset('img/medivance.webp') }}" class="nav-logo" alt="Medivance Education" width="520" height="174" decoding="async" />
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">HOME</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('courses') ? 'active' : '' }}" href="{{ route('courses') }}">COURSES</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">ABOUT US</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('faculty') ? 'active' : '' }}" href="{{ route('faculty') }}">FACULTY</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('reviews') ? 'active' : '' }}" href="{{ route('reviews') }}">REVIEWS</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('scholarship') ? 'active' : '' }}" href="{{ route('scholarship') }}">SCHOLARSHIP</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">CONTACT</a>
        </li>

        <li class="nav-item ms-lg-3">
          <a href="{{ route('contact') }}" class="nav-enquiry">ENQUIRE NOW <i class="bi bi-arrow-right"></i></a>
        </li>
      </ul>
    </div>
  </div>
</nav>
