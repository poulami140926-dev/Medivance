@extends('layouts.app')

@section('title', 'Student Registration | Medivance Education')

@section('content')
    <section class="register-page">

        <div class="register-card text-center">

            <h2 class="register-title">Create Your Account</h2>

            <p class="register-subtitle">
                Register now and start your learning journey with us
            </p>

            <form action="#" method="post" id="registerForm">
                @csrf

                <div class="row g-3 text-start">

                    <!-- Student Name -->
                    <div class="col-md-6">
                        <label class="form-label">Student Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-person"></i>
                            </span>
                            <input type="text" name="studentName" class="form-control" placeholder="Enter full name"
                                required>
                        </div>
                    </div>

                    <!-- Mobile -->
                    <div class="col-md-6">
                        <label class="form-label">Mobile Number</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-telephone"></i>
                            </span>
                            <input type="tel" name="mobile" class="form-control" placeholder="Enter mobile number"
                                pattern="[6-9][0-9]{9}" maxlength="10" required>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" name="email" class="form-control" placeholder="Enter email address"
                                required>
                        </div>
                    </div>

                    <!-- Course -->
                    <div class="col-md-6">
                        <label class="form-label">Select Course</label>
                        <select name="course" class="form-select" required>
                            <option value="">Choose your course</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->name }}" @selected(old('course') === $course->name)>
                                    {{ $course->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Password -->
                    <div class="col-md-6">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" name="password" id="password" class="form-control"
                                placeholder="Create password" minlength="8" required>
                            <button type="button" class="password-toggle" onclick="togglePassword('password','eye1')">
                                <i class="bi bi-eye" id="eye1"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="col-md-6">
                        <label class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-shield-lock"></i>
                            </span>
                            <input type="password" name="confirmPassword" id="confirmPassword" class="form-control"
                                placeholder="Confirm password" minlength="8" required>
                            <button type="button" class="password-toggle"
                                onclick="togglePassword('confirmPassword','eye2')">
                                <i class="bi bi-eye" id="eye2"></i>
                            </button>
                        </div>
                    </div>

                </div>

                <div class="text-start mt-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="terms" required>

                        <label class="form-check-label" for="terms">
                            I agree to the
                            <a href="{{ route('terms') }}" target="_blank" rel="noopener noreferrer">Terms &amp; Conditions</a>
                        </label>
                    </div>
                </div>

                <button type="submit" class="register-btn">
                    CREATE ACCOUNT
                    <i class="bi bi-arrow-right ms-2"></i>
                </button>

            </form>

            <div class="register-bottom">
                Already have an account?
                <a href="{{ route('login') }}">Login Here</a>
            </div>

        </div>

    </section>
@endsection
