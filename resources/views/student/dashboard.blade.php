@extends('layouts.student')

@section('title', 'Student Dashboard | MEDIVANCE')

@section('content')
@php
  $firstName = \Illuminate\Support\Str::before(trim($student->student_name), ' ') ?: $student->student_name;
  $examGoal = $student->course_category ?: ($student->course_name ?: 'NEET');
@endphp

<!-- WELCOME -->
<section class="welcome-banner">
  <div>
    <h2>Welcome Back, <span>{{ $firstName }}!</span></h2>
    <p>Continue your {{ $examGoal }} preparation and move closer to your goal.</p>
  </div>

  <a href="{{ route('student.exam') }}" class="welcome-tag text-decoration-none">
    <i class="bi bi-heart-pulse fs-4"></i>
    <span>Online Exam</span>
    <i class="bi bi-arrow-up-right-circle ms-2"></i>
  </a>
</section>

<!-- STAT CARDS -->
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon blue">
        <i class="bi bi-journal-check"></i>
      </div>
      <h3>24</h3>
      <p>Tests Attempted</p>
      <small class="text-success">
        <i class="bi bi-arrow-up"></i> Keep it up!
      </small>
    </div>
  </div>

  <div class="col-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon green">
        <i class="bi bi-graph-up-arrow"></i>
      </div>
      <h3>82%</h3>
      <p>Average Score</p>
      <small class="text-success">Good performance</small>
    </div>
  </div>

  <div class="col-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon yellow">
        <i class="bi bi-trophy"></i>
      </div>
      <h3>156</h3>
      <p>Best Rank</p>
      <small class="text-warning">All India Rank</small>
    </div>
  </div>

  <div class="col-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon purple">
        <i class="bi bi-clock-history"></i>
      </div>
      <h3>48h</h3>
      <p>Study Time</p>
      <small class="text-primary">Total learning time</small>
    </div>
  </div>
</div>

<!-- PERFORMANCE & RECENT RESULTS -->
<div class="row g-3 mb-4">
  <div class="col-lg-7">
    <div class="dashboard-card h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>Performance Overview</h5>
        <span class="small text-muted">Last 6 Tests</span>
      </div>

      <div style="height: 260px">
        <canvas id="performanceChart"></canvas>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="dashboard-card h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>Recent Results</h5>
        <a
          href="{{ route('student.results') }}"
          class="small text-primary text-decoration-none"
        >
          View All
        </a>
      </div>

      <div class="result-item">
        <div>
          <strong>NEET Full Mock Test 01</strong>
          <small>15 Dec 2026</small>
        </div>
        <span class="result-score">85%</span>
      </div>

      <div class="result-item">
        <div>
          <strong>Physics Practice Test</strong>
          <small>12 Dec 2026</small>
        </div>
        <span class="result-score">78%</span>
      </div>

      <div class="result-item">
        <div>
          <strong>Chemistry Mock Test</strong>
          <small>10 Dec 2026</small>
        </div>
        <span class="result-score">91%</span>
      </div>

      <a
        href="{{ route('student.results') }}"
        class="btn btn-outline-primary btn-sm w-100 mt-3"
      >
        View All Results <i class="bi bi-arrow-right"></i>
      </a>
    </div>
  </div>
</div>

<!-- SUBJECT PERFORMANCE & ACCOUNT -->
<div class="row g-3">
  <div class="col-lg-6">
    <div class="dashboard-card h-100">
      <h5 class="mb-4">Subject Performance</h5>

      <div class="subject-progress">
        <div class="d-flex justify-content-between mb-2">
          <span>Physics</span>
          <strong>75%</strong>
        </div>
        <div class="progress">
          <div class="progress-bar bg-primary" style="width: 75%"></div>
        </div>
      </div>

      <div class="subject-progress">
        <div class="d-flex justify-content-between mb-2">
          <span>Chemistry</span>
          <strong>88%</strong>
        </div>
        <div class="progress">
          <div class="progress-bar bg-success" style="width: 88%"></div>
        </div>
      </div>

      <div class="subject-progress mb-0">
        <div class="d-flex justify-content-between mb-2">
          <span>Biology</span>
          <strong>92%</strong>
        </div>
        <div class="progress">
          <div class="progress-bar bg-warning" style="width: 92%"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="dashboard-card h-100">
      <h5 class="mb-3">My Account</h5>

      <a href="{{ route('student.profile') }}" class="account-link">
        <span><i class="bi bi-person-circle"></i> My Profile</span>
        <i class="bi bi-chevron-right"></i>
      </a>

      <a href="{{ route('student.account') }}" class="account-link">
        <span><i class="bi bi-receipt-cutoff"></i> Courses, Invoices &amp; Receipts</span>
        <i class="bi bi-chevron-right"></i>
      </a>

      <a href="{{ route('student.settings') }}" class="account-link">
        <span><i class="bi bi-gear"></i> Settings</span>
        <i class="bi bi-chevron-right"></i>
      </a>

      <a href="{{ route('student.results') }}" class="account-link">
        <span><i class="bi bi-bar-chart-line"></i> My Results</span>
        <i class="bi bi-chevron-right"></i>
      </a>

      <form method="POST" action="{{ route('student.logout') }}">
        @csrf
        <button type="submit" class="account-link text-danger w-100 border-0 bg-transparent text-start">
          <span><i class="bi bi-box-arrow-right"></i> Logout</span>
          <i class="bi bi-chevron-right"></i>
        </button>
      </form>
    </div>
  </div>
</div>
@endsection
