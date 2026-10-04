@extends('layouts.public')

@section('title', 'Resume Guide — '.($siteSettings['name'] ?? 'JobPortal'))
@section('meta_description', 'Learn how to create a professional and effective resume.')

@section('content')
<x-resource-hero
    eyebrow="Resume Guide"
    title="Build a resume that employers can understand quickly."
    description="Follow this practical guide to present your experience, education, skills, and achievements clearly and professionally."
    icon="file-user"
/>

<section class="py-16">
    <div class="mx-auto grid max-w-7xl gap-8 px-5 lg:grid-cols-[minmax(0,1fr)_320px] lg:px-8">
        <div class="space-y-6">
            @foreach ($sections as $section)
                <article
                    id="section-{{ $loop->iteration }}"
                    class="scroll-mt-28 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8"
                >
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-start">
                        <div class="flex shrink-0 items-center gap-3">
                            <span class="font-display text-4xl font-extrabold text-brand-100">
                                {{ $section['number'] }}
                            </span>

                            <span class="grid size-12 place-items-center rounded-2xl bg-gradient-to-br from-brand-600 to-fuchsia-600 text-white shadow-lg shadow-brand-900/20">
                                <i data-lucide="{{ $section['icon'] }}" class="size-6"></i>
                            </span>
                        </div>

                        <div class="flex-1">
                            <h2 class="font-display text-2xl font-extrabold">
                                {{ $section['title'] }}
                            </h2>

                            <p class="mt-3 text-sm leading-7 text-slate-500">
                                {{ $section['description'] }}
                            </p>

                            <ul class="mt-5 grid gap-3">
                                @foreach ($section['tips'] as $tip)
                                    <li class="flex items-start gap-3 text-sm leading-7 text-slate-600">
                                        <i data-lucide="circle-check" class="mt-1 size-5 shrink-0 text-emerald-500"></i>
                                        <span>{{ $tip }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <aside>
            <div class="sticky top-28 space-y-5">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="font-display text-xl font-extrabold">
                        Resume Checklist
                    </h2>

                    <div class="mt-5 grid gap-3">
                        @foreach ($sections as $section)
                            <a
                                href="#section-{{ $loop->iteration }}"
                                class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-brand-50 hover:text-brand-700"
                            >
                                <span class="grid size-7 place-items-center rounded-lg bg-slate-100 text-xs font-extrabold">
                                    {{ $section['number'] }}
                                </span>
                                {{ $section['title'] }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-3xl bg-gradient-to-br from-navy-950 to-brand-800 p-6 text-white shadow-xl">
                    <i data-lucide="lightbulb" class="size-8 text-amber-300"></i>

                    <h2 class="mt-5 font-display text-xl font-extrabold">
                        Keep it relevant
                    </h2>

                    <p class="mt-3 text-sm leading-7 text-slate-300">
                        Adjust your resume for each position. Emphasize the experience and skills that best match the employer’s requirements.
                    </p>

                    @auth
                        @if (auth()->user()->isApplicant())
                            <a
                                href="{{ route('applicant.dashboard') }}"
                                class="mt-5 inline-flex items-center gap-2 text-sm font-extrabold"
                            >
                                Update Your Profile
                                <i data-lucide="arrow-right" class="size-4"></i>
                            </a>
                        @endif
                    @else
                        <a
                            href="{{ route('register') }}"
                            class="mt-5 inline-flex items-center gap-2 text-sm font-extrabold"
                        >
                            Create Applicant Account
                            <i data-lucide="arrow-right" class="size-4"></i>
                        </a>
                    @endauth
                </div>
            </div>
        </aside>
    </div>
</section>

<section class="border-t border-slate-200 bg-white py-16">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="rounded-[2rem] bg-gradient-to-br from-brand-50 to-fuchsia-50 p-8 sm:p-10">
            <div class="grid items-center gap-8 lg:grid-cols-[1fr_auto]">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-brand-600">
                        Next Step
                    </span>

                    <h2 class="mt-3 font-display text-3xl font-extrabold">
                        Prepare for the interview.
                    </h2>

                    <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600">
                        Once your resume gets the employer’s attention, make sure you are ready to explain your experience clearly.
                    </p>
                </div>

                <a
                    href="{{ route('resources.interview-tips') }}"
                    class="inline-flex min-h-14 items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-7 text-sm font-extrabold text-white shadow-xl shadow-brand-900/20"
                >
                    View Interview Tips
                    <i data-lucide="arrow-right" class="size-5"></i>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
