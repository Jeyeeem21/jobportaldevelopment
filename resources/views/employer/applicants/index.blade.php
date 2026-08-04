@extends('layouts.employer')

@section('title', 'Applicants')
@section('page_title', 'Applicants')

@section('content')
<div>
    <h2 class="font-display text-3xl font-extrabold">Manage Applicants</h2>
    <p class="mt-2 text-sm text-slate-500">Review candidates and update their application progress.</p>
</div>

<section class="mt-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="GET" class="mb-7 flex flex-col gap-3 md:flex-row">
        <select name="job_id" class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm md:min-w-72">
            <option value="">All job posts</option>
            @foreach ($jobs as $job)
                <option value="{{ $job->id }}" @selected((string) request('job_id') === (string) $job->id)>{{ $job->title }}</option>
            @endforeach
        </select>

        <select name="status" class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm">
            <option value="">All statuses</option>
            @foreach (['submitted', 'under_review', 'shortlisted', 'interview', 'offered', 'hired', 'rejected'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucwords(str_replace('_', ' ', $status)) }}</option>
            @endforeach
        </select>

        <button class="min-h-12 rounded-xl bg-navy-950 px-5 text-sm font-bold text-white">Filter</button>
    </form>

    @if ($applications->isNotEmpty())
        <div class="grid gap-4">
            @foreach ($applications as $application)
                <a href="{{ route('employer.applicants.show', $application) }}" class="flex flex-col gap-5 rounded-3xl border border-slate-200 p-5 transition hover:border-brand-200 hover:bg-brand-50/30 lg:flex-row lg:items-center">
                    <span class="grid size-14 shrink-0 place-items-center overflow-hidden rounded-2xl bg-brand-50 font-display text-xl font-extrabold text-brand-700">
                        @if ($application->applicant?->avatar)
                            <img src="{{ asset('storage/'.$application->applicant->avatar) }}" class="h-full w-full object-cover">
                        @else
                            {{ strtoupper(substr($application->applicant?->first_name ?? 'A', 0, 1)) }}
                        @endif
                    </span>

                    <div class="min-w-0 flex-1">
                        <h3 class="truncate font-display text-lg font-extrabold">{{ $application->applicant?->full_name }}</h3>
                        <p class="mt-1 truncate text-sm text-slate-500">{{ $application->applicant?->applicantProfile?->headline ?? 'Applicant' }}</p>
                    </div>

                    <div class="min-w-0 flex-1">
                        <small class="text-xs uppercase tracking-wider text-slate-400">Applied For</small>
                        <p class="mt-1 truncate text-sm font-bold">{{ $application->job?->title }}</p>
                    </div>

                    <div>
                        <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold capitalize text-brand-700">{{ str_replace('_', ' ', $application->status) }}</span>
                        <small class="mt-2 block text-xs text-slate-400">{{ $application->applied_at?->format('M d, Y') }}</small>
                    </div>

                    <i data-lucide="chevron-right" class="size-5 text-slate-300"></i>
                </a>
            @endforeach
        </div>

        <div class="mt-7">{{ $applications->links() }}</div>
    @else
        <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-14 text-center">
            <i data-lucide="users-round" class="mx-auto size-12 text-brand-500"></i>
            <h3 class="mt-5 font-display text-xl font-extrabold">No applicants found</h3>
            <p class="mt-2 text-sm text-slate-500">Applications will appear here when candidates apply.</p>
        </div>
    @endif
</section>
@endsection
