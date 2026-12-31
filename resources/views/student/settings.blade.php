@extends('layouts.student')

@section('title', 'Settings | MEDIVANCE')

@section('content')
<div class="settings-container">
  <!-- PAGE HEADING -->
  <div class="page-heading">
    <h3>Settings</h3>
    <p>Manage your account security and login password.</p>
  </div>

  @if (session('status'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i>{{ session('status') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger" role="alert">
      <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first() }}
    </div>
  @endif

  <div class="row g-3">
    <!-- LEFT INFO -->
    <div class="col-lg-4">
      <div class="settings-card">
        <div class="settings-heading">
          <div class="settings-icon">
            <i class="bi bi-shield-lock"></i>
          </div>
          <div>
            <h5>Account Security</h5>
            <p>Protect your student account</p>
          </div>
        </div>

        <div class="security-info mb-3">
          <i class="bi bi-info-circle-fill me-2"></i>
          Your student login uses your 10-digit mobile number and a 6-digit numeric password.
        </div>

        <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
          <span class="small">Login Mobile</span>
          <span class="small fw-semibold">{{ $student->student_phone }}</span>
        </div>

        <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
          <span class="small">Password</span>
          <span class="badge bg-success-subtle text-success">Protected</span>
        </div>

        <div class="d-flex justify-content-between align-items-center py-3">
          <span class="small">Account Status</span>
          <span class="badge bg-success-subtle text-success">Active</span>
        </div>
      </div>
    </div>

    <!-- CHANGE PASSWORD -->
    <div class="col-lg-8">
      <div class="settings-card">
        <div class="settings-heading">
          <div class="settings-icon">
            <i class="bi bi-key"></i>
          </div>
          <div>
            <h5>Change Password</h5>
            <p>Update your 6-digit student login password securely.</p>
          </div>
        </div>

        <form method="POST" action="{{ route('student.settings.password') }}" id="changePasswordForm">
          @csrf

          <!-- CURRENT PASSWORD -->
          <div class="mb-3">
            <label class="form-label" for="currentPassword">Current Password</label>

            <div class="password-wrap">
              <input
                type="password"
                class="form-control"
                id="currentPassword"
                name="current_password"
                placeholder="Enter current 6-digit password"
                inputmode="numeric"
                pattern="[0-9]{6}"
                maxlength="6"
                required
              />

              <button
                type="button"
                class="password-toggle"
                onclick="togglePassword('currentPassword', this)"
              >
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>

          <!-- NEW PASSWORD -->
          <div class="mb-3">
            <label class="form-label" for="newPassword">New Password</label>

            <div class="password-wrap">
              <input
                type="password"
                class="form-control"
                id="newPassword"
                name="password"
                placeholder="Enter new 6-digit password"
                inputmode="numeric"
                pattern="[0-9]{6}"
                maxlength="6"
                required
              />

              <button
                type="button"
                class="password-toggle"
                onclick="togglePassword('newPassword', this)"
              >
                <i class="bi bi-eye"></i>
              </button>
            </div>

            <div class="password-strength">
              <div class="strength-bar" id="strengthBar"></div>
            </div>

            <small id="strengthText" class="text-muted">
              Enter a 6-digit numeric password
            </small>

            <ul class="password-rules">
              <li id="ruleLength">
                <i class="bi bi-circle"></i> Exactly 6 characters
              </li>
              <li id="ruleDigits">
                <i class="bi bi-circle"></i> Numbers only (0–9)
              </li>
            </ul>
          </div>

          <!-- CONFIRM PASSWORD -->
          <div class="mb-4">
            <label class="form-label" for="confirmPassword">Confirm New Password</label>

            <div class="password-wrap">
              <input
                type="password"
                class="form-control"
                id="confirmPassword"
                name="password_confirmation"
                placeholder="Confirm new 6-digit password"
                inputmode="numeric"
                pattern="[0-9]{6}"
                maxlength="6"
                required
              />

              <button
                type="button"
                class="password-toggle"
                onclick="togglePassword('confirmPassword', this)"
              >
                <i class="bi bi-eye"></i>
              </button>
            </div>

            <small id="matchMessage" class="mt-2 d-block"></small>
          </div>

          <div class="d-flex justify-content-end gap-2">
            <button type="reset" class="btn btn-light px-4">
              Reset
            </button>

            <button type="submit" class="save-btn">
              <i class="bi bi-shield-check me-1"></i>
              Update Password
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
