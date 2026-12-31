@extends('layouts.student')

@section('title', 'My Results | MEDIVANCE')

@section('content')
@php
  $examGoal = $student->course_category ?: ($student->course_name ?: 'NEET');
  $avatarUrl = 'https://ui-avatars.com/api/?name='.urlencode($student->student_name).'&background=1768cf&color=fff';
@endphp

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
  <div>
    <div class="page-title">My Results</div>
    <div class="text-muted small">
      Track your exam performance and progress
    </div>
  </div>

  <div class="d-flex align-items-center gap-2">
    <span class="badge bg-primary-subtle text-primary p-2">{{ $examGoal }}</span>
    <img
      src="{{ $avatarUrl }}"
      width="42"
      height="42"
      alt="{{ $student->student_name }}"
      class="rounded-circle"
    />
  </div>
</div>

<!-- STAT CARDS -->
<div class="row g-3 mb-4">
  <!-- Total Tests -->
  <div class="col-xl-3 col-md-6">
    <div class="stat-card stat-blue">
      <div class="d-flex justify-content-between align-items-center">
        <div class="stat-label">Total Tests</div>
        <div class="stat-icon">
          <i class="bi bi-journal-check"></i>
        </div>
      </div>
      <div class="stat-value">24</div>
      <small><i class="bi bi-arrow-up"></i> 4 this month</small>
    </div>
  </div>

  <!-- Average Score -->
  <div class="col-xl-3 col-md-6">
    <div class="stat-card stat-green">
      <div class="d-flex justify-content-between align-items-center">
        <div class="stat-label">Average Score</div>
        <div class="stat-icon">
          <i class="bi bi-graph-up-arrow"></i>
        </div>
      </div>
      <div class="stat-value">78.5%</div>
      <small><i class="bi bi-check-circle"></i> Good performance</small>
    </div>
  </div>

  <!-- Best Score -->
  <div class="col-xl-3 col-md-6">
    <div class="stat-card stat-orange">
      <div class="d-flex justify-content-between align-items-center">
        <div class="stat-label">Best Score</div>
        <div class="stat-icon">
          <i class="bi bi-trophy"></i>
        </div>
      </div>
      <div class="stat-value">92%</div>
      <small><i class="bi bi-star-fill"></i> Personal best</small>
    </div>
  </div>

  <!-- Tests Passed -->
  <div class="col-xl-3 col-md-6">
    <div class="stat-card stat-purple">
      <div class="d-flex justify-content-between align-items-center">
        <div class="stat-label">Tests Passed</div>
        <div class="stat-icon">
          <i class="bi bi-check-circle"></i>
        </div>
      </div>
      <div class="stat-value">19</div>
      <small><i class="bi bi-award"></i> Out of 24 tests</small>
    </div>
  </div>
</div>

<!-- CHARTS -->
<div class="row g-3 mb-4">
  <div class="col-lg-8">
    <div class="content-card">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h6 class="fw-bold mb-1">Performance Overview</h6>
          <small class="text-muted">Your recent test score progress</small>
        </div>
        <select class="form-select form-select-sm" style="width: 130px">
          <option>Last 6 Tests</option>
          <option>Last 12 Tests</option>
        </select>
      </div>

      <div class="chart-area">
        <canvas id="performanceChart"></canvas>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="content-card">
      <h6 class="fw-bold mb-1">Subject Performance</h6>
      <small class="text-muted">Your subject-wise accuracy</small>

      <div class="mt-4">
        <div class="d-flex justify-content-between mb-2">
          <span class="small fw-semibold">Physics</span>
          <span class="small fw-bold">72%</span>
        </div>
        <div class="progress subject-progress mb-4">
          <div class="progress-bar bg-primary" style="width: 72%"></div>
        </div>

        <div class="d-flex justify-content-between mb-2">
          <span class="small fw-semibold">Chemistry</span>
          <span class="small fw-bold">85%</span>
        </div>
        <div class="progress subject-progress mb-4">
          <div class="progress-bar bg-success" style="width: 85%"></div>
        </div>

        <div class="d-flex justify-content-between mb-2">
          <span class="small fw-semibold">Biology</span>
          <span class="small fw-bold">91%</span>
        </div>
        <div class="progress subject-progress mb-4">
          <div class="progress-bar bg-warning" style="width: 91%"></div>
        </div>
      </div>

      <div class="bg-light rounded-3 p-3 mt-3">
        <div class="small text-muted">Strongest Subject</div>
        <div class="fw-bold text-success mt-1">
          <i class="bi bi-award"></i> Biology
        </div>
      </div>
    </div>
  </div>
