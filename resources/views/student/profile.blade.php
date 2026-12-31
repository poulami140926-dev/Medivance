@extends('layouts.student')

@section('title', 'My Profile | MEDIVANCE')

@section('content')
@php
  $avatarUrl = 'https://ui-avatars.com/api/?name='.urlencode($student->student_name).'&background=ffffff&color=092653&size=150';
  $examGoal = $student->course_category ?: ($student->course_name ?: 'NEET');
  $addressParts = array_filter([
      $student->street_address,
      $student->city,
      $student->district_state,
      $student->pin_code,
  ]);
  $fullAddress = $addressParts ? implode(', ', $addressParts) : '—';
@endphp

<div class="profile-container">
  <!-- PAGE HEADING -->
  <div class="page-heading">
    <h3>My Profile</h3>
    <p>View your personal information and academic details.</p>
  </div>

  <!-- PROFILE HEADER -->
  <section class="profile-header">
    <div class="row align-items-center g-3">
      <div class="col-auto">
        <img
          src="{{ $avatarUrl }}"
          class="profile-avatar"
          id="profileImage"
          alt="{{ $student->student_name }}"
        />
      </div>

      <div class="col">
        <h3 id="headerName">{{ $student->student_name }}</h3>
        <p>
          <i class="bi bi-envelope me-1"></i> {{ $student->email ?: 'No email added' }}
          <span class="mx-2">·</span>
          <i class="bi bi-telephone me-1"></i> {{ $student->student_phone }}
        </p>
        <span class="student-badge">
          <i class="bi bi-patch-check-fill me-1"></i> {{ strtoupper($examGoal) }} STUDENT
        </span>
      </div>

      <div class="col-md-auto">
        <a href="{{ route('student.settings') }}" class="edit-btn text-decoration-none d-inline-flex align-items-center">
          <i class="bi bi-shield-lock me-1"></i> Account Settings
        </a>
      </div>
    </div>
  </section>

  <!-- PROFILE STATISTICS -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="profile-stats">
        <h4>24</h4>
        <small>Tests Attempted</small>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="profile-stats">
        <h4>82%</h4>
        <small>Average Score</small>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="profile-stats">
        <h4>156</h4>
        <small>Best Rank</small>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="profile-stats">
        <h4>48h</h4>
        <small>Study Hours</small>
      </div>
    </div>
  </div>

  <!-- PROFILE INFORMATION -->
  <div class="row g-3">
    <!-- PERSONAL DETAILS -->
    <div class="col-lg-6">
      <div class="profile-card">
        <div class="card-heading">
          <h5>Personal Information</h5>
          <i class="bi bi-person-circle"></i>
        </div>

        <div class="row">
          <div class="col-sm-6 info-item">
            <span class="info-label">Full Name</span>
            <div class="info-value" id="fullName">{{ $student->student_name }}</div>
          </div>

          <div class="col-sm-6 info-item">
            <span class="info-label">Date of Birth</span>
            <div class="info-value" id="dob">{{ $student->date_of_birth?->format('d F Y') ?? '—' }}</div>
          </div>

          <div class="col-sm-6 info-item">
            <span class="info-label">Gender</span>
            <div class="info-value" id="gender">{{ $student->gender ?: '—' }}</div>
          </div>

          <div class="col-sm-6 info-item">
            <span class="info-label">Mobile Number</span>
            <div class="info-value" id="mobile">{{ $student->student_phone }}</div>
          </div>

          <div class="col-12 info-item">
            <span class="info-label">Email Address</span>
            <div class="info-value" id="email">{{ $student->email ?: '—' }}</div>
          </div>

          <div class="col-12 info-item">
            <span class="info-label">Address</span>
            <div class="info-value" id="address">{{ $fullAddress }}</div>
          </div>
        </div>
      </div>
    </div>

    <!-- ACADEMIC DETAILS -->
    <div class="col-lg-6">
      <div class="profile-card">
        <div class="card-heading">
          <h5>Academic Information</h5>
          <i class="bi bi-mortarboard"></i>
        </div>

        <div class="row">
          <div class="col-sm-6 info-item">
            <span class="info-label">Exam Category</span>
            <div class="info-value" id="examCategory">{{ $examGoal }}</div>
          </div>

          <div class="col-sm-6 info-item">
            <span class="info-label">Current Class</span>
            <div class="info-value" id="currentClass">{{ $student->current_class ?: '—' }}</div>
          </div>

          <div class="col-sm-6 info-item">
            <span class="info-label">School / Institute</span>
            <div class="info-value" id="institute">{{ $student->school_name ?: '—' }}</div>
          </div>

          <div class="col-sm-6 info-item">
            <span class="info-label">Board</span>
            <div class="info-value" id="board">{{ $student->education_board ?: '—' }}</div>
          </div>

          <div class="col-sm-6 info-item">
            <span class="info-label">Admission Date</span>
            <div class="info-value" id="admissionDate">{{ $student->admission_date?->format('d M Y') ?? '—' }}</div>
          </div>

          <div class="col-sm-6 info-item">
            <span class="info-label">Student ID</span>
            <div class="info-value">{{ $student->student_code ?: '—' }}</div>
          </div>

          @if ($student->studyCenter)
            <div class="col-12 info-item">
              <span class="info-label">Study Center</span>
              <div class="info-value">{{ $student->studyCenter->name }} ({{ $student->studyCenter->code }})</div>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="alert alert-info border-0 shadow-sm mt-4 mb-0 small d-flex align-items-center gap-2">
    <i class="bi bi-info-circle-fill fs-5"></i>
    <span>To request updates to your official admission details, please contact your study center.</span>
  </div>
</div>
@endsection
