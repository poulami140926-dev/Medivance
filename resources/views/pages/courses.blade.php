@extends('layouts.app')

@section('title', 'Courses | Medivance Education | NEET JEE Coaching Institute | Best NEET Coaching Centre at Arambagh')

@section('content')
  <section class="programme-section offline-programmes">
    <div class="container">
      <div class="programme-hero online-hero">
        <div class="programme-hero-content">
          <span class="programme-tag">
            <i class="bi bi-mortarboard"></i>
            OUR PROGRAMMES
          </span>
          <h2>Find the Right Course<br>for Your Success</h2>
          <p>Explore Medivance programmes, course details, and current fee structures.</p>
          <div class="programme-feature">
            <span><i class="bi bi-laptop"></i> Online &amp; Classroom Learning</span>
            <span><i class="bi bi-people"></i> Expert Faculty</span>
          </div>
        </div>
      </div>

      <section class="course-fee-section">
        <div class="text-center mb-5">
          <span class="course-level">MEDIVANCE EDUCATION</span>
          <h2>Course Fee Structure</h2>
          <p>Choose a programme that fits your academic goals.</p>
        </div>

        @if ($courses->isEmpty())
          <div class="alert alert-info text-center">New courses will be listed here soon.</div>
        @else
          <div class="course-grid offline-grid">
            @foreach ($courses as $course)
              <article class="course-fee-card offline-card">
                <div class="course-card-top">
                  <div class="course-card-icon">
                    <i class="bi {{ $course->icon }}"></i>
                  </div>
                  <div>
                    <span class="course-level">{{ $course->target_class }}</span>
                    <h4>{{ $course->name }}</h4>
                  </div>
                </div>

                <p>{{ $course->description }}</p>
                <p class="mb-2"><strong>{{ $course->category }}</strong> · {{ $course->status }}</p>

                <div class="course-duration">
                  <i class="bi bi-clock"></i> {{ $course->duration }}
                </div>
                <div class="course-duration">
                  <i class="bi bi-laptop"></i> {{ str_replace(' & ', ' and ', $course->delivery_mode) }}
                </div>

                <div class="mt-3 rounded-3 bg-light p-3">
                  @if ($course->offline_fee !== null)
                    <div class="d-flex justify-content-between gap-2">
                      <span>Offline Fee</span><strong>₹{{ number_format($course->offline_fee) }}</strong>
                    </div>
                  @endif
                  @if ($course->online_fee !== null)
                    <div class="d-flex justify-content-between gap-2">
                      <span>Online Fee</span><strong>₹{{ number_format($course->online_fee) }}</strong>
                    </div>
                  @endif
                  <div class="d-flex justify-content-between gap-2">
                    <span>Admission Fee</span><strong>₹{{ number_format($course->admission_fee) }}</strong>
                  </div>
                </div>

                <a href="{{ route('contact', ['course' => $course->name]) }}" class="course-enquire-btn mt-3">
                  Enquire Now <i class="bi bi-arrow-right"></i>
                </a>
              </article>
            @endforeach
          </div>
        @endif
      </section>
    </div>
  </section>
@endsection
