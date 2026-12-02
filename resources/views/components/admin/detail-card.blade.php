@props(['title', 'icon'])

<section {{ $attributes->class(['min-w-0 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6']) }}>
    <h2 class="flex items-center gap-3 font-display text-lg font-extrabold text-slate-900">
        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-700">
            <i data-lucide="{{ $icon }}" class="size-5" aria-hidden="true"></i>
        </span>
        {{ $title }}
    </h2>
    <div class="mt-5">{{ $slot }}</div>
</section>
