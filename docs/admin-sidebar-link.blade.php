<a
    href="{{ route('admin.seminars.index') }}"
    class="flex items-center gap-3 rounded-2xl px-4 py-3.5 text-sm font-semibold transition
        {{ request()->routeIs('admin.seminars.*')
            ? 'bg-gradient-to-r from-brand-600 to-fuchsia-600 text-white'
            : 'text-slate-300 hover:bg-white/10 hover:text-white' }}"
>
    <i data-lucide="presentation" class="size-5"></i>
    Online Seminars
</a>
