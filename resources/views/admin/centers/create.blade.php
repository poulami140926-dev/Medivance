@extends('layouts.admin')

@php($editing = $center->exists)

@section('title', ($editing ? 'Edit Center' : 'Add Center') . ' | Medivance Admin')
@section('breadcrumb', $editing ? 'EDIT CENTER' : 'ADD CENTER')
@section('page_title', $editing ? 'Edit Study Center' : 'Add New Study Center')

@section('content')
  <!-- Header Strip -->
  <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
      <span class="inline-flex items-center gap-1.5 rounded-full bg-navy/5 px-3 py-1 text-[11px] font-bold text-navy">
        <span class="h-1.5 w-1.5 rounded-full bg-gold"></span>
        Branch &amp; Franchise Onboarding
      </span>
      <h2 class="mt-2 text-2xl font-bold tracking-tight text-navy">
        {{ $editing ? 'Edit Study Center' : 'Add New Study Center' }}
      </h2>
      <p class="mt-1 text-xs text-slate-500">
        Create a study center profile with Contact Person (CP) details and Center Portal login credentials.
      </p>
    </div>

    <div class="flex flex-wrap items-center gap-2">
      <a href="{{ route('admin.centers.index') }}"
        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold text-navy hover:bg-slate-50">
        <i class="bi bi-arrow-left"></i> Back to Centers List
      </a>
    </div>
  </div>

  @if ($errors->any())
    <div role="alert" class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">
      <p class="font-bold">Please correct the following:</p>
      <ul class="mt-1 list-inside list-disc">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <!-- Form + Live Center Preview Grid -->
  <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
    <form id="addCenterForm" method="POST"
      action="{{ $editing ? route('admin.centers.update', $center) : route('admin.centers.store') }}"
      onsubmit="return checkPasswordMatch()" class="space-y-6 xl:col-span-8">
      @csrf
      @if ($editing)
        @method('PUT')
      @endif

      <!-- 1. CENTER INFORMATION -->
      <section class="panel p-5 sm:p-6">
        <div class="mb-5 flex items-center justify-between border-b border-slate-100 pb-4">
          <div class="flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-navy text-xs font-extrabold text-gold">01</span>
            <div>
              <h3 class="text-sm font-bold text-navy">Center Information</h3>
              <p class="text-[11px] text-slate-400">Official center name, contact email, and branch address</p>
            </div>
          </div>
          <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold text-blue-700">Branch Details</span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label for="centerName" class="mb-1.5 block text-xs font-semibold text-slate-700">
              Center Name <span class="text-red-500">*</span>
            </label>
            <input id="centerName" name="center_name" type="text" value="{{ old('center_name', $center->name) }}" required
              placeholder="e.g. Medivance Burdwan Center"
              oninput="syncCenterPreview()"
              class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white focus:ring-2 focus:ring-navy/10">
          </div>

          <div>
            <label for="centerCode" class="mb-1.5 block text-xs font-semibold text-slate-700">
              Center Code <span class="text-red-500">*</span>
            </label>
            <input id="centerCode" name="center_code" type="text" value="{{ old('center_code', $center->code) }}" required readonly
              oninput="syncCenterPreview()"
              class="w-full cursor-not-allowed rounded-lg border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm font-semibold uppercase text-navy outline-none">
            <p class="mt-1 text-[10px] text-slate-400">Generated automatically</p>
          </div>

          <div>
            <label for="centerEmail" class="mb-1.5 block text-xs font-semibold text-slate-700">
              Center Email Address <span class="text-red-500">*</span>
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <i class="bi bi-envelope text-xs"></i>
              </span>
              <input id="centerEmail" name="email" type="email" value="{{ old('email', $center->email) }}" required
                placeholder="center@medivanceedu.in"
                oninput="syncLoginEmail(); syncCenterPreview()"
                class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-3.5 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white focus:ring-2 focus:ring-navy/10">
            </div>
          </div>

          <div>
            <label for="centerPhone" class="mb-1.5 block text-xs font-semibold text-slate-700">
              Center Office Phone
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <i class="bi bi-telephone text-xs"></i>
              </span>
              <input id="centerPhone" name="center_phone" type="tel" value="{{ old('center_phone', $center->phone) }}" maxlength="12"
                placeholder="e.g. 9830011223"
                class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-3.5 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white focus:ring-2 focus:ring-navy/10">
            </div>
          </div>

          <div class="sm:col-span-2">
            <label for="centerAddress" class="mb-1.5 block text-xs font-semibold text-slate-700">
              Center Address <span class="text-red-500">*</span>
            </label>
            <textarea id="centerAddress" name="address" rows="2" required
              placeholder="Building / Floor, Street Name, Landmark"
              oninput="syncCpAddressIfChecked(); syncCenterPreview()"
              class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white focus:ring-2 focus:ring-navy/10">{{ old('address', $center->address) }}</textarea>
          </div>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
          <div>
            <label for="centerCity" class="mb-1.5 block text-xs font-semibold text-slate-700">City / Town <span class="text-red-500">*</span></label>
            <input id="centerCity" name="city" type="text" value="{{ old('city', $center->city) }}" required placeholder="e.g. Burdwan"
              oninput="syncCenterPreview()"
              class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white focus:ring-2 focus:ring-navy/10">
          </div>

          <div>
            <label for="centerState" class="mb-1.5 block text-xs font-semibold text-slate-700">State</label>
            <input id="centerState" name="state" type="text" value="{{ old('state', $center->state ?? 'West Bengal') }}"
              class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white focus:ring-2 focus:ring-navy/10">
          </div>

          <div>
            <label for="centerPin" class="mb-1.5 block text-xs font-semibold text-slate-700">PIN Code</label>
            <input id="centerPin" name="pin_code" type="text" value="{{ old('pin_code', $center->pin_code) }}" maxlength="6" placeholder="713101"
              class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white focus:ring-2 focus:ring-navy/10">
          </div>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label for="centerType" class="mb-1.5 block text-xs font-semibold text-slate-700">Center Type</label>
            <select id="centerType" name="center_type" onchange="syncCenterPreview()"
              class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white">
              <option @selected(old('center_type', $center->center_type ?? 'Franchise Study Center') === 'Franchise Study Center')>Franchise Study Center</option>
              <option @selected(old('center_type', $center->center_type) === 'Company Owned Branch')>Company Owned Branch</option>
              <option @selected(old('center_type', $center->center_type) === 'Regional Hub')>Regional Hub</option>
            </select>
          </div>

          <div>
            <label for="centerStatus" class="mb-1.5 block text-xs font-semibold text-slate-700">Status</label>
            <select id="centerStatus" name="status" onchange="syncCenterPreview()"
              class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white">
              <option value="Active" @selected(old('status', $center->status ?? 'Active') === 'Active')>Active</option>
              <option value="Pending Setup" @selected(old('status', $center->status) === 'Pending Setup')>Pending Setup</option>
              <option value="Inactive" @selected(old('status', $center->status) === 'Inactive')>Inactive</option>
            </select>
          </div>
        </div>
      </section>

      <!-- 2. CONTACT PERSON (CP) DETAILS -->
      <section class="panel p-5 sm:p-6">
        <div class="mb-5 flex items-center justify-between border-b border-slate-100 pb-4">
          <div class="flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-gold text-xs font-extrabold text-navy">02</span>
            <div>
              <h3 class="text-sm font-bold text-navy">Contact Person (CP) Details</h3>
              <p class="text-[11px] text-slate-400">Authorized center coordinator / franchise partner contact</p>
            </div>
          </div>
          <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold text-amber-700">CP Info</span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label for="cpName" class="mb-1.5 block text-xs font-semibold text-slate-700">
              CP Name (Contact Person) <span class="text-red-500">*</span>
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <i class="bi bi-person text-xs"></i>
              </span>
              <input id="cpName" name="cp_name" type="text" value="{{ old('cp_name', $center->contact_person_name) }}" required
                placeholder="e.g. Subhajit Chatterjee"
                oninput="syncCenterPreview()"
                class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-3.5 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white focus:ring-2 focus:ring-navy/10">
            </div>
          </div>

          <div>
            <label for="cpPhone" class="mb-1.5 block text-xs font-semibold text-slate-700">
              CP Phone Number <span class="text-red-500">*</span>
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <i class="bi bi-phone text-xs"></i>
              </span>
              <input id="cpPhone" name="cp_phone" type="tel" value="{{ old('cp_phone', $center->contact_person_phone) }}" required maxlength="10" pattern="[0-9]{10}"
                placeholder="10-digit mobile number"
                oninput="syncCenterPreview()"
                class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-3.5 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white focus:ring-2 focus:ring-navy/10">
            </div>
          </div>

          <div>
            <label for="cpEmail" class="mb-1.5 block text-xs font-semibold text-slate-700">
              CP Email Address
            </label>
            <input id="cpEmail" name="cp_email" type="email" value="{{ old('cp_email', $center->contact_person_email) }}"
              placeholder="cp.name@email.com"
              class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white focus:ring-2 focus:ring-navy/10">
          </div>

          <div>
            <label for="cpDesignation" class="mb-1.5 block text-xs font-semibold text-slate-700">
              CP Designation
            </label>
            <select id="cpDesignation" name="cp_designation"
              class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white">
              <option @selected(old('cp_designation', $center->contact_person_designation ?? 'Center Director') === 'Center Director')>Center Director</option>
              <option @selected(old('cp_designation', $center->contact_person_designation) === 'Center Manager')>Center Manager</option>
              <option @selected(old('cp_designation', $center->contact_person_designation) === 'Franchise Partner')>Franchise Partner</option>
              <option @selected(old('cp_designation', $center->contact_person_designation) === 'Academic Coordinator')>Academic Coordinator</option>
            </select>
          </div>

          <div class="sm:col-span-2">
            <div class="mb-1.5 flex items-center justify-between">
              <label for="cpAddress" class="text-xs font-semibold text-slate-700">
                CP Address <span class="text-red-500">*</span>
              </label>
              <label class="inline-flex cursor-pointer items-center gap-1.5 text-[11px] font-semibold text-navy">
                <input id="sameAsCenterAddr" type="checkbox" onchange="syncCpAddressIfChecked()"
                  class="h-3.5 w-3.5 rounded border-slate-300 text-navy focus:ring-navy">
                Same as Center Address
              </label>
            </div>
            <textarea id="cpAddress" name="cp_address" rows="2" required
              placeholder="Contact person residential or office address"
              class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white focus:ring-2 focus:ring-navy/10">{{ old('cp_address', $center->contact_person_address) }}</textarea>
          </div>
        </div>
      </section>

      <!-- 3. PORTAL LOGIN CREDENTIALS -->
      <section class="panel p-5 sm:p-6">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4">
          <div class="flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-600 text-xs font-extrabold text-white">03</span>
            <div>
              <h3 class="text-sm font-bold text-navy">Center Panel Login Credentials</h3>
              <p class="text-[11px] text-slate-400">Access account used by the center to sign in and manage admissions</p>
            </div>
          </div>

          <button type="button" onclick="generateStrongPassword()"
            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-[11px] font-bold text-navy hover:bg-slate-100">
            <i class="bi bi-magic"></i> Generate Password
          </button>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div class="sm:col-span-2">
            <div class="mb-1.5 flex items-center justify-between">
              <label for="loginEmail" class="text-xs font-semibold text-slate-700">
                Portal Login Email / Username <span class="text-red-500">*</span>
              </label>
              <label class="inline-flex cursor-pointer items-center gap-1.5 text-[11px] font-semibold text-navy">
                <input id="sameAsCenterEmail" type="checkbox"
                  @checked(old('login_email', $center->portalUser?->email) === old('email', $center->email))
                  onchange="syncLoginEmail()"
                  class="h-3.5 w-3.5 rounded border-slate-300 text-navy focus:ring-navy">
                Use Center Email
              </label>
            </div>
            <input id="loginEmail" name="login_email" type="email" value="{{ old('login_email', $center->portalUser?->email) }}" required
              placeholder="center.login@medivanceedu.in"
              class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white focus:ring-2 focus:ring-navy/10">
          </div>

          <div>
            <label for="centerPassword" class="mb-1.5 block text-xs font-semibold text-slate-700">
              Password <span class="text-red-500">*</span>
            </label>
            <div class="relative">
              <input id="centerPassword" name="password" type="password" {{ $editing ? '' : 'required' }} minlength="8"
                placeholder="{{ $editing ? 'Leave blank to keep current password' : 'Minimum 8 characters' }}"
                oninput="checkPasswordMatch()"
                class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2.5 pl-3.5 pr-10 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white focus:ring-2 focus:ring-navy/10">
              <button type="button" onclick="togglePassVisibility('centerPassword', this)"
                aria-label="Toggle password visibility"
                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-navy">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>

          <div>
            <label for="centerPasswordConfirm" class="mb-1.5 block text-xs font-semibold text-slate-700">
              Confirm Password <span class="text-red-500">*</span>
            </label>
            <div class="relative">
              <input id="centerPasswordConfirm" name="password_confirmation" type="password" {{ $editing ? '' : 'required' }} minlength="8"
                placeholder="{{ $editing ? 'Re-enter new password' : 'Re-enter password' }}"
                oninput="checkPasswordMatch()"
                class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2.5 pl-3.5 pr-10 text-sm text-slate-800 outline-none transition focus:border-navy focus:bg-white focus:ring-2 focus:ring-navy/10">
              <button type="button" onclick="togglePassVisibility('centerPasswordConfirm', this)"
                aria-label="Toggle confirm password visibility"
                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-navy">
                <i class="bi bi-eye"></i>
              </button>
            </div>
            <p id="passMatchHint" class="mt-1 hidden text-[11px] font-semibold"></p>
          </div>
        </div>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-5">
          <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-slate-600">
            <input type="hidden" name="portal_enabled" value="0">
            <input type="checkbox" name="portal_enabled" value="1"
              @checked(old('portal_enabled', $center->exists ? $center->is_portal_enabled : true))
              class="h-4 w-4 rounded border-slate-300 text-navy focus:ring-navy">
            Enable Center Panel login immediately after creation
          </label>

          <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.centers.index') }}"
              class="rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
              Cancel
            </a>
            <button type="submit"
              class="inline-flex items-center gap-2 rounded-lg bg-gold px-5 py-2.5 text-xs font-extrabold uppercase tracking-wide text-navy shadow-sm transition hover:bg-yellow-400">
              <i class="bi bi-building-add"></i> {{ $editing ? 'Update Study Center' : 'Create Study Center' }}
            </button>
          </div>
        </div>
      </section>
    </form>

    <!-- Live Preview Card -->
    <aside class="xl:col-span-4">
      <div class="panel sticky top-[92px] p-5 sm:p-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
          <div>
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Live Center Card Preview</p>
            <h3 id="prevCenterName" class="mt-1 text-base font-extrabold text-navy">New Study Center</h3>
          </div>
          <span id="prevStatusBadge" class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700">
            Active
          </span>
        </div>

        <div class="mt-4 space-y-3 text-xs">
          <div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2.5">
            <span class="text-slate-500">Center Code</span>
            <strong id="prevCenterCode" class="font-extrabold text-navy">{{ $center->code ?: 'Generated automatically' }}</strong>
          </div>
          <div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2.5">
            <span class="text-slate-500">Type</span>
            <strong id="prevCenterType" class="text-slate-700">Franchise Study Center</strong>
          </div>
          <div class="rounded-lg bg-slate-50 px-3 py-2.5">
            <span class="block text-[10px] font-semibold uppercase text-slate-400">Center Email</span>
            <p id="prevCenterEmail" class="mt-0.5 break-all font-semibold text-navy">center@medivanceedu.in</p>
          </div>
          <div class="rounded-lg bg-slate-50 px-3 py-2.5">
            <span class="block text-[10px] font-semibold uppercase text-slate-400">Center Location</span>
            <p id="prevCenterAddress" class="mt-0.5 text-slate-700">Address will appear here</p>
          </div>
        </div>

        <div class="mt-4 border-t border-dashed border-slate-200 pt-4 text-xs">
          <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Contact Person (CP)</p>
          <div class="mt-2 flex items-center gap-3 rounded-lg border border-slate-100 p-3">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-navy text-xs font-bold text-gold">
              CP
            </div>
            <div class="min-w-0">
              <p id="prevCpName" class="truncate font-bold text-navy">Not entered</p>
              <p id="prevCpPhone" class="text-[11px] text-slate-500">Phone: —</p>
            </div>
          </div>
        </div>

        <div class="mt-4 rounded-lg border border-blue-100 bg-blue-50/70 p-3.5 text-[11px] text-blue-900">
          <p class="font-bold"><i class="bi bi-shield-lock-fill mr-1"></i> UI Design Preview</p>
          <p class="mt-1 text-blue-800/80">
            Study center details are saved to the center directory.
          </p>
        </div>
      </div>
    </aside>
  </div>
