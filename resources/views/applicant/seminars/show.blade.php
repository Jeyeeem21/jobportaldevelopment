@extends('layouts.applicant')

@section('title', 'Seminar Registration')
@section('page_title', 'Seminar Registration')
@php
    $seminar = $registration->seminar;
    $joinStatus = $seminar?->join_status;
@endphp
@section('content')
<a
    href="{{ route('applicant.seminars.index') }}"
    class="mb-6 inline-flex items-center gap-2 text-sm font-bold text-slate-500"
>
    <i data-lucide="arrow-left" class="size-4"></i>
    Back to my seminars
</a>

<section class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
    <div class="bg-gradient-to-br from-navy-950 to-brand-800 p-8 text-white">
        <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-cyan-300">
            Registration Confirmed
        </span>

        <h2 class="mt-3 font-display text-3xl font-extrabold">
            {{ $registration->seminar?->title }}
        </h2>

        <p class="mt-3 text-sm text-slate-300">
            {{ $registration->seminar?->seminar_date?->format('M d, Y') }}
            · {{ $registration->seminar?->start_time }}
            · {{ $registration->seminar?->platform }}
        </p>
    </div>

    <div class="grid gap-7 p-7 lg:grid-cols-2">
        <div>
            <small class="text-slate-400">Registration Number</small>
            <p class="mt-1 font-display text-xl font-extrabold">
                {{ $registration->registration_no }}
            </p>
        </div>

        <div>
            <small class="text-slate-400">Status</small>
            <p class="mt-1 font-extrabold capitalize text-brand-600">
                {{ $registration->status }}
            </p>
        </div>

        <div>
            <small class="text-slate-400">Registered On</small>
            <p class="mt-1 font-bold">
                {{ $registration->registered_at?->format('M d, Y h:i A') }}
            </p>
        </div>

        <div>
            <small class="text-slate-400">Speaker</small>
            <p class="mt-1 font-bold">
                {{ $registration->seminar?->speaker_names }}
            </p>
        </div>
    </div>

    @if (
        in_array($registration->status, ['registered', 'confirmed'], true)
        && $registration->seminar?->meeting_link
    )
        <div class="border-t border-slate-100 p-7">
            @if (! in_array($registration->status, ['registered', 'confirmed'], true))
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 text-center">
                    <p class="text-sm font-bold text-slate-700">
                        This registration cannot access the seminar.
                    </p>
                </div>

            @elseif ($joinStatus === 'available')
                <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-5">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-700">
                                Seminar Access Available
                            </span>

                            <h3 class="mt-2 font-display text-xl font-extrabold text-emerald-950">
                                You may now join the seminar.
                            </h3>

                            @if ($seminar->meeting_id)
                                <p class="mt-2 text-sm text-emerald-800">
                                    Meeting ID:
                                    <strong>{{ $seminar->meeting_id }}</strong>
                                </p>
                            @endif

                            @if ($seminar->meeting_password)
                                <p class="mt-1 text-sm text-emerald-800">
                                    Password:
                                    <strong>{{ $seminar->meeting_password }}</strong>
                                </p>
                            @endif
                        </div>

                        <a
                            href="{{ $seminar->meeting_link }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-13 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-6 text-sm font-extrabold text-white"
                        >
                            Join Seminar
                            <i data-lucide="external-link" class="size-4"></i>
                        </a>
                    </div>
                </div>

            @elseif ($joinStatus === 'not_yet_available')
                <div class="rounded-3xl border border-amber-200 bg-amber-50 p-5">
                    <div class="flex gap-4">
                        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-amber-100 text-amber-700">
                            <i data-lucide="lock-keyhole" class="size-5"></i>
                        </span>

                        <div>
                            <h3 class="font-display text-lg font-extrabold text-amber-950">
                                Join Seminar is not available yet
                            </h3>

                            <p class="mt-2 text-sm leading-7 text-amber-800">
                                The button becomes available on

                                <strong>
                                    {{ $seminar->joinAvailableAt()->format('M d, Y h:i A') }}
                                </strong>

                                ({{ $seminar->timezone }}), 15 minutes before the seminar.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        disabled
                        class="mt-5 flex min-h-13 w-full cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-slate-200 text-sm font-extrabold text-slate-500"
                    >
                        <i data-lucide="lock" class="size-4"></i>
                        Join Seminar
                    </button>
                </div>

            @elseif ($joinStatus === 'cancelled')
                <div class="rounded-2xl border border-rose-200 bg-rose-50 p-5 text-center">
                    <h3 class="font-display text-lg font-extrabold text-rose-900">
                        Seminar Cancelled
                    </h3>
                </div>

            @elseif ($joinStatus === 'link_unavailable')
                <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5 text-center">
                    <h3 class="font-display text-lg font-extrabold text-blue-900">
                        Meeting Link Not Yet Available
                    </h3>
                </div>

            @else
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 text-center">
                    <h3 class="font-display text-lg font-extrabold text-slate-800">
                        Seminar Has Ended
                    </h3>

                    <p class="mt-2 text-sm text-slate-500">
                        The meeting link is no longer available.
                    </p>
                </div>
            @endif
        </div>
    @endif

    @if (in_array($registration->status, ['registered', 'confirmed'], true))
        <div class="border-t border-slate-100 p-7">
            <form
                action="{{ route('applicant.seminars.cancel', $registration) }}"
                method="POST"
                onsubmit="return confirm('Cancel this seminar registration?')"
            >
                @csrf
                @method('PATCH')

                <button class="text-sm font-bold text-rose-600">
                    Cancel Registration
                </button>
            </form>
        </div>
    @endif
    @php
        $certificateAvailable =
            $registration->status === 'attended'
            && filled($registration->certificate_path)
            && filled($registration->certificate_generated_at);
    @endphp

    @if ($registration->status === 'attended')
        <section class="border-t border-slate-100 p-7">
            @if ($certificateAvailable)
                <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-6">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <span class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-[0.18em] text-emerald-700">
                                <i data-lucide="award" class="size-4"></i>
                                E-Certificate Available
                            </span>

                            <h3 class="mt-2 font-display text-xl font-extrabold text-emerald-950">
                                Your seminar certificate is ready.
                            </h3>

                            <div class="mt-4 grid gap-2 text-sm text-emerald-800">
                                <p>
                                    Certificate No.:
                                    <strong>{{ $registration->certificate_number }}</strong>
                                </p>

                                <p>
                                    Generated:
                                    <strong>
                                        {{ $registration->certificate_generated_at->format('M d, Y h:i A') }}
                                    </strong>
                                </p>
                            </div>
                        </div>

                        <a
                            href="{{ route('applicant.seminars.certificate.download', $registration) }}"
                            class="inline-flex min-h-13 shrink-0 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-6 text-sm font-extrabold text-white shadow-lg"
                        >
                            <i data-lucide="download" class="size-4"></i>
                            Download Certificate
                        </a>
                    </div>
                </div>
            @else
                <div class="rounded-3xl border border-amber-200 bg-amber-50 p-6">
                    <div class="flex gap-4">
                        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-amber-100 text-amber-700">
                            <i data-lucide="hourglass" class="size-5"></i>
                        </span>

                        <div>
                            <h3 class="font-display text-lg font-extrabold text-amber-950">
                                Certificate is being prepared
                            </h3>

                            <p class="mt-2 text-sm leading-7 text-amber-800">
                                Your attendance is confirmed. The download button will appear here once the administrator generates the certificate.
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </section>
    @endif
</section>
@endsection
