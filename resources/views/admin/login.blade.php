<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | Medivance Education</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script>
tailwind.config = {
 theme: {
  extend: {
   fontFamily: { sans: ['Inter', 'sans-serif'] },
   colors: {
    navy: '#0b2347',
    gold: '#f8c832',
    canvas: '#f5f7fa'
   }
  }
 }
}
</script>
<style>
body { font-family: Inter, sans-serif; }
</style>
</head>

<body class="min-h-screen bg-[#091e3d] text-slate-800 antialiased">

  <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-10">
    <!-- Subtle background accents -->
    <div class="pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full bg-gold/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-blue-500/10 blur-3xl"></div>

    <div class="relative w-full max-w-[430px]">

      <!-- Brand Header -->
      <div class="mb-7 flex flex-col items-center text-center">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white shadow-lg">
            <svg viewBox="0 0 48 48" class="h-9 w-9">
              <path d="M4 18L24 8L44 18V38L24 28L4 38Z" fill="#0b3970"/>
              <path d="M8 20L24 12L40 20L24 28Z" fill="#f8c832"/>
              <path d="M24 28V42M4 18V38M44 18V38" stroke="#0b3970" stroke-width="2"/>
              <path d="M17 8L24 4L31 8L24 12Z" fill="#0b3970"/>
            </svg>
          </div>
          <div class="text-left leading-tight">
            <h1 class="text-xl font-extrabold tracking-tight text-white">MEDIVANCE</h1>
            <p class="text-[10px] font-semibold tracking-[3.5px] text-gold">ADMIN PORTAL</p>
          </div>
        </a>
      </div>

      <!-- Login Card -->
      <div class="rounded-2xl border border-white/10 bg-white p-7 shadow-2xl sm:p-8">
        <div class="mb-6">
          <span class="inline-flex items-center gap-1.5 rounded-full bg-navy/5 px-3 py-1 text-[11px] font-semibold text-navy">
            <span class="h-1.5 w-1.5 rounded-full bg-gold"></span>
            Administrator Access
          </span>
          <h2 class="mt-3 text-2xl font-bold tracking-tight text-navy">Sign in to Dashboard</h2>
          <p class="mt-1 text-xs text-slate-500">
            Enter your admin credentials to manage admissions, courses, and enquiries.
          </p>
        </div>

        @if (session('status'))
          <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs font-medium text-emerald-700">
            {{ session('status') }}
          </div>
        @endif

        @if ($errors->any())
          <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-700">
            {{ $errors->first() }}
          </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" id="adminLoginForm" class="space-y-4">
          @csrf

          <div>
            <label for="email" class="mb-1.5 block text-xs font-semibold text-slate-700">
              Admin Email / Username
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8">
                  <rect x="3" y="5" width="18" height="14" rx="2"/>
                  <path d="m3 7 9 6 9-6"/>
                </svg>
              </span>
              <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                placeholder="admin@medivanceedu.in"
                required
                autofocus
                class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-3 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white focus:ring-2 focus:ring-navy/10"
              >
            </div>
          </div>

          <div>
            <div class="mb-1.5 flex items-center justify-between">
              <label for="adminPassword" class="block text-xs font-semibold text-slate-700">
                Password
              </label>
              <a href="#forgot-password" class="text-[11px] font-semibold text-navy hover:underline">
                Forgot password?
              </a>
            </div>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8">
                  <rect x="4" y="11" width="16" height="9" rx="2"/>
                  <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                </svg>
              </span>
              <input
                id="adminPassword"
                name="password"
                type="password"
                placeholder="Enter your password"
                required
                class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-10 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white focus:ring-2 focus:ring-navy/10"
              >
              <button
                type="button"
                onclick="toggleAdminPassword()"
                aria-label="Toggle password visibility"
                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-navy"
              >
                <svg id="eyeOpen" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8">
                  <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                  <circle cx="12" cy="12" r="3"/>
                </svg>
                <svg id="eyeClosed" viewBox="0 0 24 24" class="hidden h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8">
                  <path d="M3 3l18 18"/>
                  <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                  <path d="M9.9 5.1A10.4 10.4 0 0 1 12 5c6.5 0 10 7 10 7a16.7 16.7 0 0 1-3.2 4.3"/>
                  <path d="M6.6 6.6A16.5 16.5 0 0 0 2 12s3.5 7 10 7a10.4 10.4 0 0 0 4.8-1.2"/>
                </svg>
              </button>
            </div>
          </div>

          <div class="flex items-center justify-between pt-1">
            <label class="inline-flex cursor-pointer items-center gap-2 text-xs text-slate-600">
              <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-navy focus:ring-navy">
              Remember this device
            </label>
          </div>

          <button
            type="submit"
            class="mt-2 flex w-full items-center justify-center gap-2 rounded-lg bg-gold px-4 py-3 text-xs font-bold uppercase tracking-wide text-navy shadow-sm transition hover:bg-yellow-400"
          >
            Sign In to Admin Portal
            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2">
              <path d="M5 12h14m-6-6 6 6-6 6"/>
            </svg>
          </button>
        </form>

        <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-5 text-xs text-slate-500">
          <a href="{{ route('home') }}" class="inline-flex items-center gap-1 font-semibold text-navy hover:underline">
            ← Back to Website
          </a>
          <a href="{{ route('login') }}" class="font-medium text-slate-500 hover:text-navy">
            Student Login
          </a>
        </div>
      </div>

      <p class="mt-6 text-center text-[11px] text-slate-400">
        © {{ date('Y') }} Medivance Education · Admin Portal
      </p>
    </div>
  </div>

<script>
function toggleAdminPassword() {
  const input = document.getElementById('adminPassword');
  const open = document.getElementById('eyeOpen');
  const closed = document.getElementById('eyeClosed');

  if (input.type === 'password') {
    input.type = 'text';
    open.classList.add('hidden');
    closed.classList.remove('hidden');
  } else {
    input.type = 'password';
    open.classList.remove('hidden');
    closed.classList.add('hidden');
  }
}
</script>

</body>
</html>
