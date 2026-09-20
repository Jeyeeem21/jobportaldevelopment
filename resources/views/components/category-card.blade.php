@props([
    'icon',
    'title',
    'jobs',
    'gradient' => 'from-blue-600 to-indigo-800',
    'button' => '#'
])

<a href="{{ $button }}" class="group relative min-h-52 overflow-hidden rounded-3xl bg-gradient-to-br {{ $gradient }} p-6 text-white shadow-xl shadow-slate-900/10 transition duration-300 hover:-translate-y-2">
    <div class="absolute -right-10 -top-10 size-32 rounded-full bg-white/10"></div>
    <div class="absolute -bottom-12 -left-10 size-28 rounded-full bg-black/10"></div>

    <span class="relative grid size-12 place-items-center rounded-full border border-white/30 bg-white/10 backdrop-blur">
        <i data-lucide="{{ $icon }}" class="size-6"></i>
    </span>

    <div class="relative mt-10">
        <h3 class="font-display text-xl font-bold">{{ $title }}</h3>
        <p class="mt-1 text-sm text-white/70">{{ $jobs }}</p>
        <span class="mt-4 inline-flex items-center gap-2 text-sm font-bold">
            View Jobs
            <i data-lucide="arrow-right" class="size-4 transition group-hover:translate-x-1"></i>
        </span>
    </div>
</a>
