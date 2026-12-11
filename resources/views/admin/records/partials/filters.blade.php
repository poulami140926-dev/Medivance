<form method="GET" action="{{ route($filterRoute) }}" class="panel mb-5 flex flex-col gap-3 p-4 sm:flex-row sm:items-end">
  <div class="flex-1 sm:max-w-sm">
    <label for="recordCenterFilter" class="mb-1.5 block text-[11px] font-semibold text-slate-500">Filter by Study Center</label>
    <select id="recordCenterFilter" name="center_id" class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs outline-none focus:border-navy">
      <option value="">All Centers</option>
      @foreach ($centers as $center)
        <option value="{{ $center->id }}" @selected((string) $centerId === (string) $center->id)>{{ $center->name }} ({{ $center->code }})</option>
      @endforeach
    </select>
  </div>
  @isset($search)
    <div class="flex-1 sm:max-w-sm">
      <label for="recordSearch" class="mb-1.5 block text-[11px] font-semibold text-slate-500">Search records</label>
      <input id="recordSearch" type="search" name="search" value="{{ $search }}" placeholder="Name, ID, course..." class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs outline-none focus:border-navy">
    </div>
  @endisset
  <div class="flex gap-2">
    <button type="submit" class="rounded-lg bg-navy px-4 py-2 text-xs font-bold text-white hover:bg-blue-950">Apply</button>
    <a href="{{ route($filterRoute) }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Clear</a>
  </div>
</form>
