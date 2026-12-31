<!-- TOP STRIP -->
<div class="top-strip">
  <div class="container d-flex justify-content-between">
    <div>
      <span><i class="bi bi-telephone me-1"></i> @include('partials.phone-numbers')</span>
      <span class="ms-3"><i class="bi bi-envelope me-1"></i>info@medivanceedu.in</span>
    </div>
    <div>
      <a href="{{ route('contact') }}">Admission Enquiry</a>
      <a href="{{ Auth::guard('student')->check() ? route('student.dashboard') : route('login') }}">
        {{ Auth::guard('student')->check() ? 'Student Portal' : 'Student Login' }}
      </a>
      <a href="{{ route('center.login') }}">Center Login</a>
    </div>
  </div>
</div>
