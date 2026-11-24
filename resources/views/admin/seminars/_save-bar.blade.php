<div class="sticky bottom-3 z-20 mt-7 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white/95 p-4 shadow-lg backdrop-blur sm:px-6">
    <p class="text-xs leading-5 text-slate-500">Review the speaker names, schedule, and status before saving.</p>
    <div class="flex w-full items-center gap-3 sm:w-auto">
        <a href="{{ $seminar->exists ? route('admin.seminars.show', $seminar) : route('admin.seminars.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-xl border border-slate-200 px-5 text-sm font-bold text-slate-600">Cancel</a>
        <button type="submit" class="inline-flex min-h-12 flex-1 items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 text-sm font-bold text-white hover:bg-brand-700 sm:flex-none"><i data-lucide="save" class="size-4"></i>{{ $seminar->exists ? 'Save Changes' : 'Create Seminar' }}</button>
    </div>
</div>
