@extends('layouts.admin')

@section('title', 'Course List | Medivance Admin')
@section('breadcrumb', 'COURSE LIST')
@section('page_title', 'Courses & Fee Structure')

@section('content')
  <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
      <span class="inline-flex items-center gap-1.5 rounded-full bg-navy/5 px-3 py-1 text-[11px] font-bold text-navy">
        <span class="h-1.5 w-1.5 rounded-full bg-gold"></span>
        Academic Programmes
      </span>
      <h2 class="mt-2 text-2xl font-bold tracking-tight text-navy">Course List &amp; Fee Catalog</h2>
      <p class="mt-1 text-xs text-slate-500">Manage course details, fees, availability and visibility.</p>
    </div>
    <a href="{{ route('admin.courses.create') }}"
      class="inline-flex items-center gap-1.5 rounded-lg bg-gold px-4 py-2.5 text-xs font-bold text-navy shadow-sm hover:bg-yellow-400">
      <i class="bi bi-plus-lg"></i> Add New Course
    </a>
  </div>

  @if (session('status'))
    <div role="status" class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">
      {{ session('status') }}
    </div>
  @endif

  <section class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
    <div class="metric">
      <p class="text-xs font-medium text-slate-500">Total Courses</p>
      <h3 class="mt-3 text-3xl font-bold text-navy">{{ $courses->count() }}</h3>
    </div>
    <div class="metric">
      <p class="text-xs font-medium text-slate-500">Active Courses</p>
      <h3 class="mt-3 text-3xl font-bold text-navy">{{ $courses->where('status', 'Active')->count() }}</h3>
    </div>
    <div class="metric">
      <p class="text-xs font-medium text-slate-500">Published Courses</p>
      <h3 class="mt-3 text-3xl font-bold text-navy">{{ $courses->where('is_published', true)->count() }}</h3>
    </div>
  </section>

  <section class="panel mb-5 p-4 sm:p-5">
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
      <div class="flex flex-1 flex-wrap items-center gap-3">
        <div class="relative min-w-[220px] flex-1 sm:max-w-xs">
          <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
          <input id="courseListSearch" type="search" placeholder="Search course name, code, class..."
            oninput="filterAdminCourses()"
            class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2 pl-9 pr-3 text-xs outline-none focus:border-navy focus:bg-white">
        </div>
        <select id="courseCatFilter" onchange="filterAdminCourses()"
          class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs outline-none focus:border-navy">
          <option value="all">All Categories</option>
          @foreach ($courses->pluck('category')->unique()->sort() as $category)
            <option value="{{ $category }}">{{ $category }}</option>
          @endforeach
        </select>
        <select id="courseStatusFilter" onchange="filterAdminCourses()"
          class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs outline-none focus:border-navy">
          <option value="all">All Statuses</option>
          @foreach (['Active', 'Upcoming', 'Inactive'] as $status)
            <option value="{{ $status }}">{{ $status }}</option>
          @endforeach
        </select>
      </div>
      <span id="coursesVisibleCount" class="text-xs font-semibold text-slate-400">
        Showing {{ $courses->count() }} courses
      </span>
    </div>
  </section>

  <section class="panel overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full min-w-[900px] text-left">
        <thead class="border-b border-slate-100 bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400">
          <tr>
            <th class="px-5 py-3.5">Course Name &amp; Code</th>
            <th class="px-4 py-3.5">Category &amp; Class</th>
            <th class="px-4 py-3.5">Duration</th>
            <th class="px-4 py-3.5">Offline Fee</th>
            <th class="px-4 py-3.5">Online Fee</th>
            <th class="px-4 py-3.5">Status</th>
            <th class="px-5 py-3.5 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-xs">
          @forelse ($courses as $course)
            <tr class="admin-course-row hover:bg-slate-50"
              data-category="{{ $course->category }}"
              data-status="{{ $course->status }}"
              data-search="{{ strtolower($course->name . ' ' . $course->code . ' ' . $course->category . ' ' . $course->target_class) }}">
              <td class="px-5 py-4">
                <p class="font-bold text-navy">{{ $course->name }}</p>
                <p class="mt-0.5 text-[10px] font-semibold text-slate-400">{{ $course->code }}</p>
              </td>
              <td class="px-4 py-4">
                <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-navy">{{ $course->category }}</span>
                <p class="mt-1 text-[11px] text-slate-500">{{ $course->target_class }}</p>
              </td>
              <td class="px-4 py-4 font-medium text-slate-700">{{ $course->duration }}</td>
              <td class="px-4 py-4 font-bold text-navy">
                {{ $course->offline_fee !== null ? '₹' . number_format($course->offline_fee) : '—' }}
              </td>
              <td class="px-4 py-4 font-bold text-blue-700">
                {{ $course->online_fee !== null ? '₹' . number_format($course->online_fee) : '—' }}
              </td>
              <td class="px-4 py-4">
                <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $course->status === 'Active' ? 'bg-emerald-50 text-emerald-700' : ($course->status === 'Upcoming' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600') }}">
                  {{ $course->status }}
                </span>
                <p class="mt-1 text-[10px] text-slate-400">{{ $course->is_published ? 'Published' : 'Hidden' }}</p>
              </td>
              <td class="px-5 py-4 text-right">
                <div class="inline-flex items-center gap-1.5">
                  <a href="{{ route('admin.courses.edit', $course) }}"
                    class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-[11px] font-semibold text-navy hover:bg-navy hover:text-white">
                    Edit
                  </a>
                  <form method="POST" action="{{ route('admin.courses.destroy', $course) }}"
                    onsubmit="return confirm('Delete this course?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                      class="rounded-lg bg-rose-50 px-2.5 py-1.5 text-[11px] font-semibold text-rose-700 hover:bg-rose-100">
                      Delete
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr class="course-empty-row">
              <td colspan="7" class="px-5 py-10 text-center text-slate-500">
                No courses have been added. <a href="{{ route('admin.courses.create') }}" class="font-semibold text-navy underline">Add the first course</a>.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  function filterAdminCourses() {
    const q = document.getElementById('courseListSearch').value.trim().toLowerCase();
    const category = document.getElementById('courseCatFilter').value;
    const status = document.getElementById('courseStatusFilter').value;
    let visible = 0;

    document.querySelectorAll('.admin-course-row').forEach(row => {
      const show = (!q || row.dataset.search.includes(q))
        && (category === 'all' || row.dataset.category === category)
        && (status === 'all' || row.dataset.status === status);
      row.style.display = show ? '' : 'none';
      if (show) visible++;
    });

    document.getElementById('coursesVisibleCount').textContent =
      `Showing ${visible} course${visible === 1 ? '' : 's'}`;
  }
</script>
@endpush
