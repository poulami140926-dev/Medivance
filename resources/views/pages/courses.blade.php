@extends('layouts.app')

@section('title', 'Courses | Medivance Education | NEET JEE Coaching Institute | Best NEET Coaching Centre at Arambagh')

@php
  $classroomCourses = $courses
    ->filter(fn ($course) => in_array($course->delivery_mode, ['Both Offline & Online', 'Offline Classroom Only'], true) && $course->offline_fee !== null)
    ->values();
  $onlineCourses = $courses
    ->filter(fn ($course) => in_array($course->delivery_mode, ['Both Offline & Online', 'Online Live Only'], true) && $course->online_fee !== null)
    ->values();
  $courseModes = [
    [
      'id' => 'classroom-courses',
      'class' => 'classroom',
      'title' => 'Classroom courses',
      'eyebrow' => 'LEARN TOGETHER, IN PERSON',
      'description' => 'Build strong concepts with face-to-face teaching, a focused classroom and on-campus guidance.',
      'icon' => 'bi-building',
      'fee' => 'offline_fee',
      'fee_label' => 'Classroom tuition',
      'courses' => $classroomCourses,
    ],
    [
      'id' => 'online-courses',
      'class' => 'online',
      'title' => 'Online courses',
      'eyebrow' => 'QUALITY LEARNING, WHEREVER YOU ARE',
      'description' => 'Study from wherever you are with guided online lessons and a structured preparation plan.',
      'icon' => 'bi-laptop',
      'fee' => 'online_fee',
      'fee_label' => 'Online tuition',
      'courses' => $onlineCourses,
    ],
  ];
@endphp

