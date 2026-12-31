<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Medivance | Admin Panel')</title>
<link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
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
* { scrollbar-width: thin; scrollbar-color: #d7dce5 transparent; }
body { font-family: Inter,sans-serif; }
.sidebar { transition: transform .25s ease; }
.nav-item {
 display:flex; align-items:center; gap:12px;
 padding:11px 13px; border-radius:7px;
 color:#c5d0df; font-size:13px; font-weight:500;
 transition:.15s;
}
.nav-item:hover { background:#18375e;color:white; }
.nav-item.active { background:#f8c832;color:#0b2347;font-weight:700; }
.nav-item svg { width:18px;height:18px; }
.panel { background:white;border:1px solid #e8edf3;border-radius:11px; }
.metric { background:white;border:1px solid #e8edf3;border-radius:11px;padding:19px; }
@media(max-width:767px) {
 .sidebar { transform:translateX(-100%); }
 .sidebar.open { transform:translateX(0); }
 .overlay.show { display:block; }
}
</style>
@stack('styles')
</head>

<body class="bg-canvas text-slate-800">

<div id="overlay" onclick="toggleSidebar()"
class="overlay hidden fixed inset-0 z-30 bg-black/40 md:hidden"></div>

@include('partials.admin.sidebar')

<!-- MAIN -->
<main class="min-h-screen md:ml-[255px]">

  @include('partials.admin.topbar')

  <!-- CONTENT -->
  <div class="mx-auto max-w-[1500px] p-4 sm:p-6 lg:p-8">
    @yield('content')
    @include('partials.admin.footer')
  </div>
</main>

@include('partials.admin.student-modal')

<!-- TOAST -->
<div id="toast" class="fixed bottom-5 right-5 z-[60] hidden rounded-lg bg-navy px-5 py-3 text-xs font-medium text-white shadow-lg"></div>

<script>
function toggleSidebar() {
 const sidebar = document.getElementById('sidebar');
 const overlay = document.getElementById('overlay');
 sidebar.classList.toggle('open');
 overlay.classList.toggle('show');
}

function navigate(page, element) {
 if (event) event.preventDefault();

 document.querySelectorAll('.nav-item').forEach(item => {
  item.classList.remove('active');
 });

 if (element) {
  element.classList.add('active');
 } else {
  const link = [...document.querySelectorAll('.nav-item')]
   .find(item => item.textContent.trim().startsWith(page));
  if (link) link.classList.add('active');
 }

 document.getElementById('pageTitle').textContent =
  page === 'Overview' ? 'Dashboard Overview' : page;

 document.getElementById('breadcrumb').textContent = page.toUpperCase();

 if (window.innerWidth < 768) {
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('overlay').classList.remove('show');
 }

 if (page !== 'Overview') {
  toast(page + ' module selected. Connect this menu to your application.');
 }
}

function openModal() {
 document.getElementById('studentModal').classList.remove('hidden');
 document.getElementById('studentModal').classList.add('flex');
}

function closeModal() {
 document.getElementById('studentModal').classList.add('hidden');
 document.getElementById('studentModal').classList.remove('flex');
}

function toast(message) {
 const box = document.getElementById('toast');
 box.textContent = message;
 box.classList.remove('hidden');

 clearTimeout(window.toastTimer);
 window.toastTimer = setTimeout(() => {
  box.classList.add('hidden');
 }, 2500);
}

function completeTask(button) {
 const task = button.closest('.flex.gap-3');
 task.style.opacity = '.45';
 task.querySelector('p').style.textDecoration = 'line-through';
 button.disabled = true;
 toast('Follow-up marked complete');
}

document.getElementById('studentForm').addEventListener('submit', function(e) {
 e.preventDefault();
 closeModal();
 this.reset();
 toast('Demo: Student details submitted');
});

document.getElementById('studentModal').addEventListener('click', function(e) {
 if (e.target === this) closeModal();
});

document.addEventListener('keydown', function(e) {
 if (e.key === 'Escape') {
  closeModal();
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('overlay').classList.remove('show');
 }
});

document.getElementById('searchInput').addEventListener('keydown', function(e) {
 if (e.key === 'Enter' && this.value.trim()) {
  toast('Searching: ' + this.value.trim());
 }
});
</script>
@stack('scripts')

</body>
</html>
