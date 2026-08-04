<a
    href="{{ route('applicant.seminars.index') }}"
    class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold
        {{ request()->routeIs('applicant.seminars.*')
            ? 'bg-brand-600 text-white'
            : 'text-slate-600 hover:bg-slate-100' }}"
>
    <i data-lucide="presentation" class="size-5"></i>
    My Seminars
</a>
