@extends('layouts.admin')

@section('title', 'Medivance | Admin Panel')
@section('breadcrumb', 'DASHBOARD')
@section('page_title', 'Dashboard Overview')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
      <div>
        <p class="text-xs text-slate-400">Tuesday, 2 December 2026</p>
        <h2 class="mt-2 text-2xl font-bold tracking-tight text-navy">
          Good afternoon, Admin 👋
        </h2>
        <p class="mt-1 text-sm text-slate-500">Here's what's happening at Medivance today.</p>
      </div>

      <div class="flex gap-2">
        <button onclick="toast('Report export is a demo action')"
        class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold hover:bg-slate-50">
          Export Report
        </button>
        <button onclick="openModal()"
        class="rounded-lg bg-gold px-4 py-2.5 text-xs font-bold text-navy hover:bg-yellow-400">
          + Add Student
        </button>
      </div>
    </div>

    <!-- STATISTICS -->
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

      <div class="metric">
        <div class="flex items-center justify-between">
          <p class="text-xs font-medium text-slate-500">Total Students</p>
          <span class="rounded-lg bg-blue-50 p-2 text-blue-700">♙</span>
        </div>
        <h3 class="mt-4 text-3xl font-bold text-navy">2,846</h3>
        <p class="mt-2 text-[11px] text-emerald-600">↑ 12.8% <span class="text-slate-400">vs last month</span></p>
      </div>

      <div class="metric">
        <div class="flex items-center justify-between">
          <p class="text-xs font-medium text-slate-500">Active Courses</p>
          <span class="rounded-lg bg-amber-50 p-2 text-amber-700">▤</span>
        </div>
        <h3 class="mt-4 text-3xl font-bold text-navy">24</h3>
        <p class="mt-2 text-[11px] text-slate-400">Across 4 categories</p>
      </div>

      <div class="metric">
        <div class="flex items-center justify-between">
          <p class="text-xs font-medium text-slate-500">New Enquiries</p>
          <span class="rounded-lg bg-violet-50 p-2 text-violet-700">☏</span>
        </div>
        <h3 class="mt-4 text-3xl font-bold text-navy">156</h3>
        <p class="mt-2 text-[11px] text-emerald-600">↑ 8.2% <span class="text-slate-400">this month</span></p>
      </div>

      <div class="metric">
        <div class="flex items-center justify-between">
          <p class="text-xs font-medium text-slate-500">Scholarship Applications</p>
          <span class="rounded-lg bg-emerald-50 p-2 text-emerald-700">★</span>
        </div>
        <h3 class="mt-4 text-3xl font-bold text-navy">392</h3>
        <p class="mt-2 text-[11px] text-emerald-600">↑ 18.4% <span class="text-slate-400">this month</span></p>
      </div>
    </section>

    <!-- CHARTS -->
    <section class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">

      <div class="panel p-5 xl:col-span-2">
        <div class="flex flex-wrap items-center justify-between gap-3">
          <div>
            <h3 class="text-sm font-bold text-navy">Admissions Overview</h3>
            <p class="mt-1 text-xs text-slate-400">Monthly admission activity</p>
          </div>
          <select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs outline-none">
            <option>Last 12 months</option>
            <option>Last 6 months</option>
            <option>This year</option>
          </select>
        </div>

        <div class="mt-5 flex gap-5 text-[11px] text-slate-500">
          <span><i class="mr-2 inline-block h-2 w-2 rounded-sm bg-navy"></i>Enrolled Students</span>
          <span><i class="mr-2 inline-block h-2 w-2 rounded-sm bg-gold"></i>Enquiries</span>
        </div>

        <div class="mt-6 overflow-hidden">
          <div class="flex h-[215px]">
            <div class="flex flex-col justify-between pb-1 pr-3 text-[10px] text-slate-400">
              <span>400</span><span>300</span><span>200</span><span>100</span><span>0</span>
            </div>

            <div class="relative flex flex-1 items-end justify-around border-b border-l border-slate-200 px-1">
              <div class="absolute inset-0 flex flex-col justify-between">
                <div class="border-t border-dashed border-slate-100"></div>
                <div class="border-t border-dashed border-slate-100"></div>
                <div class="border-t border-dashed border-slate-100"></div>
                <div class="border-t border-dashed border-slate-100"></div>
                <div class="border-t border-slate-200"></div>
              </div>

              @php
                $months = [
                  ['Jan', 43, 24], ['Feb', 52, 30], ['Mar', 47, 34], ['Apr', 66, 39],
                  ['May', 61, 43], ['Jun', 77, 50], ['Jul', 70, 47], ['Aug', 88, 58],
                  ['Sep', 80, 52], ['Oct', 95, 64], ['Nov', 90, 62], ['Dec', 98, 72],
                ];
              @endphp

              @foreach ($months as [$label, $enrolled, $enquiries])
                <div class="relative flex h-full flex-1 items-end justify-center gap-1" title="{{ $label }}">
                  <div class="h-[{{ $enrolled }}%] w-2 rounded-t bg-navy sm:w-4"></div>
                  <div class="h-[{{ $enquiries }}%] w-2 rounded-t bg-gold sm:w-4"></div>
                </div>
              @endforeach
            </div>
          </div>
          <div class="ml-9 mt-2 flex justify-around text-[9px] text-slate-400">
            @foreach ($months as [$label])
              <span>{{ $label }}</span>
            @endforeach
          </div>
        </div>
      </div>

      <div class="panel p-5">
        <h3 class="text-sm font-bold text-navy">Course Enrolment</h3>
        <p class="mt-1 text-xs text-slate-400">Student distribution</p>

        <div class="mt-6 flex justify-center">
          <div class="relative flex h-40 w-40 items-center justify-center rounded-full"
          style="background:conic-gradient(#0b2347 0 42%,#f8c832 42% 70%,#4d91bc 70% 88%,#e1e7ef 88% 100%)">
            <div class="flex h-28 w-28 flex-col items-center justify-center rounded-full bg-white">
              <strong class="text-2xl text-navy">2,846</strong>
              <span class="text-[10px] text-slate-400">Students</span>
            </div>
          </div>
        </div>

        <div class="mt-6 space-y-4 text-xs">
          <div class="flex justify-between"><span>■ NEET</span><b>42%</b></div>
          <div class="flex justify-between"><span class="text-amber-600">■ JEE</span><b>28%</b></div>
          <div class="flex justify-between"><span class="text-blue-500">■ CBSE</span><b>18%</b></div>
          <div class="flex justify-between"><span class="text-slate-300">■ Olympiad</span><b>12%</b></div>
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
          <button onclick="navigate('Enquiries')" class="text-xs font-semibold text-navy hover:underline">View All →</button>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full min-w-[600px] text-left">
            <thead class="bg-slate-50 text-[10px] uppercase text-slate-400">
              <tr>
                <th class="px-5 py-3">Student</th>
                <th class="px-4 py-3">Course</th>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-5 py-3 text-right">Action</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
              <tr class="hover:bg-slate-50">
                <td class="px-5 py-4">
                  <b>Aarav Sharma</b>
                  <p class="mt-1 text-[10px] text-slate-400">aarav@email.com</p>
                </td>
                <td class="px-4 py-4">NEET Preparation</td>
                <td class="px-4 py-4 text-slate-500">02 Dec 2026</td>
                <td class="px-4 py-4"><span class="rounded-full bg-amber-50 px-3 py-1 text-[10px] font-semibold text-amber-700">Pending</span></td>
                <td class="px-5 py-4 text-right"><button onclick="toast('Enquiry opened')" class="font-semibold text-navy">View</button></td>
              </tr>
              <tr class="hover:bg-slate-50">
                <td class="px-5 py-4">
                  <b>Saanvi Patel</b>
                  <p class="mt-1 text-[10px] text-slate-400">saanvi@email.com</p>
                </td>
                <td class="px-4 py-4">JEE Advanced</td>
                <td class="px-4 py-4 text-slate-500">02 Dec 2026</td>
                <td class="px-4 py-4"><span class="rounded-full bg-blue-50 px-3 py-1 text-[10px] font-semibold text-blue-700">Contacted</span></td>
                <td class="px-5 py-4 text-right"><button onclick="toast('Enquiry opened')" class="font-semibold text-navy">View</button></td>
              </tr>
              <tr class="hover:bg-slate-50">
                <td class="px-5 py-4">
                  <b>Rohan Kumar</b>
                  <p class="mt-1 text-[10px] text-slate-400">rohan@email.com</p>
                </td>
                <td class="px-4 py-4">CBSE Class XII</td>
                <td class="px-4 py-4 text-slate-500">01 Dec 2026</td>
                <td class="px-4 py-4"><span class="rounded-full bg-emerald-50 px-3 py-1 text-[10px] font-semibold text-emerald-700">Admitted</span></td>
                <td class="px-5 py-4 text-right"><button onclick="toast('Student profile opened')" class="font-semibold text-navy">View</button></td>
              </tr>
              <tr class="hover:bg-slate-50">
                <td class="px-5 py-4">
                  <b>Meera Iyer</b>
                  <p class="mt-1 text-[10px] text-slate-400">meera@email.com</p>
                </td>
                <td class="px-4 py-4">NEET Foundation</td>
                <td class="px-4 py-4 text-slate-500">01 Dec 2026</td>
                <td class="px-4 py-4"><span class="rounded-full bg-amber-50 px-3 py-1 text-[10px] font-semibold text-amber-700">Pending</span></td>
                <td class="px-5 py-4 text-right"><button onclick="toast('Enquiry opened')" class="font-semibold text-navy">View</button></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- FOLLOWUPS -->
      <div class="panel p-5">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-sm font-bold text-navy">Today's Follow-ups</h3>
            <p class="mt-1 text-xs text-slate-400">Pending calls</p>
          </div>
          <span class="rounded-full bg-red-50 px-3 py-1 text-[10px] font-bold text-red-600">6 Due</span>
        </div>

        <div id="followups" class="mt-5 space-y-5">
          <div class="flex gap-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-700">☎</div>
            <div class="min-w-0 flex-1">
              <p class="text-xs font-semibold">Priya Banerjee</p>
              <p class="mt-1 text-[10px] text-slate-400">NEET · Weekday batch</p>
              <p class="mt-1 text-[10px] font-semibold text-amber-700">10:30 AM</p>
            </div>
            <button onclick="completeTask(this)" class="text-lg text-slate-400 hover:text-emerald-600">✓</button>
          </div>

          <div class="flex gap-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-700">☎</div>
            <div class="min-w-0 flex-1">
              <p class="text-xs font-semibold">Aditya Verma</p>
              <p class="mt-1 text-[10px] text-slate-400">JEE · Fee structure</p>
              <p class="mt-1 text-[10px] font-semibold text-blue-700">12:00 PM</p>
            </div>
            <button onclick="completeTask(this)" class="text-lg text-slate-400 hover:text-emerald-600">✓</button>
          </div>

          <div class="flex gap-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-violet-50 text-violet-700">☎</div>
            <div class="min-w-0 flex-1">
              <p class="text-xs font-semibold">Sneha Das</p>
              <p class="mt-1 text-[10px] text-slate-400">Scholarship · Documents</p>
              <p class="mt-1 text-[10px] font-semibold text-violet-700">02:15 PM</p>
            </div>
            <button onclick="completeTask(this)" class="text-lg text-slate-400 hover:text-emerald-600">✓</button>
          </div>
        </div>

        <button onclick="navigate('Enquiries')" class="mt-6 w-full rounded-lg border border-slate-200 py-2.5 text-xs font-semibold hover:bg-slate-50">
          Open Follow-up List
        </button>
      </div>
    </section>

    <!-- SCHOLARSHIP AND QUICK ACTIONS -->
    <section class="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-2">

      <div class="panel p-5">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-sm font-bold text-navy">Scholarship Applications</h3>
            <p class="mt-1 text-xs text-slate-400">M-STAR Scholarship 2026</p>
          </div>
          <button onclick="navigate('Scholarships')" class="text-xs font-semibold text-navy">Manage →</button>
        </div>

        <div class="mt-5 grid grid-cols-3 gap-3">
          <div class="rounded-lg bg-slate-50 p-3">
            <p class="text-[10px] text-slate-500">Received</p>
            <h3 class="mt-2 text-xl font-bold text-navy">392</h3>
          </div>
          <div class="rounded-lg bg-amber-50 p-3">
            <p class="text-[10px] text-amber-700">In Review</p>
            <h3 class="mt-2 text-xl font-bold text-navy">118</h3>
          </div>
          <div class="rounded-lg bg-emerald-50 p-3">
            <p class="text-[10px] text-emerald-700">Approved</p>
            <h3 class="mt-2 text-xl font-bold text-navy">74</h3>
          </div>
        </div>

        <div class="mt-6">
          <div class="mb-2 flex justify-between text-[11px]">
            <span>Application review progress</span><b>49%</b>
          </div>
          <div class="h-2 overflow-hidden rounded-full bg-slate-100">
            <div class="h-full w-[49%] rounded-full bg-navy"></div>
          </div>
        </div>
      </div>

      <div class="panel p-5">
        <h3 class="text-sm font-bold text-navy">Quick Actions</h3>
        <p class="mt-1 text-xs text-slate-400">Frequently used shortcuts</p>

        <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
          <button onclick="openModal()" class="rounded-lg border border-slate-200 p-3 text-left hover:bg-slate-50">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-700">＋</span>
            <span class="mt-3 block text-[11px] font-semibold">Add Student</span>
          </button>
          <button onclick="navigate('Courses')" class="rounded-lg border border-slate-200 p-3 text-left hover:bg-slate-50">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-700">＋</span>
            <span class="mt-3 block text-[11px] font-semibold">Add Course</span>
          </button>
          <button onclick="navigate('Faculty')" class="rounded-lg border border-slate-200 p-3 text-left hover:bg-slate-50">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">＋</span>
            <span class="mt-3 block text-[11px] font-semibold">Add Faculty</span>
          </button>
          <button onclick="navigate('Website Content')" class="rounded-lg border border-slate-200 p-3 text-left hover:bg-slate-50">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-violet-50 text-violet-700">✎</span>
            <span class="mt-3 block text-[11px] font-semibold">Edit Website</span>
          </button>
        </div>
      </div>
    </section>
@endsection
