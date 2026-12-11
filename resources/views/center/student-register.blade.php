@extends('layouts.center')

@section('title', $isAdmission ? 'Add Admission | Medivance Center Panel' : 'Student Registration | Medivance Center Panel')
@section('breadcrumb', $isAdmission ? 'ADD ADMISSION' : 'STUDENT REGISTER')
@section('page_title', $isAdmission ? 'Add Student Admission' : 'Student Admission & Registration')

@push('styles')
<style>
  .step-pill { transition: all .2s ease; }
  .step-panel { animation: fadeSlide .22s ease; }
  @keyframes fadeSlide {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
  }
  .mode-card:has(input:checked),
  .course-pick:has(input:checked),
  .paymode-card:has(input:checked) {
    border-color: #0b2347;
    background-color: #f8fafc;
    box-shadow: 0 0 0 2px rgba(11, 35, 71, 0.12);
  }
</style>
@endpush

@section('content')
  <!-- Stepper Header -->
  <div class="center-card mb-6 p-5 sm:p-6">
    <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-5 sm:flex-row sm:items-center">
      <div>
        <span class="inline-flex items-center gap-1.5 rounded-full bg-navy/5 px-3 py-1 text-[11px] font-bold text-navy">
          <span class="h-1.5 w-1.5 rounded-full bg-gold"></span>
          Admission Session 2026–27
        </span>
        <h2 class="mt-2 text-lg font-extrabold text-navy sm:text-xl">{{ $isAdmission ? 'New Admission for Existing Student' : 'New Student Registration Wizard' }}</h2>
        <p class="mt-0.5 text-xs text-slate-500">{{ $isAdmission ? 'Choose a student, then complete their course and payment details.' : 'Complete the 4-step admission form to enroll a student and generate an invoice.' }}</p>
      </div>
      <div class="flex items-center gap-2 self-start rounded-xl bg-slate-50 px-3.5 py-2 text-xs font-semibold text-navy sm:self-center">
        <span>Progress:</span>
        <span id="stepProgressBadge" class="rounded-lg bg-gold px-2.5 py-0.5 font-extrabold text-navy">Step 1 of 4</span>
      </div>
    </div>

    <!-- 4 Stepper Indicators -->
    <div class="mt-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
      <button type="button" onclick="goToStep(1)" data-step-btn="1"
        class="step-pill flex items-center gap-3 rounded-xl border border-navy bg-navy/5 p-3 text-left">
        <span data-step-circle="1" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-navy text-xs font-extrabold text-gold">
          1
        </span>
        <div class="min-w-0">
          <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Step 01</p>
          <p class="truncate text-xs font-bold text-navy">{{ $isAdmission ? 'Select Student' : 'Personal & Guardian' }}</p>
        </div>
      </button>

      <button type="button" onclick="goToStep(2)" data-step-btn="2"
        class="step-pill flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-3 text-left hover:border-slate-300">
        <span data-step-circle="2" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs font-bold text-slate-500">
          2
        </span>
        <div class="min-w-0">
          <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Step 02</p>
          <p class="truncate text-xs font-bold text-slate-700">Academic &amp; Course</p>
        </div>
      </button>

      <button type="button" onclick="goToStep(3)" data-step-btn="3"
        class="step-pill flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-3 text-left hover:border-slate-300">
        <span data-step-circle="3" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs font-bold text-slate-500">
          3
        </span>
        <div class="min-w-0">
          <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Step 03</p>
          <p class="truncate text-xs font-bold text-slate-700">Documents &amp; Fee</p>
        </div>
      </button>

      <button type="button" onclick="goToStep(4)" data-step-btn="4"
        class="step-pill flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-3 text-left hover:border-slate-300">
        <span data-step-circle="4" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs font-bold text-slate-500">
          4
        </span>
        <div class="min-w-0">
          <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Step 04</p>
          <p class="truncate text-xs font-bold text-slate-700">Review &amp; Confirm</p>
        </div>
      </button>
    </div>

    <!-- Thin Animated Progress Bar -->
    <div class="mt-4 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
      <div id="wizardProgressBar" class="h-full w-1/4 rounded-full bg-gradient-to-r from-navy to-gold transition-all duration-300"></div>
    </div>
  </div>

  <!-- Main Grid: Form Wizard + Live Admission Summary -->
  <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
    <form id="studentWizardForm" method="POST" action="{{ $isAdmission ? route('center.admissions.store') : route('center.register.store') }}" enctype="multipart/form-data" class="xl:col-span-8">
      @csrf

      @if (session('status'))
        <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">
          {{ session('status') }}
        </div>
      @endif

      @if ($errors->any())
        <div role="alert" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">
          <p class="font-bold">Please correct the following:</p>
          <ul class="mt-1 list-inside list-disc">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- STEP 1: PERSONAL & GUARDIAN DETAILS -->
      <section data-step-panel="1" class="step-panel center-card p-5 sm:p-7">
        <div class="mb-6 flex items-center justify-between border-b border-slate-100 pb-4">
          <div>
            <h3 class="text-base font-extrabold text-navy">{{ $isAdmission ? 'Step 1: Select Student' : 'Step 1: Student & Guardian Details' }}</h3>
            <p class="mt-0.5 text-xs text-slate-400">{{ $isAdmission ? 'Choose the student who is enrolling in another course.' : 'Basic identity, contact information, and parent/guardian details.' }}</p>
          </div>
          <span class="rounded-lg bg-blue-50 px-2.5 py-1 text-[11px] font-bold text-blue-700">{{ $isAdmission ? 'Student' : 'Personal Info' }}</span>
        </div>

        @if ($isAdmission)
          <div class="grid grid-cols-1 gap-4">
            <div>
              <label class="center-label">Select Student <span class="text-rose-500">*</span></label>
              <select id="studentSelect" name="student_id" class="center-input" required onchange="syncSummary()">
                <option value="">Choose a student</option>
                @foreach ($students as $student)
                  <option value="{{ $student->id }}" data-name="{{ $student->student_name }}" data-phone="{{ $student->student_phone }}"
                    @selected((string) old('student_id') === (string) $student->id)>
                    {{ $student->student_name }} · {{ $student->student_code }} · {{ $student->student_phone }}
                  </option>
                @endforeach
              </select>
              @if ($students->isEmpty())
                <p class="mt-2 text-xs text-slate-500">There are no students at this center yet. <a class="font-semibold text-navy underline" href="{{ route('center.register') }}">Register a student first.</a></p>
              @endif
            </div>
          </div>
        @else
        <!-- Photo Upload & Basic Row -->
        <div class="mb-6 flex flex-col items-start gap-5 rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 p-4 sm:flex-row sm:items-center">
          <div id="photoPreviewBox"
            class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-white text-slate-400 shadow-sm">
            <i class="bi bi-person-bounding-box text-2xl"></i>
          </div>
          <div class="flex-1">
            <p class="text-xs font-bold text-navy">Student Passport Photograph</p>
            <p class="mt-0.5 text-[11px] text-slate-500">Upload JPG or PNG (max 2 MB) for ID card &amp; attendance register.</p>
            <label class="mt-2.5 inline-flex cursor-pointer items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-navy transition hover:bg-slate-50">
              <i class="bi bi-upload"></i> Choose Photo
              <input type="file" name="student_photo" accept="image/*" class="hidden" onchange="previewStudentPhoto(this)">
            </label>
          </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div class="sm:col-span-2">
            <label class="center-label">Student Full Name <span class="text-rose-500">*</span></label>
            <input type="text" id="regName" name="student_name" value="{{ old('student_name') }}" class="center-input" placeholder="e.g. Ananya Chatterjee" required oninput="syncSummary()">
          </div>

          <div>
            <label class="center-label">Date of Birth <span class="text-rose-500">*</span></label>
            <input type="date" id="regDob" name="date_of_birth" value="{{ old('date_of_birth') }}" max="{{ now()->subDay()->toDateString() }}" class="center-input" required oninput="syncSummary()">
          </div>

          <div>
            <label class="center-label">Gender <span class="text-rose-500">*</span></label>
            <select id="regGender" name="gender" class="center-input" required onchange="syncSummary()">
              <option value="Female" @selected(old('gender', 'Female') === 'Female')>Female</option>
              <option value="Male" @selected(old('gender') === 'Male')>Male</option>
              <option value="Other" @selected(old('gender') === 'Other')>Other</option>
            </select>
          </div>

          <div>
            <label class="center-label">Student Mobile Number <span class="text-rose-500">*</span></label>
            <input type="tel" id="regPhone" name="student_phone" value="{{ old('student_phone') }}" class="center-input" placeholder="10-digit mobile number" maxlength="10" pattern="[0-9]{10}" required oninput="syncWhatsAppIfChecked(); syncSummary()">
          </div>

          <div>
            <div class="mb-1.5 flex items-center justify-between">
              <label class="text-xs font-semibold text-slate-700">WhatsApp Number</label>
              <label class="inline-flex cursor-pointer items-center gap-1.5 text-[11px] font-medium text-navy">
                <input type="checkbox" id="sameAsPhone" onchange="syncWhatsAppIfChecked()" class="rounded border-slate-300">
                Same as mobile
              </label>
            </div>
            <input type="tel" id="regWhatsapp" name="whatsapp_phone" value="{{ old('whatsapp_phone') }}" class="center-input" placeholder="WhatsApp number" maxlength="10" pattern="[0-9]{10}">
          </div>

          <div>
            <label class="center-label">Email Address</label>
            <input type="email" id="regEmail" name="email" value="{{ old('email') }}" class="center-input" placeholder="student@email.com" oninput="syncSummary()">
          </div>

          <div>
            <label class="center-label">Aadhaar / Student ID No.</label>
            <input type="text" id="regAadhaar" name="student_identifier" value="{{ old('student_identifier') }}" class="center-input" placeholder="XXXX-XXXX-XXXX">
          </div>
        </div>

        <div class="mt-6 border-t border-slate-100 pt-5">
          <h4 class="mb-4 text-xs font-extrabold uppercase tracking-wider text-slate-400">Parent / Guardian Information</h4>
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
              <label class="center-label">Parent / Guardian Name <span class="text-rose-500">*</span></label>
              <input type="text" id="regGuardian" name="guardian_name" value="{{ old('guardian_name') }}" class="center-input" placeholder="Father / Mother name" required oninput="syncSummary()">
            </div>
            <div>
              <label class="center-label">Guardian Mobile <span class="text-rose-500">*</span></label>
              <input type="tel" id="regGuardianPhone" name="guardian_phone" value="{{ old('guardian_phone') }}" class="center-input" placeholder="10-digit mobile" maxlength="10" pattern="[0-9]{10}" required>
            </div>
            <div>
              <label class="center-label">Relationship</label>
              <select id="regRelation" name="guardian_relationship" class="center-input">
                <option @selected(old('guardian_relationship', 'Father') === 'Father')>Father</option>
                <option @selected(old('guardian_relationship') === 'Mother')>Mother</option>
                <option @selected(old('guardian_relationship') === 'Guardian')>Guardian</option>
              </select>
            </div>
          </div>
        </div>

        <div class="mt-6 border-t border-slate-100 pt-5">
          <h4 class="mb-4 text-xs font-extrabold uppercase tracking-wider text-slate-400">Residential Address</h4>
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="sm:col-span-3">
              <label class="center-label">Street / Village / Locality</label>
              <input type="text" id="regAddress" name="street_address" value="{{ old('street_address') }}" class="center-input" placeholder="House no, road, landmark">
            </div>
            <div>
              <label class="center-label">City / Town</label>
              <input type="text" id="regCity" name="city" value="{{ old('city') }}" class="center-input" oninput="syncSummary()">
            </div>
            <div>
              <label class="center-label">District / State</label>
              <input type="text" id="regState" name="district_state" value="{{ old('district_state') }}" class="center-input">
            </div>
            <div>
              <label class="center-label">PIN Code</label>
              <input type="text" id="regPin" name="pin_code" value="{{ old('pin_code') }}" class="center-input" placeholder="6-digit PIN code" maxlength="6" pattern="[0-9]{6}">
            </div>
          </div>
        </div>
        @endif

        <div class="mt-7 flex items-center justify-end border-t border-slate-100 pt-5">
          <button type="button" onclick="goToStep(2)"
            class="inline-flex items-center gap-2 rounded-xl bg-navy px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-blue-950">
            {{ $isAdmission ? 'Continue to Course & Admission' : 'Continue to Academic & Course' }} <i class="bi bi-arrow-right"></i>
          </button>
        </div>
      </section>

      <!-- STEP 2: ACADEMIC & COURSE SELECTION -->
      <section data-step-panel="2" class="step-panel center-card hidden p-5 sm:p-7">
        <div class="mb-6 flex items-center justify-between border-b border-slate-100 pb-4">
          <div>
            <h3 class="text-base font-extrabold text-navy">Step 2: Academic Background &amp; Course</h3>
            <p class="mt-0.5 text-xs text-slate-400">Select the student's academic details, learning mode, and Medivance course.</p>
          </div>
          <span class="rounded-lg bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-700">Course &amp; Batch</span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
          <div>
            <label class="center-label">Current Class / Level</label>
            <select id="regClass" name="current_class" class="center-input" required onchange="syncSummary()">
              <option @selected(old('current_class', 'Class XI') === 'Class XI')>Class XI</option>
              <option @selected(old('current_class') === 'Class XII')>Class XII</option>
              <option @selected(old('current_class') === 'Class XII Passed (Repeater)')>Class XII Passed (Repeater)</option>
              <option @selected(old('current_class') === 'Class X')>Class X</option>
              <option @selected(old('current_class') === 'Class IX')>Class IX</option>
              <option @selected(old('current_class') === 'Class VIII')>Class VIII</option>
              <option @selected(old('current_class') === 'Class VII')>Class VII</option>
            </select>
          </div>
          <div>
            <label class="center-label">Education Board</label>
            <select id="regBoard" name="education_board" class="center-input">
              <option @selected(old('education_board', 'WBCHSE / WBBSE') === 'WBCHSE / WBBSE')>WBCHSE / WBBSE</option>
              <option @selected(old('education_board') === 'CBSE')>CBSE</option>
              <option @selected(old('education_board') === 'ICSE / ISC')>ICSE / ISC</option>
              <option @selected(old('education_board') === 'Other')>Other</option>
            </select>
          </div>
          <div>
            <label class="center-label">Last Exam Marks (%)</label>
            <input type="text" id="regMarks" name="last_exam_marks" value="{{ old('last_exam_marks') }}" class="center-input" placeholder="e.g. 88.5%">
          </div>
          <div class="sm:col-span-2">
            <label class="center-label">School / College Name</label>
            <input type="text" id="regSchool" name="school_name" value="{{ old('school_name') }}" class="center-input" placeholder="Enter last attended school or college">
          </div>
          <div>
            <label class="center-label">Admission Date</label>
            <input type="date" id="regAdmissionDate" name="admission_date" value="{{ old('admission_date', now()->toDateString()) }}" class="center-input" oninput="syncSummary()">
          </div>
        </div>

        <!-- Learning Mode Selector -->
        <div class="mt-6 border-t border-slate-100 pt-5">
          <label class="center-label">Preferred Learning Mode</label>
          <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <label class="mode-card flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3.5 transition">
              <input type="radio" name="learning_mode" value="Offline Classroom" @checked(old('learning_mode', 'Offline Classroom') === 'Offline Classroom') required onchange="updateModeAndCourses()" class="text-navy">
              <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-navy/10 text-navy">
                <i class="bi bi-buildings-fill"></i>
              </span>
              <div>
                <p class="text-xs font-bold text-navy">Offline Classroom</p>
                <p class="text-[11px] text-slate-400">Physical classes at Arambagh center</p>
              </div>
            </label>

            <label class="mode-card flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3.5 transition">
              <input type="radio" name="learning_mode" value="Online Live" @checked(old('learning_mode') === 'Online Live') required onchange="updateModeAndCourses()" class="text-navy">
              <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-100 text-amber-700">
                <i class="bi bi-laptop-fill"></i>
              </span>
              <div>
                <p class="text-xs font-bold text-navy">Online Live Batch</p>
                <p class="text-[11px] text-slate-400">Interactive live + recorded lectures</p>
              </div>
            </label>
          </div>
        </div>

        <!-- Course Selection Cards -->
        <div class="mt-6 border-t border-slate-100 pt-5">
          <div class="mb-3 flex items-center justify-between">
            <label class="text-xs font-semibold text-slate-700">Select Programme / Course <span class="text-rose-500">*</span></label>
            <span class="text-[11px] text-slate-400">Selecting a course updates the fee summary</span>
          </div>

          @if ($courses->isEmpty())
            <p class="rounded-xl bg-amber-50 p-4 text-xs text-amber-800">There are no published courses available for registration.</p>
          @else
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            @foreach ($courses as $course)
              @php
                $supportsOffline = $course->delivery_mode !== 'Online Live Only';
                $supportsOnline = $course->delivery_mode !== 'Offline Classroom Only';
                $selectedByQuery = request('course') === $course->name;
              @endphp
              <label class="course-pick flex cursor-pointer items-center justify-between rounded-xl border border-slate-200 p-3.5 transition hover:border-navy/40">
                <div class="flex items-center gap-3">
                  <input type="radio" name="selected_course" value="{{ $course->id }}" data-course-name="{{ $course->name }}" required
                    data-offline-fee="{{ $course->offline_fee ?? 0 }}"
                    data-online-fee="{{ $course->online_fee ?? 0 }}"
                    data-admission-fee="{{ $course->admission_fee }}"
                    data-supports-offline="{{ $supportsOffline ? 'true' : 'false' }}"
                    data-supports-online="{{ $supportsOnline ? 'true' : 'false' }}"
                    @checked((string) old('selected_course') === (string) $course->id || (!old('selected_course') && ($selectedByQuery || (!request()->has('course') && $loop->first))))
                    onchange="updateModeAndCourses()"
                    class="text-navy">
                  <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-navy">
                    <i class="bi {{ $course->icon }}"></i>
                  </span>
                  <div>
                    <p class="text-xs font-bold text-navy">{{ $course->name }}</p>
                    <p class="text-[10px] text-slate-400">{{ $course->target_class }} · {{ $course->duration }}</p>
                  </div>
                </div>
                <span class="course-price-tag text-xs font-extrabold text-navy"
                  data-offline-fee="{{ $supportsOffline ? ($course->offline_fee ?? 0) : '' }}"
                  data-online-fee="{{ $supportsOnline ? ($course->online_fee ?? 0) : '' }}">
                  {{ $supportsOffline && $course->offline_fee !== null ? '₹' . number_format($course->offline_fee) : '—' }}
                </span>
              </label>
            @endforeach
            </div>
          @endif
        </div>

        <!-- Batch & Scholarship -->
        <div class="mt-6 grid grid-cols-1 gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">
          <div>
            <label class="center-label">Select Batch <span class="text-rose-500">*</span></label>
            <select id="regBatch" name="batch_id" class="center-input" required onchange="syncSummary()">
              <option value="">Choose an active batch</option>
              @foreach ($batches as $batch)
                <option value="{{ $batch->id }}" data-mode="{{ $batch->delivery_mode }}"
                  @selected((string) old('batch_id') === (string) $batch->id)>
                  {{ $batch->name }} · {{ \Carbon\Carbon::parse($batch->start_time)->format('g:i A') }}–{{ \Carbon\Carbon::parse($batch->end_time)->format('g:i A') }} · {{ $batch->batch_code }}
                </option>
              @endforeach
            </select>
            <p class="mt-1.5 text-[10px] text-slate-400">
              Batches are filtered by the selected learning mode.
              <a href="{{ route('center.batches') }}" class="font-semibold text-navy underline">Manage batches</a>
            </p>
          </div>
          <div>
            <label class="center-label">M-STAR Scholarship / Discount</label>
            <select id="regDiscount" name="discount_amount" class="center-input" required onchange="syncSummary()">
              <option value="0" @selected((int) old('discount_amount', 0) === 0)>No Scholarship (0%)</option>
              <option value="5000" @selected((int) old('discount_amount') === 5000)>Merit Scholarship (-₹5,000)</option>
              <option value="10000" @selected((int) old('discount_amount') === 10000)>M-STAR Silver (-₹10,000)</option>
              <option value="15000" @selected((int) old('discount_amount') === 15000)>M-STAR Gold (-₹15,000)</option>
            </select>
          </div>
        </div>

        <div class="mt-7 flex items-center justify-between border-t border-slate-100 pt-5">
          <button type="button" onclick="goToStep(1)"
            class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
            <i class="bi bi-arrow-left"></i> Back
          </button>
          <button type="button" onclick="goToStep(3)"
            class="inline-flex items-center gap-2 rounded-xl bg-navy px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-blue-950">
            Continue to Documents &amp; Fee <i class="bi bi-arrow-right"></i>
          </button>
        </div>
      </section>

      <!-- STEP 3: DOCUMENTS & FEE PAYMENT -->
      <section data-step-panel="3" class="step-panel center-card hidden p-5 sm:p-7">
        <div class="mb-6 flex items-center justify-between border-b border-slate-100 pb-4">
          <div>
            <h3 class="text-base font-extrabold text-navy">Step 3: Document Verification &amp; Fee Payment</h3>
            <p class="mt-0.5 text-xs text-slate-400">Attach verification documents and record admission + course fee payment.</p>
          </div>
          <span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700">KYC &amp; Fee</span>
        </div>

        @unless ($isAdmission)
        <!-- Document Upload Slots -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
          @foreach ([
            ['docAadhaar', 'aadhaar_document', 'Aadhaar / ID Proof', 'PDF or Image'],
            ['docMarksheet', 'marksheet_document', 'Last Exam Marksheet', 'Class X / XI / XII'],
            ['docSignature', 'signature_document', 'Parent / Student Sign', 'Scanned image'],
          ] as [$docId, $inputName, $docTitle, $docSub])
            <label class="flex cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50/60 p-4 text-center transition hover:border-navy hover:bg-slate-50">
              <span class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-navy shadow-sm">
                <i class="bi bi-file-earmark-arrow-up"></i>
              </span>
              <p class="mt-2.5 text-xs font-bold text-navy">{{ $docTitle }}</p>
              <p id="{{ $docId }}Label" class="mt-0.5 text-[10px] text-slate-400">{{ $docSub }}</p>
              <input type="file" name="{{ $inputName }}" accept="{{ $inputName === 'signature_document' ? 'image/*' : '.pdf,image/*' }}" class="hidden" onchange="updateDocLabel(this, '{{ $docId }}Label')">
            </label>
          @endforeach
        </div>
        @endunless

        <!-- Fee & Payment Section -->
        <div class="mt-6 border-t border-slate-100 pt-5">
          <h4 class="mb-4 text-xs font-extrabold uppercase tracking-wider text-slate-400">Admission &amp; Course Fee Collection</h4>

          <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
              <label class="center-label">Admission Registration Fee (₹)</label>
              <input type="number" id="regAdmissionFee" name="admission_fee" value="{{ old('admission_fee', 0) }}" class="center-input" min="0" required oninput="syncSummary()">
            </div>
            <div>
              <label class="center-label">Payment Plan</label>
              <select id="regPayPlan" name="payment_plan" class="center-input" required onchange="handlePaymentPlanChange()">
                <option value="Full Payment" @selected(old('payment_plan', 'Full Payment') === 'Full Payment')>Full Lump-Sum Payment</option>
                <option value="Partial Payment" @selected(old('payment_plan') === 'Partial Payment')>Partial Payment</option>
              </select>
            </div>
            <div>
              <label class="center-label">Paying Now (₹) <span class="text-rose-500">*</span></label>
              <input type="number" id="regPayingNow" name="paying_now" value="{{ old('paying_now', 0) }}" class="center-input font-bold text-navy" min="0" required oninput="syncSummary()">
            </div>
          </div>

          <!-- Payment Mode Pills -->
          <div class="mt-5">
            <label class="center-label">Payment Mode</label>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
              @foreach ([
                ['UPI / QR', 'bi-qr-code-scan'],
                ['Cash', 'bi-cash-coin'],
                ['Card / POS', 'bi-credit-card'],
                ['Bank / NEFT', 'bi-bank'],
              ] as $pIdx => [$pMode, $pIcon])
                <label class="paymode-card flex cursor-pointer items-center gap-2.5 rounded-xl border border-slate-200 p-3 text-xs font-bold text-navy transition">
                  <input type="radio" name="payment_mode" value="{{ $pMode }}" @checked(old('payment_mode', 'UPI / QR') === $pMode) required onchange="syncSummary()">
                  <i class="bi {{ $pIcon }} text-sm"></i>
                  <span>{{ $pMode }}</span>
                </label>
              @endforeach
            </div>
          </div>

          <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
              <label class="center-label">Transaction / Receipt Reference No.</label>
              <input type="text" id="regTxnRef" name="transaction_reference" value="{{ old('transaction_reference') }}" class="center-input" placeholder="e.g. UPI-6348192045 or CASH-01" oninput="syncSummary()">
            </div>
            <div>
              <label class="center-label">Payment Remarks</label>
              <input type="text" id="regPayRemarks" name="payment_remarks" value="{{ old('payment_remarks') }}" class="center-input" placeholder="Optional note (e.g. 1st installment + admission fee)">
            </div>
          </div>
        </div>

        <div class="mt-7 flex items-center justify-between border-t border-slate-100 pt-5">
          <button type="button" onclick="goToStep(2)"
            class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
            <i class="bi bi-arrow-left"></i> Back
          </button>
          <button type="button" onclick="goToStep(4)"
            class="inline-flex items-center gap-2 rounded-xl bg-navy px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-blue-950">
            Review &amp; Confirm <i class="bi bi-arrow-right"></i>
          </button>
        </div>
      </section>

      <!-- STEP 4: REVIEW & SUBMIT -->
      <section data-step-panel="4" class="step-panel center-card hidden p-5 sm:p-7">
        <div class="mb-6 flex items-center justify-between border-b border-slate-100 pb-4">
          <div>
            <h3 class="text-base font-extrabold text-navy">Step 4: Review &amp; Confirm Admission</h3>
            <p class="mt-0.5 text-xs text-slate-400">Verify all entered details before completing the student registration.</p>
          </div>
          <span class="rounded-lg bg-gold/25 px-2.5 py-1 text-[11px] font-bold text-navy">Final Check</span>
        </div>

        <div class="space-y-4">
          <!-- Review Block 1 -->
          <div class="rounded-xl border border-slate-200 p-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
              <h4 class="text-xs font-extrabold uppercase tracking-wider text-navy">1. Student &amp; Guardian</h4>
              <button type="button" onclick="goToStep(1)" class="text-[11px] font-bold text-blue-700 hover:underline">Edit</button>
            </div>
            <dl class="mt-3 grid grid-cols-2 gap-3 text-xs sm:grid-cols-3">
              <div><dt class="text-slate-400">Student Name</dt><dd id="revName" class="mt-0.5 font-bold text-navy">—</dd></div>
              <div><dt class="text-slate-400">Mobile</dt><dd id="revPhone" class="mt-0.5 font-semibold text-slate-700">—</dd></div>
              <div><dt class="text-slate-400">Guardian</dt><dd id="revGuardian" class="mt-0.5 font-semibold text-slate-700">—</dd></div>
              <div><dt class="text-slate-400">Date of Birth</dt><dd id="revDob" class="mt-0.5 font-semibold text-slate-700">—</dd></div>
              <div><dt class="text-slate-400">Gender</dt><dd id="revGender" class="mt-0.5 font-semibold text-slate-700">—</dd></div>
              <div><dt class="text-slate-400">City</dt><dd id="revCity" class="mt-0.5 font-semibold text-slate-700">—</dd></div>
            </dl>
          </div>

          <!-- Review Block 2 -->
          <div class="rounded-xl border border-slate-200 p-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
              <h4 class="text-xs font-extrabold uppercase tracking-wider text-navy">2. Course &amp; Batch</h4>
              <button type="button" onclick="goToStep(2)" class="text-[11px] font-bold text-blue-700 hover:underline">Edit</button>
            </div>
            <dl class="mt-3 grid grid-cols-2 gap-3 text-xs sm:grid-cols-3">
              <div><dt class="text-slate-400">Selected Course</dt><dd id="revCourse" class="mt-0.5 font-bold text-navy">—</dd></div>
              <div><dt class="text-slate-400">Learning Mode</dt><dd id="revMode" class="mt-0.5 font-semibold text-slate-700">—</dd></div>
              <div><dt class="text-slate-400">Current Class</dt><dd id="revClass" class="mt-0.5 font-semibold text-slate-700">—</dd></div>
              <div class="sm:col-span-2"><dt class="text-slate-400">Preferred Batch</dt><dd id="revBatch" class="mt-0.5 font-semibold text-slate-700">—</dd></div>
              <div><dt class="text-slate-400">Admission Date</dt><dd id="revAdmissionDate" class="mt-0.5 font-semibold text-slate-700">—</dd></div>
            </dl>
          </div>

          <!-- Review Block 3 -->
          <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
            <div class="flex items-center justify-between border-b border-slate-200/80 pb-2.5">
              <h4 class="text-xs font-extrabold uppercase tracking-wider text-navy">3. Fee &amp; Payment Summary</h4>
              <button type="button" onclick="goToStep(3)" class="text-[11px] font-bold text-blue-700 hover:underline">Edit</button>
            </div>
            <dl class="mt-3 grid grid-cols-2 gap-3 text-xs sm:grid-cols-4">
              <div><dt class="text-slate-400">Net Payable</dt><dd id="revNetPayable" class="mt-0.5 font-extrabold text-navy">—</dd></div>
              <div><dt class="text-slate-400">Paying Now</dt><dd id="revPayingNow" class="mt-0.5 font-extrabold text-emerald-600">—</dd></div>
              <div><dt class="text-slate-400">Balance Due</dt><dd id="revBalance" class="mt-0.5 font-extrabold text-rose-600">—</dd></div>
              <div><dt class="text-slate-400">Payment Mode</dt><dd id="revPayMode" class="mt-0.5 font-bold text-slate-700">—</dd></div>
            </dl>
          </div>

          <!-- Declaration -->
          <div class="rounded-xl border border-amber-200 bg-amber-50/60 p-4">
            <label class="flex cursor-pointer items-start gap-2.5 text-xs text-slate-700">
              <input type="checkbox" name="declaration" value="1" required
                @checked($errors->any() ? old('declaration') : true)
                class="mt-0.5 rounded border-slate-300 text-navy">
              <span>
                I confirm that all student details, guardian contact, and fee payment particulars have been verified by the center counselor as per Medivance Education admission guidelines.
              </span>
            </label>
          </div>
        </div>

        <div class="mt-7 flex items-center justify-between border-t border-slate-100 pt-5">
          <button type="button" onclick="goToStep(3)"
            class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
            <i class="bi bi-arrow-left"></i> Back
          </button>
          <button type="submit"
            class="inline-flex items-center gap-2 rounded-xl bg-gold px-6 py-3 text-xs font-extrabold uppercase tracking-wide text-navy shadow-sm transition hover:bg-yellow-400">
            <i class="bi bi-check-circle-fill text-sm"></i> {{ $isAdmission ? 'Complete Admission' : 'Complete Student Registration' }}
          </button>
        </div>
      </section>
    </form>

    <!-- Sticky Live Fee & Admission Summary Sidebar -->
    <aside class="xl:col-span-4">
      <div class="center-card sticky top-[96px] p-5 sm:p-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
          <div>
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Live Admission Summary</p>
            <h3 id="sumStudentName" class="mt-1 text-base font-extrabold text-navy">New Student</h3>
          </div>
          <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gold/20 text-navy">
            <i class="bi bi-calculator-fill"></i>
          </span>
        </div>

        <div class="mt-4 space-y-2.5 text-xs">
          <div class="flex justify-between">
            <span class="text-slate-500">Selected Course</span>
            <span id="sumCourse" class="font-bold text-navy">NEET Target</span>
          </div>
          <div class="flex justify-between">
            <span class="text-slate-500">Learning Mode</span>
            <span id="sumMode" class="font-semibold text-slate-700">Offline Classroom</span>
          </div>
          <div class="flex justify-between">
            <span class="text-slate-500">Payment Plan</span>
            <span id="sumPlan" class="font-semibold text-slate-700">Full Payment</span>
          </div>
        </div>

        <div class="mt-5 space-y-2.5 border-t border-dashed border-slate-200 pt-4 text-xs">
          <div class="flex justify-between">
            <span class="text-slate-500">Course Fee</span>
            <span id="sumCourseFee" class="font-semibold text-slate-800">₹65,000</span>
          </div>
          <div class="flex justify-between">
            <span class="text-slate-500">Admission Registration Fee</span>
            <span id="sumAdmFee" class="font-semibold text-slate-800">₹5,000</span>
          </div>
          <div class="flex justify-between">
            <span class="text-slate-500">Scholarship Discount</span>
            <span id="sumDiscount" class="font-semibold text-emerald-600">-₹0</span>
          </div>
          <div class="flex justify-between border-t border-slate-100 pt-2.5 text-sm font-extrabold text-navy">
            <span>Net Total Fee</span>
            <span id="sumTotal">₹70,000</span>
          </div>
        </div>

        <div class="mt-4 rounded-xl bg-slate-50 p-3.5 text-xs">
          <div class="flex justify-between">
            <span class="font-medium text-slate-600">Paying Now</span>
            <span id="sumPayingNow" class="font-extrabold text-emerald-600">₹35,000</span>
          </div>
          <div class="mt-2 flex justify-between">
            <span class="font-medium text-slate-600">Remaining Balance</span>
            <span id="sumBalance" class="font-extrabold text-rose-600">₹35,000</span>
          </div>
        </div>

        <div class="mt-5 rounded-xl border border-blue-100 bg-blue-50/70 p-3.5 text-[11px] text-blue-900">
          <p class="font-bold"><i class="bi bi-info-circle-fill mr-1"></i> Counselor Note</p>
          <p class="mt-1 text-blue-800/80">
            {{ $isAdmission ? 'The selected student record is reused. Course and payment details will be saved on a new invoice.' : 'Student details and uploaded documents are saved securely for this center.' }}
          </p>
        </div>
      </div>
    </aside>
  </div>

  <!-- Admission Success & Receipt Modal -->
  <div id="regSuccessModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-[1px]">
    <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">
      <div class="text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
          <i class="bi bi-check-lg text-3xl"></i>
        </div>
        <h3 class="mt-3 text-lg font-extrabold text-navy">Admission Registered</h3>
        <p class="mt-1 text-xs text-slate-500">
          Student ID: <strong class="text-navy">{{ $registeredStudent?->student_code ?? '—' }}</strong>
          · Invoice: <strong class="text-navy">{{ $registeredInvoice?->invoice_number ?? '—' }}</strong>
        </p>
      </div>

      <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4 text-xs">
        <div class="flex justify-between py-1"><span class="text-slate-500">Student Name</span><strong class="text-navy">{{ $registeredStudent?->student_name ?? '—' }}</strong></div>
        <div class="flex justify-between py-1"><span class="text-slate-500">Course &amp; Mode</span><strong class="text-navy">{{ $registeredInvoice ? $registeredInvoice->course_name . ' (' . $registeredInvoice->learning_mode . ')' : '—' }}</strong></div>
        <div class="flex justify-between py-1"><span class="text-slate-500">Paid Today (Admission + Fee)</span><strong class="text-emerald-600">{{ $registeredInvoice ? '₹' . number_format($registeredInvoice->paid_amount) : '—' }}</strong></div>
        <div class="flex justify-between py-1"><span class="text-slate-500">Balance Due</span><strong class="text-rose-600">{{ $registeredInvoice ? '₹' . number_format($registeredInvoice->balance_amount) : '—' }}</strong></div>
      </div>

      @if (session('generated_student_password'))
        <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-xs text-amber-950">
          <strong class="block text-sm">Student account sign-in</strong>
          <div class="mt-2">Mobile: <strong>{{ $registeredStudent?->student_phone }}</strong></div>
          <div>Password: <strong>{{ session('generated_student_password') }}</strong></div>
          <p class="mb-0 mt-2">Share this temporary password with the student. It is shown only once.</p>
        </div>
      @endif

      <div class="mt-5 flex flex-wrap justify-end gap-2">
        <button type="button" onclick="closeSuccessModal()"
          class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
          Close
        </button>
        <a href="{{ route('center.reports') }}"
          class="rounded-xl bg-navy px-4 py-2 text-xs font-bold text-white hover:bg-blue-950">
          View Datewise Report
        </a>
        @if ($registeredInvoice)
          <a href="{{ route('center.invoices.show', $registeredInvoice) }}"
            class="rounded-xl bg-gold px-4 py-2 text-xs font-bold text-navy hover:bg-yellow-400">
            <i class="bi bi-eye mr-1"></i> View Invoice PDF
          </a>
        @endif
        @if ($registeredReceipt)
          <a href="{{ route('center.receipts.show', $registeredReceipt) }}" target="_blank" rel="noopener"
            class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-700">
            <i class="bi bi-receipt mr-1"></i> View Payment Receipt
          </a>
        @endif
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  let currentStep = 1;

  function formatINR(num) {
    return '₹' + Number(num || 0).toLocaleString('en-IN');
  }

  function goToStep(step, validateForward = true) {
    if (validateForward && step > currentStep) {
      for (let validationStep = currentStep; validationStep < step; validationStep++) {
        const panel = document.querySelector(`[data-step-panel="${validationStep}"]`);
        const invalidField = panel.querySelector(':invalid');
        if (invalidField) {
          goToStep(validationStep, false);
          invalidField.reportValidity();
          return;
        }
      }
    }

    currentStep = step;
    document.querySelectorAll('[data-step-panel]').forEach(panel => {
      panel.classList.toggle('hidden', Number(panel.dataset.stepPanel) !== step);
    });

    document.querySelectorAll('[data-step-btn]').forEach(btn => {
      const s = Number(btn.dataset.stepBtn);
      const circle = btn.querySelector('[data-step-circle]');
      btn.classList.remove('border-navy', 'bg-navy/5', 'border-emerald-200', 'bg-emerald-50/50', 'border-slate-200', 'bg-white');
      circle.classList.remove('bg-navy', 'text-gold', 'bg-emerald-600', 'text-white', 'bg-slate-100', 'text-slate-500');

      if (s === step) {
        btn.classList.add('border-navy', 'bg-navy/5');
        circle.classList.add('bg-navy', 'text-gold');
        circle.innerHTML = s;
      } else if (s < step) {
        btn.classList.add('border-emerald-200', 'bg-emerald-50/50');
        circle.classList.add('bg-emerald-600', 'text-white');
        circle.innerHTML = '<i class="bi bi-check-lg"></i>';
      } else {
        btn.classList.add('border-slate-200', 'bg-white');
        circle.classList.add('bg-slate-100', 'text-slate-500');
        circle.innerHTML = s;
      }
    });

    document.getElementById('stepProgressBadge').textContent = `Step ${step} of 4`;
    document.getElementById('wizardProgressBar').style.width = `${step * 25}%`;
    syncSummary();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function previewStudentPhoto(input) {
    if (!input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = e => {
      document.getElementById('photoPreviewBox').innerHTML =
        `<img src="${e.target.result}" class="h-full w-full object-cover" alt="Student photo">`;
    };
    reader.readAsDataURL(input.files[0]);
  }

  function syncWhatsAppIfChecked() {
    const check = document.getElementById('sameAsPhone');
    const phone = document.getElementById('regPhone');
    const wa = document.getElementById('regWhatsapp');
    if (check.checked) wa.value = phone.value;
  }

  function updateDocLabel(input, labelId) {
    if (input.files && input.files[0]) {
      const el = document.getElementById(labelId);
      el.textContent = input.files[0].name;
      el.classList.remove('text-slate-400');
      el.classList.add('text-emerald-700', 'font-semibold');
    }
  }

  function updateModeAndCourses(preserveAdmissionFee = false) {
    const mode = document.querySelector('input[name="learning_mode"]:checked')?.value || 'Offline Classroom';
    const isOnline = mode === 'Online Live';
    const supportKey = isOnline ? 'supportsOnline' : 'supportsOffline';
    const courseRadios = [...document.querySelectorAll('input[name="selected_course"]')];

    courseRadios.forEach(radio => {
      const available = radio.dataset[supportKey] === 'true';
      radio.disabled = !available;
      radio.closest('.course-pick').style.display = available ? '' : 'none';
    });

    const batchSelect = document.getElementById('regBatch');
    const batchOptions = [...batchSelect.querySelectorAll('option[data-mode]')];
    batchOptions.forEach(option => {
      const available = option.dataset.mode === 'Both'
        || (isOnline && option.dataset.mode === 'Online')
        || (!isOnline && option.dataset.mode === 'Offline');
      option.disabled = !available;
      option.hidden = !available;
    });
    if (batchSelect.selectedOptions[0]?.disabled) {
      batchSelect.value = '';
    }

    if (!courseRadios.some(radio => radio.checked && !radio.disabled)) {
      const firstAvailable = courseRadios.find(radio => !radio.disabled);
      if (firstAvailable) firstAvailable.checked = true;
    }

    const selectedCourse = courseRadios.find(radio => radio.checked && !radio.disabled);
    if (!preserveAdmissionFee) {
      document.getElementById('regAdmissionFee').value = selectedCourse?.dataset.admissionFee || 0;
    }
    document.querySelectorAll('.course-price-tag').forEach(tag => {
      const fee = isOnline ? tag.dataset.onlineFee : tag.dataset.offlineFee;
      tag.textContent = fee === '' ? '—' : formatINR(fee);
    });
    syncSummary();
  }

  function handlePaymentPlanChange() {
    const payingNow = document.getElementById('regPayingNow');
    if (document.getElementById('regPayPlan').value === 'Partial Payment' && payingNow.readOnly) {
      payingNow.value = '';
    }
    syncSummary();
  }

  function syncSummary() {
    const fieldValue = (id, fallback = '—') => document.getElementById(id)?.value?.trim() || fallback;
    const selectedStudent = document.getElementById('studentSelect')?.selectedOptions[0];
    const name = fieldValue('regName', selectedStudent?.dataset.name || 'New Student');
    const phone = fieldValue('regPhone', selectedStudent?.dataset.phone || 'Not entered');
    const guardian = fieldValue('regGuardian', @js($isAdmission ? 'Existing student record' : 'Not entered'));
    const dob = fieldValue('regDob', @js($isAdmission ? 'On file' : '—'));
    const gender = fieldValue('regGender');
    const city = fieldValue('regCity');

    const mode = document.querySelector('input[name="learning_mode"]:checked')?.value || 'Offline Classroom';
    const isOnline = mode === 'Online Live';
    const courseRadio = document.querySelector('input[name="selected_course"]:checked');
    const courseName = courseRadio ? courseRadio.dataset.courseName : 'No course selected';
    const courseFee = courseRadio ? Number(isOnline ? courseRadio.dataset.onlineFee : courseRadio.dataset.offlineFee) : 0;

    const admFee = Number(document.getElementById('regAdmissionFee').value || 0);
    const discount = Number(document.getElementById('regDiscount').value || 0);
    const netTotal = Math.max(0, courseFee + admFee - discount);
    const payPlan = document.getElementById('regPayPlan').value;
    const payingNowInput = document.getElementById('regPayingNow');
    payingNowInput.readOnly = payPlan === 'Full Payment';
    payingNowInput.min = payPlan === 'Full Payment' ? 0 : 1;
    payingNowInput.max = netTotal;
    payingNowInput.classList.toggle('cursor-not-allowed', payingNowInput.readOnly);
    payingNowInput.classList.toggle('bg-slate-50', payingNowInput.readOnly);
    if (payingNowInput.readOnly) {
      payingNowInput.value = netTotal;
    }
    const payingNow = Math.max(0, Number(payingNowInput.value || 0));
    const balance = Math.max(0, netTotal - payingNow);

    const payMode = document.querySelector('input[name="payment_mode"]:checked')?.value || 'UPI / QR';

    document.getElementById('sumStudentName').textContent = name;
    document.getElementById('sumCourse').textContent = courseName;
    document.getElementById('sumMode').textContent = mode;
    document.getElementById('sumPlan').textContent = payPlan;
    document.getElementById('sumCourseFee').textContent = formatINR(courseFee);
    document.getElementById('sumAdmFee').textContent = formatINR(admFee);
    document.getElementById('sumDiscount').textContent = '-' + formatINR(discount);
    document.getElementById('sumTotal').textContent = formatINR(netTotal);
    document.getElementById('sumPayingNow').textContent = formatINR(payingNow);
    document.getElementById('sumBalance').textContent = formatINR(balance);

    // Step 4 Review Bindings
    document.getElementById('revName').textContent = name;
    document.getElementById('revPhone').textContent = phone;
    document.getElementById('revGuardian').textContent = guardian;
    document.getElementById('revDob').textContent = dob;
    document.getElementById('revGender').textContent = gender;
    document.getElementById('revCity').textContent = city;
    document.getElementById('revCourse').textContent = courseName;
    document.getElementById('revMode').textContent = mode;
    document.getElementById('revClass').textContent = document.getElementById('regClass').value;
    document.getElementById('revBatch').textContent = document.getElementById('regBatch').selectedOptions[0]?.textContent.trim() || 'Select a batch';
    document.getElementById('revAdmissionDate').textContent = document.getElementById('regAdmissionDate').value;
    document.getElementById('revNetPayable').textContent = formatINR(netTotal);
    document.getElementById('revPayingNow').textContent = formatINR(payingNow);
    document.getElementById('revBalance').textContent = formatINR(balance);
    document.getElementById('revPayMode').textContent = payMode;
  }

  function closeSuccessModal() {
    const modal = document.getElementById('regSuccessModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  // Pre-select course from query string if coming from Course List
  (function initFromQuery() {
    const params = new URLSearchParams(window.location.search);
    const courseParam = params.get('course');
    if (courseParam) {
      const radio = [...document.querySelectorAll('input[name="selected_course"]')]
        .find(r => r.dataset.courseName.toLowerCase() === courseParam.toLowerCase());
      if (radio) radio.checked = true;
    }
    updateModeAndCourses(@json(old('admission_fee') !== null));
  })();

  @if ($errors->any())
    @if ($isAdmission)
    const stepFields = {
      1: ['student_id'],
      2: ['current_class', 'education_board', 'last_exam_marks', 'school_name', 'admission_date', 'learning_mode', 'selected_course', 'batch_id', 'discount_amount'],
      3: ['admission_fee', 'payment_plan', 'paying_now', 'payment_mode', 'transaction_reference', 'payment_remarks'],
      4: ['declaration']
    };
    @else
    const stepFields = {
      1: ['student_name', 'date_of_birth', 'gender', 'student_phone', 'whatsapp_phone', 'email', 'student_identifier', 'guardian_name', 'guardian_phone', 'guardian_relationship', 'street_address', 'city', 'district_state', 'pin_code'],
      2: ['current_class', 'education_board', 'last_exam_marks', 'school_name', 'admission_date', 'learning_mode', 'selected_course', 'batch_id', 'discount_amount'],
      3: ['student_photo', 'aadhaar_document', 'marksheet_document', 'signature_document', 'admission_fee', 'payment_plan', 'paying_now', 'payment_mode', 'transaction_reference', 'payment_remarks'],
      4: ['declaration']
    };
    @endif
    const errorFields = @json($errors->keys());
    const errorStep = Object.keys(stepFields).find(step => errorFields.some(field => stepFields[step].includes(field)));
    if (errorStep) goToStep(Number(errorStep), false);
  @endif

  @if ($registeredStudent)
    const successModal = document.getElementById('regSuccessModal');
    successModal.classList.remove('hidden');
    successModal.classList.add('flex');
  @endif
</script>
@endpush
