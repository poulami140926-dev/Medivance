<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login | Medivance Education</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden !important;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        .login-page {
            width: 100%;
            height: 100vh;
            height: 100dvh;
            min-height: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            position: relative;
            overflow: hidden;

            background:
                linear-gradient(120deg, rgba(5, 22, 45, .78), rgba(8, 54, 78, .55)),
                url('https://images.pexels.com/photos/5407246/pexels-photo-5407246.jpeg') center/cover no-repeat;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            padding: 35px 38px;
            background: rgba(255, 255, 255, .96);
            border-radius: 22px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, .25);
            position: relative;
            animation: appear .7s ease;
        }

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-logo {
            width: 155px;
            height: auto;
            object-fit: contain;
            margin-bottom: 18px;
        }

        .login-title {
            font-size: 27px;
            font-weight: 800;
            color: #123b58;
            margin-bottom: 8px;
        }

        .login-subtitle {
            color: #7a8792;
            font-size: 13px;
            margin-bottom: 23px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: #34495e;
            margin-bottom: 9px;
        }

        .input-group {
            border: 1px solid #e1e7ec;
            border-radius: 10px;
            overflow: hidden;
            background: #f8fafc;
        }

        .input-group-text {
            background: transparent;
            border: none;
            color: #168b91;
            padding-left: 15px;
        }

        .form-control {
            background: transparent;
            border: none;
            padding: 12px;
            font-size: 13px;
            box-shadow: none !important;
        }

        .input-group:focus-within {
            border-color: #168b91;
            box-shadow: 0 0 0 3px rgba(22, 139, 145, .10);
        }

        .password-toggle {
            cursor: pointer;
            border: none;
            background: transparent;
            color: #718096;
            padding: 0 15px;
        }

        .forgot-link {
            color: #168b91;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
        }

        .login-btn {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(120deg, #087e91, #16a6a0);
            color: white;
            font-weight: 700;
            font-size: 14px;
            margin-top: 20px;
            transition: .3s;
        }

        .login-btn:hover {
            background: linear-gradient(120deg, #075b75, #087e91);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(8, 126, 145, .25);
        }

        .login-bottom {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #89939c;
        }

        .login-bottom a {
            color: #087e91;
            text-decoration: none;
            font-weight: 700;
        }

        /* Mobile */
        @media(max-width: 480px) {
            .login-page {
                padding: 15px;
            }

            .login-card {
                padding: 28px 22px;
                border-radius: 18px;
            }

            .login-logo {
                width: 135px;
                margin-bottom: 15px;
            }

            .login-title {
                font-size: 24px;
            }

            .login-subtitle {
                margin-bottom: 20px;
            }
        }

        /* Short screen */
        @media(max-height: 650px) {
            .login-card {
                padding: 18px 28px;
            }

            .login-logo {
                width: 110px;
                margin-bottom: 8px;
            }

            .login-title {
                font-size: 23px;
                margin-bottom: 5px;
            }

            .login-subtitle {
                margin-bottom: 13px;
            }

            .form-label {
                margin-bottom: 5px;
            }

            .form-control {
                padding: 9px 12px;
            }

            .login-btn {
                margin-top: 13px;
                padding: 11px;
            }

            .login-bottom {
                margin-top: 12px;
            }
        }

        @media(max-width: 480px) and (max-height: 650px) {
            .login-card {
                padding: 15px 20px;
            }
        }
    </style>
</head>

<body>

    <section class="login-page">

        <div class="login-card text-center">

            <img src="{{ asset('img/medivance.webp') }}" class="login-logo" alt="Medivance Education" width="520" height="174" decoding="async">

            <h2 class="login-title">Welcome Back!</h2>

            <p class="login-subtitle">
                Sign in with the phone number and temporary password provided by your study center.
            </p>

            <form action="{{ route('student.login.submit') }}" method="post">
                @csrf

                @if ($errors->any())
                    <div class="alert alert-danger py-2 text-start small" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="text-start mb-3">
                    <label class="form-label" for="student_phone">Student mobile number</label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-telephone"></i>
                        </span>

                        <input type="tel" id="student_phone" name="student_phone" class="form-control"
                            value="{{ old('student_phone') }}" placeholder="10-digit mobile number"
                            inputmode="numeric" pattern="[0-9]{10}" maxlength="10" autocomplete="tel" required>
                    </div>
                </div>

                <div class="text-start mb-3">
                    <label class="form-label">Password</label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                        <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password"
                            inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="current-password" required>

                        <button type="button" class="password-toggle" onclick="togglePassword('password','eyeIcon')">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="login-btn">
                    LOGIN NOW
                    <i class="bi bi-arrow-right ms-2"></i>
                </button>

            </form>

            <div class="login-bottom">
                Need help signing in? Contact your study center.

                <div class="mt-3">
                    <a href="{{ route('home') }}">
                        <i class="bi bi-arrow-left"></i> Back to Home
                    </a>
                </div>
            </div>

        </div>

    </section>

    <script defer src="{{ asset('js/script.min.js') }}?v={{ filemtime(public_path('js/script.min.js')) }}"></script>

</body>

</html>
