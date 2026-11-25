@extends('layouts.public')

@section('title', 'Online Seminars')

@section('content')
<section class="bg-gradient-to-br from-navy-950 via-[#102d65] to-brand-800 py-20 text-white">
    <div class="absolute -left-24 bottom-0 size-80 rounded-full bg-blue-500/15 blur-3xl"></div>
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 28px 28px;"></div>
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <span class="text-xs font-extrabold uppercase tracking-[0.25em] text-cyan-300">
            Learn from Industry Experts
        </span>

        <h1 class="mt-4 font-display text-4xl font-extrabold sm:text-5xl">
            Online Seminars
        </h1>

        <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300">
            Join career-focused online seminars created for applicants.
        </p>

        <form
            method="GET"
            class="mt-8 grid max-w-3xl gap-3 rounded-3xl bg-white/10 p-4 backdrop-blur md:grid-cols-[1fr_180px_auto]"
        >
            <input
                name="keyword"
                value="{{ request('keyword') }}"
                placeholder="Search seminars or speakers"
                class="min-h-13 rounded-xl bg-white px-4 text-sm text-slate-900"
             data-live-search>

            <select
                name="schedule"
                class="min-h-13 rounded-xl bg-white px-4 text-sm text-slate-900"
            >
                <option value="upcoming">Upcoming</option>
                <option value="past" @selected(request('schedule') === 'past')>Past</option>
            </select>

            <button class="rounded-xl bg-gradient-to-r from-brand-500 to-fuchsia-500 px-6 text-sm font-bold">
                Search
            </button>
        </form>
    </div>
</section>

<section class="py-16">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($seminars as $seminar)
                <article class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
                    <div class="h-52 bg-gradient-to-br from-navy-950 to-brand-700">
                        @if ($seminar->cover_image)
                            <img
                                src="{{ asset('storage/'.$seminar->cover_image) }}"
                                class="h-full w-full object-cover"
                            >
                        @endif
                    </div>

                    <div class="p-6">
                        <div class="flex flex-wrap gap-2">
                            <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-700">
                                {{ $seminar->platform }}
                            </span>

                            @if ($seminar->is_free)
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                                    Free
                                </span>
                            @endif
                        </div>

                        <h2 class="mt-4 font-display text-xl font-extrabold">
                            {{ $seminar->title }}
                        </h2>

                        <p class="mt-2 text-sm text-slate-500">
                            {{ $seminar->speaker_names }}
                        </p>

                        <div class="mt-5 grid gap-2 text-sm text-slate-500">
                            <span>{{ $seminar->seminar_date->format('M d, Y') }}</span>
                            <span>{{ $seminar->start_time }} – {{ $seminar->end_time }}</span>
                            <span>{{ $seminar->registrations_count }} registered</span>
                        </div>

                        <a
                            href="{{ route('seminars.show', $seminar) }}"
                            class="mt-6 flex min-h-12 items-center justify-center rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 text-sm font-extrabold text-white"
                        >
                            View Seminar
                        </a>
                        
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-3xl border border-dashed border-slate-300 p-16 text-center">
                    <h3 class="font-display text-2xl font-extrabold">No seminars available</h3>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $seminars->links() }}
        </div>
    </div>
</section>
@endsection