@push('styles')
  <style>
    .course-catalog {
      padding: 48px 0 80px;
      background: #f5f7fb;
      color: #172b4d;
    }

    .course-catalog-hero {
      position: relative;
      display: flex;
      min-height: 340px;
      align-items: center;
      justify-content: space-between;
      gap: 32px;
      overflow: hidden;
      padding: clamp(32px, 6vw, 64px);
      border-radius: 28px;
      background:
        radial-gradient(ellipse at 86% 20%, rgb(65 148 255 / 28%), transparent 32%),
        linear-gradient(120deg, #082a5e 0%, #0c477f 60%, #12609a 100%);
      box-shadow: 0 24px 60px rgb(18 54 100 / 18%);
      color: #fff;
    }

    .course-catalog-hero::after {
      position: absolute;
      right: -100px;
      bottom: -240px;
      width: 430px;
      height: 430px;
      border: 1px solid rgb(255 255 255 / 15%);
      border-radius: 50%;
      box-shadow: 0 0 0 34px rgb(255 255 255 / 4%), 0 0 0 70px rgb(255 255 255 / 3%);
      content: "";
      pointer-events: none;
    }

    .course-catalog-hero-copy {
      position: relative;
      z-index: 1;
      max-width: 700px;
    }

    .course-catalog-kicker,
    .course-mode-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 1.4px;
    }

    .course-catalog-kicker {
      padding: 9px 13px;
      border: 1px solid rgb(255 255 255 / 22%);
      border-radius: 999px;
      background: rgb(255 255 255 / 9%);
      color: #ffe28a;
    }

    .course-catalog-hero h1 {
      max-width: 640px;
      margin: 22px 0 14px;
      color: #fff;
      font-size: clamp(36px, 5vw, 58px);
      font-weight: 850;
      letter-spacing: -1.8px;
      line-height: 1.08;
    }

    .course-catalog-hero p {
      max-width: 560px;
      margin: 0;
      color: rgb(255 255 255 / 78%);
      font-size: 16px;
      line-height: 1.75;
    }

    .course-catalog-highlights {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 25px;
    }

    .course-catalog-highlights span {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 9px 13px;
      border-radius: 999px;
      background: rgb(255 255 255 / 10%);
      color: #fff;
      font-size: 12px;
      font-weight: 650;
    }

    .course-catalog-highlights i {
      color: #ffda70;
    }

    .course-catalog-visual {
      position: relative;
      z-index: 1;
      display: grid;
      width: 170px;
      height: 170px;
      flex: 0 0 170px;
      place-items: center;
      border: 1px solid rgb(255 255 255 / 22%);
      border-radius: 42px;
      background: linear-gradient(145deg, rgb(255 255 255 / 20%), rgb(255 255 255 / 5%));
      color: #ffe28a;
      font-size: 76px;
      transform: rotate(5deg);
    }

    .course-mode {
      --mode-accent: #bb8b13;
      --mode-tint: #fff7df;
      margin-top: 54px;
      scroll-margin-top: 24px;
    }

    .course-mode--online {
      --mode-accent: #1768b5;
      --mode-tint: #eaf4ff;
    }

    .course-mode-heading {
      display: flex;
      align-items: end;
      justify-content: space-between;
      gap: 20px;
      margin-bottom: 23px;
    }

    .course-mode-title {
      display: flex;
      align-items: center;
      gap: 17px;
    }

    .course-mode-icon {
      display: grid;
      width: 58px;
      height: 58px;
      flex: 0 0 58px;
      place-items: center;
      border-radius: 18px;
      background: var(--mode-tint);
      color: var(--mode-accent);
      font-size: 25px;
    }

    .course-mode-eyebrow {
      color: var(--mode-accent);
      font-size: 10px;
      letter-spacing: 1.1px;
    }

    .course-mode-heading h2 {
      margin: 5px 0 0;
      color: #102b50;
      font-size: clamp(25px, 3vw, 34px);
      font-weight: 850;
      letter-spacing: -.7px;
    }

    .course-mode-description {
      max-width: 670px;
      margin: 7px 0 0;
      color: #6a7890;
      font-size: 14px;
      line-height: 1.65;
    }

    .course-mode-count {
      flex: 0 0 auto;
      padding: 9px 13px;
      border: 1px solid #e1e7f0;
      border-radius: 999px;
      background: #fff;
      color: #52627a;
      font-size: 12px;
      font-weight: 750;
    }

    .course-catalog-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(min(100%, 285px), 1fr));
      gap: 20px;
    }

    .course-catalog-card {
      display: flex;
      min-width: 0;
      flex-direction: column;
      padding: 24px;
      border: 1px solid #e4eaf2;
      border-radius: 20px;
      background: #fff;
      box-shadow: 0 8px 26px rgb(22 47 82 / 5%);
      transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
    }

    .course-catalog-card:hover {
      transform: translateY(-4px);
      border-color: color-mix(in srgb, var(--mode-accent) 32%, #e4eaf2);
      box-shadow: 0 18px 34px rgb(22 47 82 / 10%);
    }

    .course-catalog-card-head {
      display: flex;
      align-items: flex-start;
      gap: 14px;
    }

    .course-catalog-card-icon {
      display: grid;
      width: 52px;
      height: 52px;
      flex: 0 0 52px;
      place-items: center;
      border-radius: 16px;
      background: var(--mode-tint);
      color: var(--mode-accent);
      font-size: 23px;
    }

    .course-catalog-card-meta {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 7px;
      margin-bottom: 6px;
    }

    .course-catalog-category,
    .course-catalog-status {
      display: inline-flex;
      padding: 5px 8px;
      border-radius: 999px;
      font-size: 10px;
      font-weight: 800;
      letter-spacing: .3px;
      line-height: 1;
      text-transform: uppercase;
    }

    .course-catalog-category {
      background: #f0f3f8;
      color: #596a81;
    }

    .course-catalog-status--active {
      background: #e7f7ef;
      color: #188452;
    }

    .course-catalog-status--upcoming {
      background: #fff3da;
      color: #98670b;
    }

    .course-catalog-card h3 {
      margin: 0;
      color: #142d50;
      font-size: 20px;
      font-weight: 850;
      line-height: 1.3;
    }

    .course-catalog-target {
      margin: 5px 0 0;
      color: #7a8799;
      font-size: 12px;
      font-weight: 600;
    }

    .course-catalog-description {
      min-height: 68px;
      margin: 18px 0;
      color: #65748b;
      font-size: 13px;
      line-height: 1.7;
    }

    .course-catalog-details {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 18px;
    }

    .course-catalog-details span {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 7px 9px;
      border-radius: 8px;
      background: #f6f8fb;
      color: #5d6e84;
      font-size: 11px;
      font-weight: 650;
    }

    .course-catalog-details i {
      color: var(--mode-accent);
    }

    .course-catalog-price {
      display: flex;
      align-items: end;
      justify-content: space-between;
      gap: 12px;
      margin-top: auto;
      padding: 15px 0;
      border-top: 1px solid #edf0f5;
      border-bottom: 1px solid #edf0f5;
    }

    .course-catalog-price-label {
      display: block;
      margin-bottom: 4px;
      color: #738198;
      font-size: 11px;
      font-weight: 650;
    }

    .course-catalog-price strong {
      color: var(--mode-accent);
      font-size: 26px;
      font-weight: 900;
      letter-spacing: -.5px;
      line-height: 1.1;
    }

    .course-catalog-price small {
      color: #8490a2;
      font-size: 11px;
      font-weight: 600;
    }

    .course-catalog-admission {
      text-align: right;
    }

    .course-catalog-admission strong {
      color: #344a67;
      font-size: 14px;
      font-weight: 800;
    }

    .course-catalog-enquire {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: 17px;
      padding: 12px 15px;
      border-radius: 11px;
      background: #102f59;
      color: #fff;
      font-size: 13px;
      font-weight: 750;
      text-decoration: none;
      transition: background .2s ease, transform .2s ease;
    }

    .course-catalog-enquire:hover,
    .course-catalog-enquire:focus-visible {
      background: var(--mode-accent);
      color: #fff;
      transform: translateY(-1px);
    }

    .course-catalog-enquire:focus-visible {
      outline: 3px solid #82bfff;
      outline-offset: 3px;
    }

    .course-catalog-empty {
      padding: 30px 20px;
      border: 1px dashed #cbd6e5;
      border-radius: 16px;
      background: rgb(255 255 255 / 72%);
      color: #687890;
      text-align: center;
    }

    @media (max-width: 650px) {
      .course-catalog {
        padding: 24px 0 54px;
      }

      .course-catalog-hero {
        min-height: 0;
        padding: 30px 24px;
        border-radius: 21px;
      }

      .course-catalog-hero h1 {
        letter-spacing: -1px;
      }

      .course-catalog-visual {
        display: none;
      }

      .course-mode {
        margin-top: 40px;
      }

      .course-mode-heading {
        align-items: flex-start;
      }

      .course-mode-title {
        align-items: flex-start;
        gap: 12px;
      }

      .course-mode-icon {
        width: 48px;
        height: 48px;
        flex-basis: 48px;
        border-radius: 15px;
        font-size: 21px;
      }

      .course-mode-count {
        padding: 7px 9px;
        font-size: 10px;
      }

      .course-catalog-card {
        padding: 20px;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      .course-catalog-card,
      .course-catalog-enquire {
        transition: none;
      }

      .course-catalog-card:hover,
      .course-catalog-enquire:hover {
        transform: none;
      }
    }
  </style>
@endpush

@section('content')
  <div class="course-catalog">
    <div class="container">
      <header class="course-catalog-hero">
        <div class="course-catalog-hero-copy">
          <span class="course-catalog-kicker"><i class="bi bi-mortarboard-fill" aria-hidden="true"></i> MEDIVANCE PROGRAMMES</span>
          <h1>A learning path for every ambition.</h1>
          <p>Explore focused programmes for NEET, JEE and more. Choose the learning style that works best for you.</p>
          <div class="course-catalog-highlights">
            <span><i class="bi bi-building" aria-hidden="true"></i> Classroom learning</span>
            <span><i class="bi bi-wifi" aria-hidden="true"></i> Online learning</span>
            <span><i class="bi bi-person-check" aria-hidden="true"></i> Expert guidance</span>
          </div>
        </div>
        <div class="course-catalog-visual" aria-hidden="true">
          <i class="bi bi-book-half"></i>
        </div>
      </header>

      @foreach ($courseModes as $mode)
        <section class="course-mode course-mode--{{ $mode['class'] }}" aria-labelledby="{{ $mode['id'] }}-title">
          <div class="course-mode-heading">
            <div class="course-mode-title">
              <span class="course-mode-icon"><i class="bi {{ $mode['icon'] }}" aria-hidden="true"></i></span>
              <div>
                <span class="course-mode-eyebrow">{{ $mode['eyebrow'] }}</span>
                <h2 id="{{ $mode['id'] }}-title">{{ $mode['title'] }}</h2>
                <p class="course-mode-description">{{ $mode['description'] }}</p>
              </div>
            </div>
            <span class="course-mode-count">{{ $mode['courses']->count() }} {{ $mode['courses']->count() === 1 ? 'course' : 'courses' }}</span>
          </div>

          @if ($mode['courses']->isEmpty())
            <div class="course-catalog-empty">New {{ strtolower($mode['title']) }} will be announced soon. Please check back later.</div>
          @else
            <div class="course-catalog-grid" id="{{ $mode['id'] }}">
              @foreach ($mode['courses'] as $course)
                <article class="course-catalog-card">
                  <div class="course-catalog-card-head">
                    <span class="course-catalog-card-icon"><i class="bi {{ $course->icon }}" aria-hidden="true"></i></span>
                    <div>
                      <div class="course-catalog-card-meta">
                        <span class="course-catalog-category">{{ $course->category }}</span>
                        <span class="course-catalog-status course-catalog-status--{{ strtolower($course->status) }}">{{ $course->status }}</span>
                      </div>
                      <h3>{{ $course->name }}</h3>
                      <p class="course-catalog-target">{{ $course->target_class }}</p>
                    </div>
                  </div>

                  <p class="course-catalog-description">{{ $course->description }}</p>

                  <div class="course-catalog-details">
                    <span><i class="bi bi-clock" aria-hidden="true"></i>{{ $course->duration }}</span>
                    @if ($course->batch_slot)
                      <span><i class="bi bi-calendar-week" aria-hidden="true"></i>{{ $course->batch_slot }}</span>
                    @endif
                  </div>

                  <div class="course-catalog-price">
                    <div>
                      <span class="course-catalog-price-label">{{ $mode['fee_label'] }}</span>
                      <strong>₹{{ number_format($course->{$mode['fee']}) }}</strong>
                      <small>/ year</small>
                    </div>
                    <div class="course-catalog-admission">
                      <span class="course-catalog-price-label">Admission fee</span>
                      <strong>₹{{ number_format($course->admission_fee) }}</strong>
                    </div>
                  </div>

                  <a href="{{ route('contact', ['course' => $course->name]) }}" class="course-catalog-enquire">
                    Enquire about this course <i class="bi bi-arrow-right" aria-hidden="true"></i>
                  </a>
                </article>
              @endforeach
            </div>
          @endif
        </section>
      @endforeach
    </div>
  </div>
@endsection
