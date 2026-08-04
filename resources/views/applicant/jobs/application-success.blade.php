@extends('layouts.applicant')

@section('title', 'Application Submitted')
@section('page_title', 'Application Submitted')

@section('content')
<div class="mx-auto max-w-3xl">
    <section class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white text-center shadow-xl">
        <div class="bg-gradient-to-br from-navy-950 via-[#102d65] to-brand-800 px-6 py-12 text-white">
            <span class="mx-auto grid size-24 place-items-center rounded-full bg-emerald-400/15 ring-8 ring-white/5">
                <i data-lucide="circle-check-big" class="size-12 text-emerald-300"></i>
            </span>

            <span class="mt-7 block text-xs font-extrabold uppercase tracking-[0.25em] text-cyan-300">
                Successfully Submitted
            </span>

            <h2 class="mt-3 font-display text-3xl font-extrabold sm:text-4xl">
                Your application is on its way!
            </h2>

            <p class="mx-auto mt-4 max-w-xl text-sm leading-7 text-slate-300">
                Your application for {{ $application->job?->title }} has been sent to
                {{ $application->job?->company?->name }}.
            </p>
        </div>

        <div class="p-6 sm:p-9">
            <div class="grid gap-4 rounded-3xl bg-slate-50 p-5 text-left sm:grid-cols-2">
                <div>
                    <small class="text-xs text-slate-400">Application Number</small>
                    <p class="mt-1 font-display font-extrabold">
                        {{ $application->application_no }}
                    </p>
                </div>

                <div>
                    <small class="text-xs text-slate-400">Current Status</small>
                    <p class="mt-1 font-extrabold capitalize text-brand-600">
                        {{ str_replace('_', ' ', $application->status) }}
                    </p>
                </div>

                <div>
                    <small class="text-xs text-slate-400">Submitted</small>
                    <p class="mt-1 font-bold">
                        {{ $application->applied_at?->format('M d, Y h:i A') }}
                    </p>
                </div>

                <div>
                    <small class="text-xs text-slate-400">Resume</small>
                    <p class="mt-1 truncate font-bold">
                        {{ $application->resume?->title
                            ?? $application->resume?->file_name
                            ?? 'Selected resume' }}
                    </p>
                </div>
            </div>

            <div class="mt-7 rounded-3xl border border-blue-200 bg-blue-50 p-5 text-left">
                <div class="flex gap-4">
                    <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-blue-100 text-blue-700">
                        <i data-lucide="bell-ring" class="size-5"></i>
                    </span>

                    <div>
                        <strong class="block text-sm text-blue-900">
                            What happens next?
                        </strong>

                        <p class="mt-2 text-sm leading-7 text-blue-700">
                            The employer can review your application and change its status to under review, shortlisted, interview, offered, hired, or rejected. Track every update from My Applications.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:justify-center">
                <a
                    href="{{ route('applicant.applications.show', $application) }}"
                    class="inline-flex min-h-13 items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-6 text-sm font-extrabold text-white"
                >
                    View Application
                    <i data-lucide="arrow-right" class="size-4"></i>
                </a>

                <a
                    href="{{ route('jobs.index') }}"
                    class="inline-flex min-h-13 items-center justify-center gap-2 rounded-2xl border border-slate-200 px-6 text-sm font-extrabold text-slate-600"
                >
                    Browse More Jobs
                </a>
            </div>
        </div>
    </section>
</div>
@endsection
