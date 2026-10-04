@props([
    'eyebrow' => 'Explore Opportunities',
    'title',
    'description',
])

<section class="relative overflow-hidden bg-gradient-to-br from-navy-950 via-[#082252] to-[#2a0d72] py-20 text-white">
    <div class="absolute -left-20 bottom-0 size-72 rounded-full bg-blue-500/15 blur-3xl"></div>
    <div class="absolute -right-20 top-0 size-96 rounded-full bg-fuchsia-500/15 blur-3xl"></div>
<div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 28px 28px;"></div>
    <div class="relative mx-auto max-w-7xl px-5 lg:px-8">
        <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-cyan-300">
            {{ $eyebrow }}
        </span>

        <h1 class="mt-4 max-w-4xl font-display text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
            {{ $title }}
        </h1>

        <p class="mt-5 max-w-2xl text-base leading-8 text-slate-300 sm:text-lg">
            {{ $description }}
        </p>
    </div>
</section>
