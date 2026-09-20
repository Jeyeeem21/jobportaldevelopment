<form method="GET" class="mb-6 flex flex-wrap items-end gap-3 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
    <div class="flex min-w-[200px] flex-1 flex-col">
        <label class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-500">From</label>
        <input type="date" name="from" value="{{ request('from', $from->format('Y-m-d')) }}"
               class="min-h-12 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm ">
    </div>
    <div class="flex min-w-[200px] flex-1 flex-col">
        <label class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-500">To</label>
        <input type="date" name="to" value="{{ request('to', $to->format('Y-m-d')) }}"
               class="min-h-12 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm ">
    </div>
    <button type="submit" class="min-h-12 inline-flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 text-sm font-bold text-white hover:bg-slate-800">
        <i data-lucide="filter" class="size-4"></i>Apply Filter
    </button>
    <a href="{{ route('admin.reports.export.excel', ['report'=>$reportType ?? 'summary','from'=>request('from',$from->format('Y-m-d')),'to'=>request('to',$to->format('Y-m-d'))]) }}"
       class="min-h-12 inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 text-sm font-bold text-white hover:bg-emerald-700">
        <i data-lucide="sheet" class="size-4"></i>Export Excel
    </a>
    <a href="{{ route('admin.reports.export.pdf', ['report'=>$reportType ?? 'summary','from'=>request('from',$from->format('Y-m-d')),'to'=>request('to',$to->format('Y-m-d'))]) }}"
       class="min-h-12 inline-flex items-center justify-center gap-2 rounded-xl bg-rose-600 px-5 text-sm font-bold text-white hover:bg-rose-700">
        <i data-lucide="file-text" class="size-4"></i>Export PDF
    </a>
</form>