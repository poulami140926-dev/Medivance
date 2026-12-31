<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Center Login | Medivance Education</title>
  <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
<link rel="preconnect" href="https://cdn.tailwindcss.com" crossorigin>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Inter', 'sans-serif'] },
          colors: { navy: '#0b2347', gold: '#f8c832' }
        }
      }
    }
  </script>
  <style>body { font-family: Inter, sans-serif; }</style>
</head>
<body class="min-h-screen bg-[#091e3d] text-slate-800 antialiased">
  <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-10">
    <div class="pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full bg-gold/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-blue-500/10 blur-3xl"></div>

    <div class="relative w-full max-w-[430px]">
      <div class="mb-7 flex flex-col items-center text-center">
        <a href="{{ route('home') }}" class="flex flex-col items-center gap-2">
          <img src="{{ asset('img/medivance.webp') }}" class="w-[250px] rounded-xl bg-white p-2 shadow-lg" alt="Medivance Education" width="520" height="174" decoding="async">
          <span class="text-[10px] font-semibold tracking-[3.5px] text-gold">CENTER PORTAL</span>
        </a>
      </div>

      <section class="rounded-2xl border border-white/10 bg-white p-7 shadow-2xl sm:p-8">
        <div class="mb-6">
          <span class="inline-flex items-center gap-1.5 rounded-full bg-navy/5 px-3 py-1 text-[11px] font-semibold text-navy">
            <span class="h-1.5 w-1.5 rounded-full bg-gold"></span>
            Study Center Access
          </span>
          <h1 class="mt-3 text-2xl font-bold tracking-tight text-navy">Sign in to Center Portal</h1>
          <p class="mt-1 text-xs text-slate-500">Use the portal email and password provided by your administrator.</p>
        </div>

        @if (session('status'))
          <div role="status" class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs font-medium text-emerald-700">
            {{ session('status') }}
          </div>
        @endif

        @if ($errors->any())
          <div role="alert" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-700">
            {{ $errors->first() }}
          </div>
        @endif

        <form action="{{ route('center.login.submit') }}" method="POST" class="space-y-4">
          @csrf
          <div>
            <label for="email" class="mb-1.5 block text-xs font-semibold text-slate-700">Portal Login Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
              autocomplete="username" placeholder="center@medivanceedu.in"
              class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white focus:ring-2 focus:ring-navy/10">
          </div>

          <div>
            <label for="password" class="mb-1.5 block text-xs font-semibold text-slate-700">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
              placeholder="Enter your password"
              class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white focus:ring-2 focus:ring-navy/10">
          </div>

          <label class="inline-flex cursor-pointer items-center gap-2 text-xs text-slate-600">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-navy focus:ring-navy">
            Remember this device
          </label>

          <button type="submit"
            class="flex w-full items-center justify-center gap-2 rounded-lg bg-gold px-4 py-3 text-xs font-bold uppercase tracking-wide text-navy shadow-sm transition hover:bg-yellow-400">
            Sign In to Center Portal
          </button>
        </form>

        <div class="mt-6 border-t border-slate-100 pt-5 text-xs">
          <a href="{{ route('home') }}" class="font-semibold text-navy hover:underline">← Back to Website</a>
        </div>
      </section>

      <p class="mt-6 text-center text-[11px] text-slate-400">© {{ date('Y') }} Medivance Education · Center Portal</p>
    </div>
  </main>
</body>
</html>
