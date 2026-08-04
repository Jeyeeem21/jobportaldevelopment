@props([
    'eyebrow',
    'title',
    'description',
    'icon' => 'book-open-text',
])

<section class="relative overflow-hidden bg-gradient-to-br from-navy-950 via-[#082252] to-[#35107e] py-20 text-white">
    <div class="absolute -left-20 bottom-0 size-80 rounded-full bg-blue-500/15 blur-3xl"></div>
    <div class="absolute -right-20 top-0 size-96 rounded-full bg-fuchsia-500/20 blur-3xl"></div>

    <div
        class="absolute inset-0 opacity-10"
        style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 28px 28px;"
    ></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-5 lg:grid-cols-[1fr_auto] lg:px-8">
        <div>
            <a
                href="{{ route('resources.index') }}"
                class="mb-8 inline-flex items-center gap-2 text-sm font-bold text-slate-300 transition hover:text-white"
            >
                <i data-lucide="arrow-left" class="size-4"></i>
                Career Resources
            </a>

            <span class="block text-xs font-extrabold uppercase tracking-[0.2em] text-cyan-300">
                {{ $eyebrow }}
            </span>

            <h1 class="mt-4 max-w-4xl font-display text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                {{ $title }}
            </h1>

            <p class="mt-5 max-w-2xl text-base leading-8 text-slate-300 sm:text-lg">
                {{ $description }}
            </p>
        </div>

        <div class="hidden lg:block">
            <div class="grid size-44 place-items-center rounded-[2.5rem] border border-white/15 bg-white/10 shadow-2xl shadow-black/20 backdrop-blur">
                <i data-lucide="{{ $icon }}" class="size-20 text-brand-300"></i>
            </div>
        </div>
    </div>
</section>
