@extends('layouts.applicant')

@section('title', 'My Seminars')
@section('page_title', 'My Seminars')

@section('content')
<div>
    <h2 class="font-display text-3xl font-extrabold">My Seminar Registrations</h2>
    <p class="mt-2 text-sm text-slate-500">
        Review your upcoming and previous seminar registrations.
    </p>
</div>

<div class="mt-7 grid gap-5">
    @forelse ($registrations as $registration)
        @php
            $certificateAvailable =
                $registration->status === 'attended'
                && filled($registration->certificate_path)
                && filled($registration->certificate_generated_at);
        @endphp

        <a
            href="{{ route('applicant.seminars.show', $registration) }}"
            class="flex flex-col gap-5 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm lg:flex-row lg:items-center"
        >
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="font-display text-xl font-extrabold">
                        {{ $registration->seminar?->title }}
                    </h3>

                    @if ($certificateAvailable)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-extrabold text-emerald-700">
                            <i data-lucide="award" class="size-3.5"></i>
                            Certificate Available
                        </span>
                    @endif
                </div>

                <p class="mt-2 text-sm text-slate-500">
                    {{ $registration->seminar?->seminar_date?->format('M d, Y') }}
                    ·
                    {{ $registration->seminar?->platform }}
                </p>

                @if ($certificateAvailable)
                    <p class="mt-3 text-xs font-semibold text-emerald-700">
                        Open this seminar to download your e-certificate.
                    </p>
                @endif
            </div>

            <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold capitalize text-brand-700">
                {{ str_replace('_', ' ', $registration->status) }}
            </span>

            <i data-lucide="chevron-right" class="size-5 text-slate-300"></i>
        </a>
    @empty
        <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-16 text-center">
            <h3 class="font-display text-2xl font-extrabold">No seminar registrations</h3>
            <a
                href="{{ route('seminars.index') }}"
                class="mt-5 inline-flex rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-5 py-3 text-sm font-bold text-white"
            >
                Browse Seminars
            </a>
        </div>
    @endforelse
</div>

<div class="mt-8">
    {{ $registrations->links() }}
</div>
@endsection
