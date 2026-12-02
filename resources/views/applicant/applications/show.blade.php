@extends('layouts.applicant')

@section('title', 'Application Details')
@section('page_title', 'Application Details')

@section('content')
<x-application-conversation-link :application="$application" />
<a href="{{ route('applicant.applications.index') }}" class="mb-6 inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-brand-600">
    <i data-lucide="arrow-left" class="size-4"></i>
    Back to applications
</a>

<div class="grid gap-7 xl:grid-cols-[minmax(0,1fr)_340px]">
    <div class="space-y-7">
        <section class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-start">
                <span class="grid size-16 shrink-0 place-items-center rounded-2xl bg-brand-50 font-display text-2xl font-extrabold text-brand-700">
                    {{ strtoupper(substr($application->job?->company?->name ?? 'J', 0, 1)) }}
                </span>

                <div class="flex-1">
                    <span class="inline-flex rounded-full bg-brand-50 px-3 py-1 text-xs font-bold capitalize text-brand-700">
                        {{ str_replace('_', ' ', $application->status) }}
                    </span>
                    <h2 class="mt-4 font-display text-3xl font-extrabold">{{ $application->job?->title }}</h2>
                    <p class="mt-2 text-sm font-semibold text-brand-600">{{ $application->job?->company?->name }}</p>

                    <div class="mt-4 flex flex-wrap gap-4 text-sm text-slate-500">
                        <span class="flex items-center gap-2"><i data-lucide="map-pin" class="size-4"></i>{{ $application->job?->location ?: 'Location not specified' }}</span>
                        <span class="flex items-center gap-2"><i data-lucide="clock-3" class="size-4"></i>Applied {{ $application->applied_at?->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
            <h2 class="font-display text-2xl font-extrabold">Application Information</h2>
            <x-interview-details :application="$application" />

            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <div>
                    <small class="text-xs uppercase tracking-wider text-slate-400">Application Number</small>
                    <p class="mt-1 text-sm font-bold">{{ $application->application_no }}</p>
                </div>

                <div>
                    <small class="text-xs uppercase tracking-wider text-slate-400">Expected Salary</small>
                    <p class="mt-1 text-sm font-bold">{{ $application->expected_salary ? ($siteSettings['currency'] ?? 'PHP').' '.number_format($application->expected_salary, 2) : 'Not specified' }}</p>
                </div>

                <div>
                    <small class="text-xs uppercase tracking-wider text-slate-400">Available Start Date</small>
                    <p class="mt-1 text-sm font-bold">{{ $application->available_start_date?->format('F d, Y') ?? 'Not specified' }}</p>
                </div>

                <div>
                    <small class="text-xs uppercase tracking-wider text-slate-400">Submitted Resume</small>
                    @if ($application->resume)
                        <a href="{{ route('applications.resumes.view', $application) }}" class="mt-1 inline-flex items-center gap-2 text-sm font-bold text-brand-700 hover:underline">
                            <i data-lucide="file-text" class="size-4"></i> {{ $application->resume->title ?: 'View Resume' }}
                        </a>
                    @else
                        <p class="mt-1 text-sm font-bold">No resume</p>
                    @endif
                </div>
            </div>

            @if ($application->cover_letter)
                <div class="mt-7 border-t border-slate-100 pt-6">
                    <h3 class="font-display text-lg font-extrabold">Cover Letter</h3>
                    <div class="mt-3 whitespace-pre-line text-sm leading-8 text-slate-600">{{ $application->cover_letter }}</div>
                </div>
            @endif
        </section>
    </div>

    <aside class="space-y-5">
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-display text-xl font-extrabold">Application Timeline</h2>

            <div class="mt-6 space-y-5">
                <div class="flex gap-3">
                    <span class="mt-1 size-3 shrink-0 rounded-full bg-emerald-500 ring-4 ring-emerald-100"></span>
                    <div>
                        <strong class="block text-sm">Application Submitted</strong>
                        <small class="mt-1 block text-xs text-slate-400">{{ $application->applied_at?->format('M d, Y h:i A') }}</small>
                    </div>
                </div>

                @foreach ($application->statusHistories as $history)
                    <div class="flex gap-3">
                        <span class="mt-1 size-3 shrink-0 rounded-full bg-brand-500 ring-4 ring-brand-100"></span>
                        <div>
                            <strong class="block text-sm capitalize">{{ str_replace('_', ' ', $history->new_status) }}</strong>
                            @if ($history->remarks)
                                <p class="mt-1 text-xs leading-5 text-slate-500">{{ $history->remarks }}</p>
                            @endif
                            <small class="mt-1 block text-xs text-slate-400">{{ $history->created_at->format('M d, Y h:i A') }}</small>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        @if ($application->job)
            <a href="{{ route('jobs.show', $application->job) }}" class="flex min-h-13 items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-5 text-sm font-extrabold text-white shadow-lg">
                View Job Posting
                <i data-lucide="external-link" class="size-4"></i>
            </a>
        @endif
    </aside>
</div>
@endsection
