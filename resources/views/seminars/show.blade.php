@extends('layouts.public')

@section('title', $seminar->title)

@section('content')
<section class="bg-gradient-to-br from-navy-950 via-[#102d65] to-brand-800 py-16 text-white">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 28px 28px;"></div>
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="grid items-center gap-10 lg:grid-cols-[minmax(0,1fr)_420px]">
            <div>
                <div class="flex flex-wrap gap-2">
                    <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-bold">
                        {{ $seminar->platform }}
                    </span>

                    @if ($seminar->is_free)
                        <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-bold text-emerald-300">
                            Free Registration
                        </span>
                    @endif
                </div>

                <h1 class="mt-5 font-display text-4xl font-extrabold sm:text-5xl">
                    {{ $seminar->title }}
                </h1>

                <p class="mt-4 max-w-3xl text-sm leading-7 text-slate-300">
                    {{ $seminar->short_description }}
                </p>

                <div class="mt-7 flex flex-wrap gap-5 text-sm text-slate-300">
                    <span>{{ $seminar->seminar_date->format('M d, Y') }}</span>
                    <span>{{ $seminar->start_time }} – {{ $seminar->end_time }}</span>
                    <span>{{ $seminar->timezone }}</span>
                </div>
            </div>

            <aside class="rounded-[2rem] border border-white/15 bg-white/10 p-6 backdrop-blur">
                <h2 class="font-display text-2xl font-extrabold">Register Now</h2>

                <div class="mt-5 grid gap-3 text-sm text-slate-300">
                    <div class="flex justify-between">
                        <span>Registered</span>
                        <strong class="text-white">{{ $seminar->registrations_count }}</strong>
                    </div>

                    <div class="flex justify-between">
                        <span>Capacity</span>
                        <strong class="text-white">{{ $seminar->capacity ?: 'Unlimited' }}</strong>
                    </div>

                    <div class="flex justify-between">
                        <span>Fee</span>
                        <strong class="text-white">
                            {{ $seminar->is_free ? 'Free' : ($siteSettings['currency'] ?? 'PHP').' '.number_format($seminar->registration_fee, 2) }}
                        </strong>
                    </div>
                </div>

                @auth
                    @if (auth()->user()->isApplicant())
                        @if ($existingRegistration)
                            <a
                                href="{{ route('applicant.seminars.show', $existingRegistration) }}"
                                class="mt-6 flex min-h-13 items-center justify-center rounded-xl border border-white/20 bg-white/10 text-sm font-bold"
                            >
                                Registration: {{ ucfirst($existingRegistration->status) }}
                            </a>
                        @elseif ($seminar->is_registration_open)
                            <form
                                action="{{ route('applicant.seminars.register', $seminar) }}"
                                method="POST"
                            >
                                @csrf

                                <button class="mt-6 min-h-13 w-full rounded-xl bg-gradient-to-r from-brand-500 to-fuchsia-500 text-sm font-extrabold">
                                    Register for Seminar
                                </button>
                            </form>
                        @else
                            <div class="mt-6 rounded-xl bg-white/10 p-4 text-center text-sm text-slate-300">
                                Registration is closed.
                            </div>
                        @endif
                    @endif
                @else
                    <a
                        href="{{ route('login') }}"
                        class="mt-6 flex min-h-13 items-center justify-center rounded-xl bg-gradient-to-r from-brand-500 to-fuchsia-500 text-sm font-extrabold"
                    >
                        Login as Applicant to Register
                    </a>
                @endauth
            </aside>
        </div>
    </div>
</section>

<section class="py-16">
    <div class="mx-auto grid max-w-7xl gap-8 px-5 lg:grid-cols-[minmax(0,1fr)_340px] lg:px-8">
        <div class="space-y-7">
            <article class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                <h2 class="font-display text-2xl font-extrabold">About this Seminar</h2>
                <div class="mt-4 whitespace-pre-line text-sm leading-8 text-slate-600">
                    {{ $seminar->description }}
                </div>
            </article>

            @if ($seminar->learning_outcomes)
                <article class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                    <h2 class="font-display text-2xl font-extrabold">What You Will Learn</h2>
                    <div class="mt-4 whitespace-pre-line text-sm leading-8 text-slate-600">
                        {{ $seminar->learning_outcomes }}
                    </div>
                </article>
            @endif
        </div>

        <aside class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-display text-xl font-extrabold">Speaker</h2>

            <div class="mt-5 flex items-center gap-4">
                <span class="grid size-16 place-items-center overflow-hidden rounded-2xl bg-brand-50 font-display text-xl font-extrabold text-brand-700">
                    @if ($seminar->speaker_photo)
                        <img
                            src="{{ asset('storage/'.$seminar->speaker_photo) }}"
                            class="h-full w-full object-cover"
                        >
                    @else
                        {{ strtoupper(substr($seminar->speaker_name, 0, 1)) }}
                    @endif
                </span>

                <div>
                    <strong>{{ $seminar->speaker_name }}</strong>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ $seminar->speaker_title }}
                    </p>
                    <p class="text-sm text-slate-500">
                        {{ $seminar->speaker_company }}
                    </p>
                </div>
            </div>
        </aside>
    </div>
</section>
@endsection
