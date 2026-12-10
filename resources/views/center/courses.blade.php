@extends('layouts.center')

@section('title', 'Course List | Medivance Center Panel')
@section('breadcrumb', 'COURSE LIST')
@section('page_title', 'Course List & Fee Structure')

@section('content')
  <div class="center-card mb-6 p-5">
    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
      <div class="flex flex-wrap items-center gap-2">
        <button type="button" onclick="filterCourses('all', this)"
          class="course-tab rounded-xl bg-navy px-4 py-2 text-xs font-bold text-white transition">
          All Courses ({{ $courses->count() }})
        </button>
        @foreach ($courses->pluck('category')->unique()->sort() as $category)
          <button type="button" onclick="filterCourses(@js($category), this)"
            class="course-tab rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
            {{ $category }}
          </button>
        @endforeach
      </div>

      <div class="flex items-center gap-2.5">
        <div class="relative flex-1 sm:w-60">
          <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
          <input id="courseSearch" type="search" placeholder="Search course..." oninput="applyCourseFilters()"
            class="center-input py-2 pl-9 text-xs">
        </div>
        <a href="{{ route('center.register') }}"
          class="inline-flex shrink-0 items-center gap-1.5 rounded-xl bg-gold px-4 py-2 text-xs font-bold text-navy shadow-sm hover:bg-yellow-400">
          <i class="bi bi-person-plus-fill"></i> Enroll
        </a>
      </div>
    </div>
  </div>

  @if ($courses->isEmpty())
    <div class="center-card p-10 text-center text-sm text-slate-500">
      No published courses are available right now.
    </div>
  @else
    <section id="courseGrid" class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
      @foreach ($courses as $course)
        @php
          $fillPct = $course->total_seats
            ? min(100, (int) round($course->enrolled_seats / $course->total_seats * 100))
            : null;
        @endphp
        <article class="course-card center-card flex flex-col justify-between p-5 transition hover:-translate-y-0.5 hover:shadow-elevated"
          data-category="{{ $course->category }}"
          data-name="{{ strtolower($course->name . ' ' . $course->target_class . ' ' . $course->category) }}">
          <div>
            <div class="flex items-start justify-between gap-3">
              <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-navy text-gold">
                  <i class="bi {{ $course->icon }} text-lg"></i>
                </span>
                <div>
                  <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-600">
                    {{ $course->target_class }}
                  </span>
                  <h3 class="mt-1 text-base font-extrabold text-navy">{{ $course->name }}</h3>
                </div>
              </div>
              <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $course->status === 'Active' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                {{ $course->status }}
              </span>
            </div>

            <p class="mt-3 text-xs leading-relaxed text-slate-500">{{ $course->description }}</p>

            <div class="mt-4 grid grid-cols-2 gap-2.5 rounded-xl bg-slate-50 p-3 text-xs">
              <div>
                <p class="text-[10px] font-semibold uppercase text-slate-400">Offline Fee</p>
                <p class="mt-0.5 text-sm font-extrabold text-navy">
                  {{ $course->offline_fee !== null ? '₹' . number_format($course->offline_fee) : '—' }}
                  @if ($course->offline_fee !== null)<span class="text-[10px] font-normal text-slate-400">/yr</span>@endif
                </p>
              </div>
              <div>
                <p class="text-[10px] font-semibold uppercase text-slate-400">Online Fee</p>
                <p class="mt-0.5 text-sm font-extrabold text-blue-700">
                  {{ $course->online_fee !== null ? '₹' . number_format($course->online_fee) : '—' }}
                  @if ($course->online_fee !== null)<span class="text-[10px] font-normal text-slate-400">/yr</span>@endif
                </p>
              </div>
            </div>

            <div class="mt-4 space-y-2 text-xs text-slate-600">
              <div class="flex items-center justify-between">
                <span><i class="bi bi-clock mr-1.5 text-slate-400"></i>Duration</span>
                <strong class="text-navy">{{ $course->duration }}</strong>
              </div>
              @if ($course->batch_slot)
                <div class="flex items-center justify-between gap-3">
                  <span><i class="bi bi-calendar2-week mr-1.5 text-slate-400"></i>Batch Slot</span>
                  <strong class="text-right text-slate-700">{{ $course->batch_slot }}</strong>
                </div>
              @endif
              <div class="flex items-center justify-between">
                <span><i class="bi bi-ticket-perforated mr-1.5 text-slate-400"></i>Admission Fee</span>
                <strong class="text-slate-700">₹{{ number_format($course->admission_fee) }}</strong>
              </div>
            </div>

            @if ($fillPct !== null)
              <div class="mt-4">
                <div class="mb-1 flex justify-between text-[11px]">
                  <span class="text-slate-500">Seats Enrolled</span>
                  <strong class="text-navy">{{ $course->enrolled_seats }} / {{ $course->total_seats }}</strong>
                </div>
                <div class="h-1.5 overflow-hidden rounded-full bg-slate-100">
                  <div style="width: {{ $fillPct }}%" class="h-full rounded-full bg-gold"></div>
                </div>
              </div>
            @endif
          </div>

          <div class="mt-5 flex items-center gap-2 border-t border-slate-100 pt-4">
            <a href="{{ route('center.register', ['course' => $course->name]) }}"
              class="flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-navy px-3 py-2.5 text-xs font-bold text-white transition hover:bg-blue-950">
              <i class="bi bi-person-plus"></i> Enroll Student
            </a>
            <a href="{{ route('center.payments') }}"
              class="rounded-xl border border-slate-200 px-3 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
              Fee Info
            </a>
          </div>
        </article>
      @endforeach
    </section>
  @endif
@endsection

@push('scripts')
<script>
  let activeCategory = 'all';

  function filterCourses(category, button) {
    activeCategory = category;
    document.querySelectorAll('.course-tab').forEach(tab => {
      tab.className = 'course-tab rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50';
    });
    button.className = 'course-tab rounded-xl bg-navy px-4 py-2 text-xs font-bold text-white transition';
    applyCourseFilters();
  }

  function applyCourseFilters() {
    const search = document.getElementById('courseSearch').value.trim().toLowerCase();
    document.querySelectorAll('.course-card').forEach(card => {
      const matchesCategory = activeCategory === 'all' || card.dataset.category === activeCategory;
      const matchesSearch = !search || card.dataset.name.includes(search);
      card.style.display = matchesCategory && matchesSearch ? '' : 'none';
    });
  }
</script>
@endpush
