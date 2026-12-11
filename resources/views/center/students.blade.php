@extends('layouts.center')

@section('title', 'Students Directory | Medivance Center Panel')
@section('breadcrumb', 'STUDENTS')
@section('page_title', 'Students Directory')

@section('content')
  <!-- Header Action & Filter -->
  <div class="center-card mb-6 p-5">
    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
      <div class="flex flex-1 flex-wrap items-center gap-3">
        <div class="relative min-w-[220px] flex-1 sm:max-w-xs">
          <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
          <input id="studentSearch" type="text" placeholder="Search by name, roll no, mobile..."
            oninput="filterStudentsTable()"
            class="center-input pl-9">
        </div>

        <select id="studentCourseFilter" onchange="filterStudentsTable()" class="center-input w-auto min-w-[160px]">
          <option value="all">All Courses</option>
          @foreach ($courseCategories as $category)
            <option value="{{ $category }}">{{ $category }} Programmes</option>
          @endforeach
        </select>

        <select id="studentFeeFilter" onchange="filterStudentsTable()" class="center-input w-auto min-w-[150px]">
          <option value="all">All Fee Status</option>
          <option value="paid">Full Paid</option>
          <option value="partial">Partial / Due</option>
        </select>
      </div>

      <a href="{{ route('center.register') }}"
        class="inline-flex items-center justify-center gap-2 rounded-xl bg-gold px-4 py-2.5 text-xs font-bold text-navy shadow-sm transition hover:bg-yellow-400">
        <i class="bi bi-person-plus-fill"></i> Register New Student
      </a>
    </div>
  </div>

  <!-- Students Table -->
  <div class="center-card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full min-w-[820px] text-left">
        <thead class="border-b border-slate-100 bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400">
          <tr>
            <th class="px-5 py-3.5">Student ID &amp; Name</th>
            <th class="px-4 py-3.5">Contact &amp; Guardian</th>
            <th class="px-4 py-3.5">Course &amp; Batch</th>
            <th class="px-4 py-3.5">Total Fee</th>
            <th class="px-4 py-3.5">Paid / Balance</th>
            <th class="px-4 py-3.5">Status</th>
            <th class="px-5 py-3.5 text-right">Actions</th>
          </tr>
        </thead>
        <tbody id="studentsTableBody" class="divide-y divide-slate-100 text-xs">
          @forelse ($students as $student)
            @php($status = $student->balance_amount === 0 ? 'paid' : 'partial')
            <tr class="student-row hover:bg-slate-50/70"
              data-search="{{ strtolower($student->student_code . ' ' . $student->student_name . ' ' . $student->student_phone . ' ' . $student->course_name) }}"
              data-course="{{ $student->course_category }}"
              data-fee="{{ $status }}">
              <td class="px-5 py-4">
                <div class="flex items-center gap-3">
                  <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-navy/10 text-xs font-extrabold text-navy">
                    {{ strtoupper(substr($student->student_name, 0, 2)) }}
                  </div>
                  <div>
                    <p class="font-bold text-navy">{{ $student->student_name }}</p>
                    <p class="text-[10px] font-semibold text-slate-400">{{ $student->student_code }}</p>
                  </div>
                </div>
              </td>
              <td class="px-4 py-4">
                <p class="font-medium text-slate-700">{{ $student->student_phone }}</p>
                <p class="text-[10px] text-slate-400">G: {{ $student->guardian_name }}</p>
              </td>
              <td class="px-4 py-4">
                <p class="font-semibold text-slate-700">{{ $student->course_name }}</p>
                <p class="text-[10px] text-slate-400">{{ $student->learning_mode }} · {{ $student->preferred_batch }}{{ $student->batch ? ' · ' . $student->batch->batch_code : '' }}</p>
              </td>
              <td class="px-4 py-4 font-semibold text-slate-700">₹{{ number_format($student->total_fee) }}</td>
              <td class="px-4 py-4">
                <p class="font-bold text-emerald-600">₹{{ number_format($student->paid_amount) }}</p>
                <p class="text-[10px] {{ $status === 'partial' ? 'font-semibold text-rose-600' : 'text-slate-400' }}">
                  Due: ₹{{ number_format($student->balance_amount) }}
                </p>
              </td>
              <td class="px-4 py-4">
                @if ($status === 'paid')
                  <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700">Full Paid</span>
                @else
                  <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold text-amber-700">Installment Due</span>
                @endif
              </td>
              <td class="px-5 py-4 text-right">
                <div class="inline-flex items-center gap-1.5">
                  @if ($student->invoices->count() === 1)
                    <a href="{{ route('center.invoices.show', $student->invoices->first()) }}"
                      class="rounded-lg border border-blue-200 bg-blue-50 px-2.5 py-1.5 text-[11px] font-semibold text-blue-800 hover:bg-blue-100">
                      <i class="bi bi-file-earmark-pdf mr-1"></i> View Invoice
                    </a>
                  @elseif ($student->invoices->count() > 1)
                    <button type="button" onclick="openStudentInvoices('studentInvoices{{ $student->id }}')"
                      class="rounded-lg border border-blue-200 bg-blue-50 px-2.5 py-1.5 text-[11px] font-semibold text-blue-800 hover:bg-blue-100">
                      <i class="bi bi-file-earmark-pdf mr-1"></i> Invoices ({{ $student->invoices->count() }})
                    </button>
                  @endif
                  <a href="{{ route('center.payments', ['student_id' => $student->id]) }}"
                    class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-[11px] font-semibold text-navy hover:bg-slate-50">
                    Collect Fee
                  </a>
                  <button type="button" onclick="showCenterToast('Student profile preview')"
                    class="rounded-lg bg-navy/5 px-2.5 py-1.5 text-[11px] font-semibold text-navy hover:bg-navy hover:text-white">
                    Profile
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-5 py-10 text-center text-slate-500">
                No students have been registered at this center yet.
                <a href="{{ route('center.register') }}" class="font-semibold text-navy underline">Register the first student</a>.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  @foreach ($students->filter(fn ($student) => $student->invoices->count() > 1) as $student)
    <div id="studentInvoices{{ $student->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4" onclick="if (event.target === this) closeStudentInvoices(this)">
      <section role="dialog" aria-modal="true" aria-labelledby="studentInvoicesTitle{{ $student->id }}" class="w-full max-w-lg rounded-2xl bg-white p-5 shadow-2xl sm:p-6">
        <div class="flex items-start justify-between border-b border-slate-100 pb-4">
          <div>
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Invoice History</p>
            <h2 id="studentInvoicesTitle{{ $student->id }}" class="mt-1 text-base font-extrabold text-navy">{{ $student->student_name }}</h2>
          </div>
          <button type="button" aria-label="Close invoice history" onclick="closeStudentInvoices(document.getElementById('studentInvoices{{ $student->id }}'))" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>
        <ul class="mt-4 divide-y divide-slate-100">
          @foreach ($student->invoices as $invoice)
            <li class="flex items-center justify-between gap-4 py-3">
              <div>
                <p class="text-xs font-bold text-navy">{{ $invoice->invoice_number }}</p>
                <p class="mt-0.5 text-[11px] text-slate-500">{{ $invoice->invoice_date->format('d M Y') }} · {{ $invoice->course_name }}</p>
              </div>
              <a href="{{ route('center.invoices.show', $invoice) }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-navy px-3 py-2 text-[11px] font-bold text-white hover:bg-blue-950">
                <i class="bi bi-eye"></i> View PDF
              </a>
            </li>
          @endforeach
        </ul>
      </section>
    </div>
  @endforeach
@endsection

@push('scripts')
<script>
  function openStudentInvoices(id) {
    const modal = document.getElementById(id);
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function closeStudentInvoices(modal) {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  function filterStudentsTable() {
    const q = document.getElementById('studentSearch').value.trim().toLowerCase();
    const course = document.getElementById('studentCourseFilter').value;
    const fee = document.getElementById('studentFeeFilter').value;

    document.querySelectorAll('.student-row').forEach(row => {
      const matchSearch = !q || row.dataset.search.includes(q);
      const matchCourse = course === 'all' || row.dataset.course === course;
      const matchFee = fee === 'all' || row.dataset.fee === fee;
      row.style.display = (matchSearch && matchCourse && matchFee) ? '' : 'none';
    });
  }
</script>
@endpush
