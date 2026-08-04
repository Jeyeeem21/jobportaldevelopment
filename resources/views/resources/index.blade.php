@extends('layouts.public')

@section('title', 'Career Resources — OSY_SkiMat')
@section('meta_description', 'Career guides, resume advice, interview preparation, and job search resources.')

@section('content')

<section class="relative overflow-hidden bg-gradient-to-br from-navy-950 via-[#082252] to-[#35107e] py-20 text-white">
    <div class="absolute -left-24 bottom-0 size-80 rounded-full bg-blue-500/15 blur-3xl"></div>
    <div class="absolute -right-20 top-0 size-96 rounded-full bg-fuchsia-500/20 blur-3xl"></div>
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 28px 28px;"></div>
    <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-5 lg:grid-cols-[1fr_400px] lg:px-8">
        
        <div>
            <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-cyan-300">
                Career Development
            </span>

            <h1 class="mt-4 max-w-4xl font-display text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                Resources for every step of your career journey.
            </h1>

            <p class="mt-5 max-w-2xl text-base leading-8 text-slate-300 sm:text-lg">
                Access practical guides that can help you build a better resume, prepare for interviews, and make informed career decisions.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a
                    href="{{ route('resources.resume-guide') }}"
                    class="inline-flex min-h-13 items-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-6 text-sm font-extrabold text-white shadow-xl shadow-brand-900/30"
                >
                    Resume Guide
                    <i data-lucide="arrow-right" class="size-4"></i>
                </a>

                <a
                    href="{{ route('resources.interview-tips') }}"
                    class="inline-flex min-h-13 items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-6 text-sm font-extrabold text-white backdrop-blur"
                >
                    Interview Tips
                    <i data-lucide="messages-square" class="size-4"></i>
                </a>
            </div>
        </div>

        <div class="relative hidden lg:block">
            <div class="rounded-[2.5rem] border border-white/15 bg-white/10 p-8 shadow-2xl shadow-black/20 backdrop-blur">
                <div class="grid gap-4">
                    @foreach ([
                        ['file-user', 'Resume Preparation', 'Build a stronger professional profile.'],
                        ['messages-square', 'Interview Confidence', 'Prepare clear and effective answers.'],
                        ['trending-up', 'Career Growth', 'Plan your next professional milestone.'],
                    ] as $item)
                        <div class="flex items-center gap-4 rounded-2xl bg-white/10 p-4">
                            <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-brand-500 to-fuchsia-600">
                                <i data-lucide="{{ $item[0] }}" class="size-5"></i>
                            </span>

                            <div>
                                <strong class="block text-sm">{{ $item[1] }}</strong>
                                <small class="mt-1 block text-xs text-slate-300">{{ $item[2] }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-20">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-brand-600">
                Recommended Guides
            </span>

            <h2 class="mt-3 font-display text-4xl font-extrabold tracking-tight text-slate-900">
                Start with these resources
            </h2>

            <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-500">
                Practical advice designed to help you improve your job search and professional presentation.
            </p>
        </div>

        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            @foreach ($featuredResources as $resource)
                <article class="group relative overflow-hidden rounded-3xl bg-gradient-to-br {{ $resource['gradient'] }} p-7 text-white shadow-xl shadow-slate-900/15 transition duration-300 hover:-translate-y-2">
                    <div class="absolute -right-12 -top-12 size-40 rounded-full bg-white/10"></div>
                    <div class="absolute -bottom-16 -left-10 size-36 rounded-full bg-black/10"></div>

                    <div class="relative flex h-full flex-col">
                        <div class="flex items-start justify-between">
                            <span class="grid size-14 place-items-center rounded-2xl border border-white/20 bg-white/10 backdrop-blur">
                                <i data-lucide="{{ $resource['icon'] }}" class="size-7"></i>
                            </span>

                            <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-bold">
                                {{ $resource['category'] }}
                            </span>
                        </div>

                        <h3 class="mt-8 font-display text-2xl font-extrabold">
                            {{ $resource['title'] }}
                        </h3>

                        <p class="mt-3 flex-1 text-sm leading-7 text-white/80">
                            {{ $resource['description'] }}
                        </p>

                        <div class="mt-7 flex items-center justify-between">
                            <span class="flex items-center gap-2 text-xs text-white/70">
                                <i data-lucide="clock-3" class="size-4"></i>
                                {{ $resource['reading_time'] }}
                            </span>

                            <a
                                href="{{ route($resource['route']) }}"
                                class="inline-flex items-center gap-2 text-sm font-extrabold"
                            >
                                Read Guide
                                <i data-lucide="arrow-right" class="size-4 transition group-hover:translate-x-1"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="border-y border-slate-200 bg-white py-20">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-brand-600">
                    More Career Advice
                </span>

                <h2 class="mt-3 font-display text-4xl font-extrabold tracking-tight">
                    Continue learning
                </h2>
            </div>

            <p class="max-w-md text-sm leading-7 text-slate-500">
                Explore additional topics that can help you make better career decisions.
            </p>
        </div>

        <div class="mt-10 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($latestResources as $resource)
                <article class="group rounded-3xl border border-slate-200 bg-slate-50 p-6 transition hover:-translate-y-1 hover:border-brand-200 hover:bg-white hover:shadow-xl">
                    <div class="flex items-start justify-between gap-4">
                        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-600">
                            <i data-lucide="{{ $resource['icon'] }}" class="size-6"></i>
                        </span>

                        <span class="rounded-full bg-white px-3 py-1.5 text-xs font-bold text-slate-500 shadow-sm">
                            {{ $resource['category'] }}
                        </span>
                    </div>

                    <h3 class="mt-6 font-display text-xl font-extrabold">
                        {{ $resource['title'] }}
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-slate-500">
                        {{ $resource['description'] }}
                    </p>

                    <div class="mt-6 flex items-center justify-between border-t border-slate-200 pt-5">
                        <span class="flex items-center gap-2 text-xs text-slate-400">
                            <i data-lucide="clock-3" class="size-4"></i>
                            {{ $resource['reading_time'] }}
                        </span>

                        <a href="#" class="inline-flex items-center gap-2 text-sm font-extrabold text-brand-600">
                            Read Article
                            <i data-lucide="arrow-right" class="size-4"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-gradient-to-r from-brand-700 via-brand-600 to-fuchsia-600 py-14 text-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-7 px-5 lg:flex-row lg:items-center lg:justify-between lg:px-8">
        <div class="flex items-center gap-5">
            <span class="grid size-16 shrink-0 place-items-center rounded-2xl bg-white/10 backdrop-blur">
                <i data-lucide="mail-open" class="size-8"></i>
            </span>

            <div>
                <h2 class="font-display text-2xl font-extrabold">
                    Get career advice in your inbox
                </h2>

                <p class="mt-1 text-sm text-white/80">
                    Receive practical job search and career development tips every week.
                </p>
            </div>
        </div>

        <form class="grid w-full max-w-xl gap-3 sm:grid-cols-[1fr_auto]">
            <input
                type="email"
                placeholder="Enter your email address"
                class="min-h-14 rounded-xl border-0 bg-white px-5 text-sm text-slate-900 outline-none"
            >

            <button class="min-h-14 rounded-xl bg-navy-950 px-6 text-sm font-extrabold">
                Subscribe
            </button>
        </form>
    </div>
</section>
@endsection
