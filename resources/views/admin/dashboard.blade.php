@extends('layouts.admin')

@section('title', 'Medivance | Admin Panel')
@section('breadcrumb', 'DASHBOARD')
@section('page_title', 'Dashboard Overview')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
      <div>
        <p class="text-xs text-slate-400">{{ now()->format('l, j F Y') }}</p>
        <h2 class="mt-2 text-2xl font-bold tracking-tight text-navy">
          Dashboard Overview
        </h2>
        <p class="mt-1 text-sm text-slate-500">Here's what's happening at Medivance today.</p>
      </div>

      <a href="{{ route('admin.students.index') }}"
        class="rounded-lg bg-gold px-4 py-2.5 text-xs font-bold text-navy hover:bg-yellow-400">
        View Students
      </a>
    </div>

    <!-- STATISTICS -->
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">

      <div class="metric">
        <div class="flex items-center justify-between">
          <p class="text-xs font-medium text-slate-500">Total Students</p>
          <span class="rounded-lg bg-blue-50 p-2 text-blue-700"><i class="bi bi-people-fill"></i></span>
        </div>
        <h3 class="mt-4 text-3xl font-bold text-navy">{{ number_format($totalStudentCount) }}</h3>
        <p class="mt-2 text-[11px] text-slate-400">Registered student records</p>
      </div>

      <div class="metric">
        <div class="flex items-center justify-between">
          <p class="text-xs font-medium text-slate-500">Total Centers</p>
          <span class="rounded-lg bg-amber-50 p-2 text-amber-700"><i class="bi bi-building"></i></span>
        </div>
        <h3 class="mt-4 text-3xl font-bold text-navy">{{ number_format($totalCenterCount) }}</h3>
        <p class="mt-2 text-[11px] text-slate-400">{{ number_format($activeCenterCount) }} active</p>
      </div>

      <div class="metric">
        <div class="flex items-center justify-between">
          <p class="text-xs font-medium text-slate-500">Total Courses</p>
          <span class="rounded-lg bg-violet-50 p-2 text-violet-700"><i class="bi bi-journal-bookmark-fill"></i></span>
        </div>
        <h3 class="mt-4 text-3xl font-bold text-navy">{{ number_format($totalCourseCount) }}</h3>
        <p class="mt-2 text-[11px] text-slate-400">{{ number_format($activeCourseCount) }} active</p>
      </div>

      <div class="metric">
        <div class="flex items-center justify-between">
          <p class="text-xs font-medium text-slate-500">Total Enquiries</p>
          <span class="rounded-lg bg-emerald-50 p-2 text-emerald-700"><i class="bi bi-chat-dots-fill"></i></span>
        </div>
        <h3 class="mt-4 text-3xl font-bold text-navy">{{ number_format($totalEnquiryCount) }}</h3>
        <p class="mt-2 text-[11px] text-slate-400">All submitted enquiries</p>
      </div>

      <div class="metric" aria-label="Website visitor meter">
        <div class="flex items-center justify-between">
          <p class="text-xs font-medium text-slate-500">Website Visitors</p>
          <span class="rounded-lg bg-cyan-50 p-2 text-cyan-700"><i class="bi bi-eye-fill"></i></span>
        </div>
        <h3 class="mt-4 text-3xl font-bold text-navy">{{ number_format($visitorCount) }}</h3>
        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-100" aria-hidden="true">
          <div class="h-full rounded-full bg-cyan-500" style="width: 100%"></div>
        </div>
      </div>
    </section>

    <!-- CHARTS -->
    <section class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">

      <div class="panel p-5 xl:col-span-2">
        <div class="flex flex-wrap items-center justify-between gap-3">
          <div>
            <h3 class="text-sm font-bold text-navy">Admissions Overview</h3>
            <p class="mt-1 text-xs text-slate-400">Student registrations and enquiries · last 12 months</p>
          </div>
        </div>

        <div class="mt-5 flex gap-5 text-[11px] text-slate-500">
          <span><i class="mr-2 inline-block h-2 w-2 rounded-sm bg-navy"></i>Enrolled Students</span>
          <span><i class="mr-2 inline-block h-2 w-2 rounded-sm bg-gold"></i>Enquiries</span>
        </div>

        <div class="mt-6 overflow-hidden">
          <div class="flex h-[215px]">
            <div class="flex flex-col justify-between pb-1 pr-3 text-[10px] text-slate-400">
              <span>{{ number_format($monthlyMaximum) }}</span>
              <span>{{ number_format((int) round($monthlyMaximum * .75)) }}</span>
              <span>{{ number_format((int) round($monthlyMaximum * .5)) }}</span>
              <span>{{ number_format((int) round($monthlyMaximum * .25)) }}</span>
              <span>0</span>
            </div>

            <div class="relative flex flex-1 items-end justify-around border-b border-l border-slate-200 px-1">
              <div class="absolute inset-0 flex flex-col justify-between">
                <div class="border-t border-dashed border-slate-100"></div>
                <div class="border-t border-dashed border-slate-100"></div>
                <div class="border-t border-dashed border-slate-100"></div>
                <div class="border-t border-dashed border-slate-100"></div>
                <div class="border-t border-slate-200"></div>
              </div>

              @foreach ($monthlyAdmissions as $month)
                <div class="relative flex h-full flex-1 items-end justify-center gap-1" title="{{ $month['label'] }}: {{ $month['students'] }} students, {{ $month['enquiries'] }} enquiries">
                  <div class="w-2 rounded-t bg-navy sm:w-4" style="height: {{ $month['studentHeight'] }}%"></div>
                  <div class="w-2 rounded-t bg-gold sm:w-4" style="height: {{ $month['enquiryHeight'] }}%"></div>
                </div>
              @endforeach
            </div>
          </div>
          <div class="ml-9 mt-2 flex justify-around text-[9px] text-slate-400">
            @foreach ($monthlyAdmissions as $month)
              <span>{{ $month['label'] }}</span>
            @endforeach
          </div>
        </div>
      </div>

      <div class="panel p-5">
        <h3 class="text-sm font-bold text-navy">Course Enrolment</h3>
        <p class="mt-1 text-xs text-slate-400">Student distribution</p>

        <div class="mt-6 flex justify-center">
          <div class="relative flex h-40 w-40 items-center justify-center rounded-full"
          style="background: {{ $courseEnrollmentGradient }}">
            <div class="flex h-28 w-28 flex-col items-center justify-center rounded-full bg-white">
              <strong class="text-2xl text-navy">{{ number_format($courseEnrollmentTotal) }}</strong>
              <span class="text-[10px] text-slate-400">Students</span>
            </div>
          </div>
        </div>

        <div class="mt-6 max-h-36 space-y-3 overflow-y-auto text-xs">
          @forelse ($courseEnrollment as $category)
            <div class="flex justify-between gap-3">
              <span class="flex min-w-0 items-center gap-2">
                <i class="h-2 w-2 shrink-0 rounded-sm" style="background-color: {{ $category['color'] }}"></i>
                <span class="truncate">{{ $category['category'] }}</span>
              </span>
              <b class="shrink-0">{{ number_format($category['count']) }} · {{ $category['percentage'] }}%</b>
            </div>
          @empty
            <p class="text-center text-slate-400">No student enrolments yet.</p>
          @endforelse
        </div>
      </div>
    </section>

    <!-- ENQUIRIES AND FOLLOWUPS -->
    <section class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">

      <div class="panel overflow-hidden xl:col-span-2">
        <div class="flex items-center justify-between border-b border-slate-100 p-5">
          <div>
            <h3 class="text-sm font-bold text-navy">Recent Admission Enquiries</h3>
            <p class="mt-1 text-xs text-slate-400">Latest website enquiries</p>
          </div>
          <a href="{{ route('admin.enquiries.index') }}" class="text-xs font-semibold text-navy hover:underline">View All →</a>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full min-w-[600px] text-left">
            <thead class="bg-slate-50 text-[10px] uppercase text-slate-400">
              <tr>
                <th class="px-5 py-3">Student</th>
                <th class="px-4 py-3">Course</th>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">Form</th>
                <th class="px-5 py-3 text-right">Action</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
              @forelse ($enquiries as $enquiry)
                <tr class="hover:bg-slate-50">
                  <td class="px-5 py-4">
                    <b>{{ $enquiry->name }}</b>
                    <p class="mt-1 text-[10px] text-slate-400">{{ $enquiry->email ?: $enquiry->phone }}</p>
                  </td>
                  <td class="px-4 py-4">{{ $enquiry->course ?: '—' }}</td>
                  <td class="px-4 py-4 text-slate-500">{{ $enquiry->created_at->format('d M Y') }}</td>
                  <td class="px-4 py-4">
                    {{ $enquiry->source_form }}
                  </td>
                  <td class="px-5 py-4 text-right">
                    <a href="{{ route('admin.enquiries.index') }}" class="font-semibold text-navy">View</a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="px-5 py-8 text-center text-slate-500">No enquiries submitted yet.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="panel p-5">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-sm font-bold text-navy">Recent Students</h3>
            <p class="mt-1 text-xs text-slate-400">Latest registrations</p>
          </div>
        </div>

        <div class="mt-5 space-y-4">
          @forelse ($recentStudents as $student)
            <div class="flex gap-3">
              <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                <i class="bi bi-person"></i>
              </div>
              <div class="min-w-0 flex-1">
                <p class="truncate text-xs font-semibold">{{ $student->student_name }}</p>
                <p class="mt-1 truncate text-[10px] text-slate-400">{{ $student->course_name }} · {{ $student->studyCenter->name }}</p>
                <p class="mt-1 text-[10px] text-slate-400">{{ $student->created_at->format('d M Y') }}</p>
              </div>
            </div>
          @empty
            <p class="py-6 text-center text-xs text-slate-400">No students registered yet.</p>
          @endforelse
        </div>

        <a href="{{ route('admin.students.index') }}" class="mt-6 block w-full rounded-lg border border-slate-200 py-2.5 text-center text-xs font-semibold hover:bg-slate-50">
          View All Students
        </a>
      </div>
    </section>

    <section class="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-2">

      <div class="panel p-5">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-sm font-bold text-navy">Recent Centers</h3>
            <p class="mt-1 text-xs text-slate-400">Latest center records</p>
          </div>
          <a href="{{ route('admin.centers.index') }}" class="text-xs font-semibold text-navy hover:underline">View All →</a>
        </div>

        <div class="mt-5 divide-y divide-slate-100">
          @forelse ($recentCenters as $center)
            <div class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
              <div class="min-w-0">
                <p class="truncate text-xs font-semibold">{{ $center->name }}</p>
                <p class="mt-1 truncate text-[10px] text-slate-400">{{ $center->city }} · Added {{ $center->created_at->format('d M Y') }}</p>
              </div>
              <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-semibold text-slate-600">{{ $center->status }}</span>
            </div>
          @empty
            <p class="py-6 text-center text-xs text-slate-400">No centers registered yet.</p>
          @endforelse
        </div>
      </div>

      <div class="panel p-5">
        <h3 class="text-sm font-bold text-navy">Quick Actions</h3>
        <p class="mt-1 text-xs text-slate-400">Frequently used shortcuts</p>

        <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
          <a href="{{ route('admin.students.index') }}" class="rounded-lg border border-slate-200 p-3 text-left hover:bg-slate-50">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-700">＋</span>
            <span class="mt-3 block text-[11px] font-semibold">View Students</span>
          </a>
          <a href="{{ route('admin.centers.create') }}" class="rounded-lg border border-slate-200 p-3 text-left hover:bg-slate-50">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-700">＋</span>
            <span class="mt-3 block text-[11px] font-semibold">Add Center</span>
          </a>
          <a href="{{ route('admin.courses.create') }}" class="rounded-lg border border-slate-200 p-3 text-left hover:bg-slate-50">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">＋</span>
            <span class="mt-3 block text-[11px] font-semibold">Add Course</span>
          </a>
          <a href="{{ route('admin.slides.index') }}" class="rounded-lg border border-slate-200 p-3 text-left hover:bg-slate-50">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-violet-50 text-violet-700">✎</span>
            <span class="mt-3 block text-[11px] font-semibold">Manage Slides</span>
          </a>
        </div>
      </div>
    </section>
@endsection