@endsection

@push('scripts')
<script>
  function syncCpAddressIfChecked() {
    const check = document.getElementById('sameAsCenterAddr');
    const centerAddr = document.getElementById('centerAddress').value;
    const cpAddr = document.getElementById('cpAddress');
    if (check.checked) cpAddr.value = centerAddr;
  }

  function syncLoginEmail() {
    const check = document.getElementById('sameAsCenterEmail');
    const centerEmail = document.getElementById('centerEmail').value;
    const loginEmail = document.getElementById('loginEmail');
    if (check.checked) loginEmail.value = centerEmail;
  }

  function togglePassVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
      input.type = 'text';
      icon.className = 'bi bi-eye-slash';
    } else {
      input.type = 'password';
      icon.className = 'bi bi-eye';
    }
  }

  function generateStrongPassword() {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789@#';
    let pass = 'Med@';
    for (let i = 0; i < 8; i++) {
      pass += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    const p1 = document.getElementById('centerPassword');
    const p2 = document.getElementById('centerPasswordConfirm');
    p1.value = pass;
    p2.value = pass;
    p1.type = 'text';
    p2.type = 'text';
    checkPasswordMatch();
    toast('Generated password: ' + pass);
  }

  function checkPasswordMatch() {
    const p1 = document.getElementById('centerPassword').value;
    const p2 = document.getElementById('centerPasswordConfirm').value;
    const hint = document.getElementById('passMatchHint');

    if (!p2) {
      hint.classList.add('hidden');
      return true;
    }
    hint.classList.remove('hidden');
    if (p1 === p2) {
      hint.textContent = 'Passwords match';
      hint.className = 'mt-1 text-[11px] font-semibold text-emerald-600';
      return true;
    }
    hint.textContent = 'Passwords do not match';
    hint.className = 'mt-1 text-[11px] font-semibold text-red-600';
    return false;
  }

  function syncCenterPreview() {
    const name = document.getElementById('centerName').value.trim() || 'New Study Center';
    const code = document.getElementById('centerCode').value.trim().toUpperCase() || 'MED-WB-04';
    const email = document.getElementById('centerEmail').value.trim() || 'center@medivanceedu.in';
    const addr = document.getElementById('centerAddress').value.trim();
    const city = document.getElementById('centerCity').value.trim();
    const type = document.getElementById('centerType').value;
    const status = document.getElementById('centerStatus').value;
    const cpName = document.getElementById('cpName').value.trim() || 'Not entered';
    const cpPhone = document.getElementById('cpPhone').value.trim();

    document.getElementById('prevCenterName').textContent = name;
    document.getElementById('prevCenterCode').textContent = code;
    document.getElementById('prevCenterType').textContent = type;
    document.getElementById('prevCenterEmail').textContent = email;
    document.getElementById('prevCenterAddress').textContent = [addr, city].filter(Boolean).join(', ') || 'Address will appear here';
    document.getElementById('prevCpName').textContent = cpName;
    document.getElementById('prevCpPhone').textContent = cpPhone ? 'Phone: +91 ' + cpPhone : 'Phone: —';

    const badge = document.getElementById('prevStatusBadge');
    badge.textContent = status;
    badge.className = status === 'Active'
      ? 'rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700'
      : 'rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold text-amber-700';
  }

</script>
@endpush