</div>

<!-- TEST HISTORY -->
<div class="content-card">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
      <h6 class="fw-bold mb-1">Recent Test Results</h6>
      <small class="text-muted">Your completed examination history</small>
    </div>

    <div class="d-flex gap-2">
      <input
        type="text"
        id="searchTest"
        class="form-control form-control-sm"
        placeholder="Search test..."
        style="width: 160px"
      />

      <select
        class="form-select form-select-sm"
        id="filterStatus"
        style="width: 120px"
      >
        <option value="all">All Status</option>
        <option value="pass">Passed</option>
        <option value="fail">Failed</option>
      </select>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead>
        <tr>
          <th>TEST NAME</th>
          <th>SUBJECT</th>
          <th>DATE</th>
          <th>SCORE</th>
          <th>ACCURACY</th>
          <th>STATUS</th>
        </tr>
      </thead>

      <tbody id="resultTable">
        <tr data-status="pass">
          <td class="test-name">NEET Full Mock Test 01</td>
          <td>All Subjects</td>
          <td>16 Dec 2026</td>
          <td class="fw-bold">720 / 800</td>
          <td>90%</td>
          <td>
            <span class="status-badge status-pass">Passed</span>
          </td>
        </tr>

        <tr data-status="pass">
          <td class="test-name">Physics Chapter Test</td>
          <td>Physics</td>
          <td>14 Dec 2026</td>
          <td class="fw-bold">82 / 100</td>
          <td>86%</td>
          <td>
            <span class="status-badge status-pass">Passed</span>
          </td>
        </tr>

        <tr data-status="fail">
          <td class="test-name">Chemistry Practice Test</td>
          <td>Chemistry</td>
          <td>12 Dec 2026</td>
          <td class="fw-bold">38 / 100</td>
          <td>42%</td>
          <td>
            <span class="status-badge status-fail">Failed</span>
          </td>
        </tr>

        <tr data-status="pass">
          <td class="test-name">Biology Unit Test 03</td>
          <td>Biology</td>
          <td>10 Dec 2026</td>
          <td class="fw-bold">91 / 100</td>
          <td>94%</td>
          <td>
            <span class="status-badge status-pass">Passed</span>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- RESULT DETAIL MODAL -->
<div class="modal fade" id="resultModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Test Result Details</h5>
        <button
          type="button"
          class="btn-close"
          data-bs-dismiss="modal"
        ></button>
      </div>

      <div class="modal-body p-4">
        <h5 id="modalTestName" class="fw-bold"></h5>

        <div class="row g-3 mt-2">
          <div class="col-6">
            <div class="bg-light rounded-3 p-3">
              <small class="text-muted">Score</small>
              <h4 id="modalScore" class="fw-bold mb-0"></h4>
            </div>
          </div>

          <div class="col-6">
            <div class="bg-light rounded-3 p-3">
              <small class="text-muted">Accuracy</small>
              <h4 id="modalAccuracy" class="fw-bold mb-0"></h4>
            </div>
          </div>
        </div>

        <div class="mt-3">Status: <strong id="modalStatus"></strong></div>
      </div>
    </div>
  </div>
</div>
@endsection
