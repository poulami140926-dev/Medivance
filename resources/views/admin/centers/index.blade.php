@extends('layouts.admin')

@section('title', 'Centers List | Medivance Admin')
@section('breadcrumb', 'CENTERS')
@section('page_title', 'Study Centers Directory')

@section('content')
  @if (session('status'))
    <div role="status" class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">
      {{ session('status') }}
    </div>
  @endif

  <!-- Header Strip -->
  <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
      <span class="inline-flex items-center gap-1.5 rounded-full bg-navy/5 px-3 py-1 text-[11px] font-bold text-navy">
        <span class="h-1.5 w-1.5 rounded-full bg-gold"></span>
        Center Network
      </span>
      <h2 class="mt-2 text-2xl font-bold tracking-tight text-navy">Registered Study Centers</h2>
      <p class="mt-1 text-xs text-slate-500">
        Manage active branches, Contact Person (CP) records, and Center Panel access.
      </p>
    </div>

    <div class="flex flex-wrap items-center gap-2.5">
      <a href="{{ route('center.login') }}" target="_blank"
        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold text-navy hover:bg-slate-50">
        <i class="bi bi-box-arrow-up-right"></i> Center Login
      </a>
      <a href="{{ route('admin.centers.create') }}"
        class="inline-flex items-center gap-1.5 rounded-lg bg-gold px-4 py-2.5 text-xs font-bold text-navy shadow-sm hover:bg-yellow-400">
        <i class="bi bi-plus-lg"></i> Add New Center
      </a>
    </div>
  </div>

  <!-- KPI Summary Strip -->
  <section class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
    <div class="metric">
      <div class="flex items-center justify-between">
        <p class="text-xs font-medium text-slate-500">Total Study Centers</p>
        <span class="rounded-lg bg-blue-50 p-2 text-blue-700"><i class="bi bi-buildings-fill"></i></span>
      </div>
      <h3 class="mt-3 text-3xl font-bold text-navy">{{ $centers->count() }}</h3>
      <p class="mt-1.5 text-[11px] text-slate-400">Registered study centers</p>
    </div>

    <div class="metric">
      <div class="flex items-center justify-between">
        <p class="text-xs font-medium text-slate-500">Active Centers</p>
        <span class="rounded-lg bg-emerald-50 p-2 text-emerald-700"><i class="bi bi-check-circle-fill"></i></span>
      </div>
      <h3 class="mt-3 text-3xl font-bold text-navy">{{ $centers->where('status', 'Active')->count() }}</h3>
      <p class="mt-1.5 text-[11px] text-emerald-600">Portal login enabled</p>
    </div>

    <div class="metric">
      <div class="flex items-center justify-between">
        <p class="text-xs font-medium text-slate-500">Pending Setup</p>
        <span class="rounded-lg bg-amber-50 p-2 text-amber-700"><i class="bi bi-hourglass-split"></i></span>
      </div>
      <h3 class="mt-3 text-3xl font-bold text-navy">{{ $centers->where('status', 'Pending Setup')->count() }}</h3>
      <p class="mt-1.5 text-[11px] text-slate-400">Awaiting onboarding verification</p>
    </div>
  </section>

  <!-- Search & Status Filter -->
  <section class="panel mb-5 p-4 sm:p-5">
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
      <div class="flex flex-1 flex-wrap items-center gap-3">
        <div class="relative min-w-[220px] flex-1 sm:max-w-xs">
          <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
          <input id="centerListSearch" type="text" placeholder="Search center name, code, CP..."
            oninput="filterCentersList()"
            class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2 pl-9 pr-3 text-xs outline-none focus:border-navy focus:bg-white">
        </div>

        <select id="centerStatusFilter" onchange="filterCentersList()"
          class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs outline-none focus:border-navy">
          <option value="all">All Statuses</option>
          <option value="Active">Active</option>
          <option value="Pending Setup">Pending Setup</option>
          <option value="Inactive">Inactive</option>
        </select>
      </div>

      <span id="centersVisibleCount" class="text-xs font-semibold text-slate-400">Showing {{ $centers->count() }} centers</span>
    </div>
  </section>

  <!-- Registered Centers Table -->
  <section class="panel overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full min-w-[860px] text-left">
        <thead class="border-b border-slate-100 bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400">
          <tr>
            <th class="px-5 py-3.5">Center Name &amp; Code</th>
            <th class="px-4 py-3.5">Center Email &amp; Address</th>
            <th class="px-4 py-3.5">CP Name &amp; Phone</th>
            <th class="px-4 py-3.5">CP Address</th>
            <th class="px-4 py-3.5">Status</th>
            <th class="px-5 py-3.5 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-xs">
          @forelse ($centers as $center)
            <tr class="center-list-row hover:bg-slate-50"
              data-status="{{ $center->status }}"
              data-search="{{ strtolower($center->name . ' ' . $center->code . ' ' . $center->email . ' ' . $center->address . ' ' . $center->contact_person_name . ' ' . $center->contact_person_phone) }}">
              <td class="px-5 py-4">
                <p class="font-bold text-navy">{{ $center->name }}</p>
                <p class="mt-0.5 text-[10px] font-semibold text-slate-400">{{ $center->code }} · {{ $center->center_type }}</p>
              </td>
              <td class="px-4 py-4">
                <p class="font-medium text-slate-700">{{ $center->email }}</p>
                <p class="mt-0.5 text-[10px] text-slate-400">
                  {{ $center->address }}, {{ $center->city }}{{ $center->state ? ', ' . $center->state : '' }}{{ $center->pin_code ? ' · ' . $center->pin_code : '' }}
                </p>
              </td>
              <td class="px-4 py-4">
                <p class="font-semibold text-slate-800">{{ $center->contact_person_name }}</p>
                <p class="mt-0.5 text-[10px] text-slate-400">{{ $center->contact_person_phone }}</p>
              </td>
              <td class="px-4 py-4 text-slate-600">{{ $center->contact_person_address }}</td>
              <td class="px-4 py-4">
                <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $center->status === 'Active' ? 'bg-emerald-50 text-emerald-700' : ($center->status === 'Pending Setup' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600') }}">
                  {{ $center->status }}
                </span>
                <p class="mt-1 text-[10px] text-slate-400">{{ $center->is_portal_enabled ? 'Portal enabled' : 'Portal disabled' }}</p>
              </td>
              <td class="px-5 py-4 text-right">
                <div class="inline-flex items-center gap-1.5">
                  <a href="{{ route('center.login') }}" target="_blank"
                    class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-[11px] font-semibold text-navy hover:bg-navy hover:text-white">
                    Center Login
                  </a>
                  <a href="{{ route('admin.centers.edit', $center) }}"
                    class="rounded-lg bg-slate-100 px-2.5 py-1.5 text-[11px] font-semibold text-slate-700 hover:bg-slate-200">
                    Edit
                  </a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                No study centers have been added yet.
                <a href="{{ route('admin.centers.create') }}" class="font-semibold text-navy underline">Add the first center</a>.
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
  function filterCentersList() {
    const q = document.getElementById('centerListSearch').value.trim().toLowerCase();
    const status = document.getElementById('centerStatusFilter').value;
    let visible = 0;

    document.querySelectorAll('.center-list-row').forEach(row => {
      const okQ = !q || row.dataset.search.includes(q);
      const okStatus = status === 'all' || row.dataset.status === status;
      const show = okQ && okStatus;
      row.style.display = show ? '' : 'none';
      if (show) visible++;
    });

    document.getElementById('centersVisibleCount').textContent = `Showing ${visible} center${visible === 1 ? '' : 's'}`;
  }
</script>
@endpush
