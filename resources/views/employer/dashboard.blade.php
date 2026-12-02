@extends('layouts.employer')

@section('title', 'Employer Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="overflow-hidden rounded-[2rem] bg-gradient-to-br from-navy-950 via-[#0b2b63] to-brand-800 p-7 text-white shadow-xl sm:p-9">
<div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 28px 28px;"></div>    
<div class="grid items-center gap-8 lg:grid-cols-[1fr_auto]">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-cyan-300">Employer Workspace</span>
            <h2 class="mt-3 font-display text-3xl font-extrabold sm:text-4xl">Welcome, {{ $user->first_name }}!</h2>

            @if ($company)
                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">
                    Manage {{ $company->name }} job posts, review applicants, and grow your team.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <x-employer.post-job-link class="inline-flex min-h-12 items-center gap-2 rounded-xl bg-gradient-to-r from-brand-500 to-fuchsia-500 px-5 text-sm font-extrabold">
                        <i data-lucide="plus" class="size-4"></i>
                        Post a Job
                    </x-employer.post-job-link>
                    <a href="{{ route('employer.applicants.index') }}" class="inline-flex min-h-12 items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 text-sm font-extrabold backdrop-blur">
                        Review Applicants
                        <i data-lucide="users-round" class="size-4"></i>
                    </a>
                </div>
            @else
                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">
                    Create your company profile first, then start publishing jobs and receiving applications.
                </p>

                <a href="{{ route('employer.company.edit') }}" class="mt-6 inline-flex min-h-12 items-center gap-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 px-5 text-sm font-extrabold">
                    Set Up Company Profile
                    <i data-lucide="arrow-right" class="size-4"></i>
                </a>
                <x-employer.post-job-link class="mt-6 inline-flex min-h-12 items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 text-sm font-extrabold">
                    <i data-lucide="plus" class="size-4"></i> Post a Job
                </x-employer.post-job-link>
            @endif
        </div>

        <div class="grid size-36 place-items-center rounded-[2rem] border border-white/15 bg-white/10 backdrop-blur">
            @if ($company?->logo)
                <img src="{{ asset('storage/'.$company->logo) }}" alt="{{ $company->name }}" class="h-full w-full rounded-[2rem] object-cover">
            @else
                <i data-lucide="building-2" class="size-16 text-brand-200"></i>
            @endif
        </div>
    </div>
</div>

<div class="mt-7 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ([
        ['briefcase-business', $totalJobs, 'Total Job Posts', 'bg-blue-50 text-blue-600'],
        ['radio-tower', $activeJobs, 'Active Jobs', 'bg-emerald-50 text-emerald-600'],
        ['users-round', $totalApplicants, 'Total Applicants', 'bg-brand-50 text-brand-600'],
        ['user-check', $shortlistedApplicants, 'Shortlisted', 'bg-amber-50 text-amber-600'],
    ] as $stat)
        <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
            <span class="grid size-12 place-items-center rounded-2xl {{ $stat[3] }}">
                <i data-lucide="{{ $stat[0] }}" class="size-6"></i>
            </span>
            <strong class="mt-5 block font-display text-3xl font-extrabold">{{ number_format($stat[1]) }}</strong>
            <small class="mt-1 block text-sm text-slate-500">{{ $stat[2] }}</small>
        </article>
    @endforeach
</div>

<div class="mt-7 grid gap-7 xl:grid-cols-[minmax(0,1fr)_380px]">
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-display text-2xl font-extrabold">Recent Applicants</h2>
                <p class="mt-1 text-sm text-slate-500">Latest people who applied to your job posts.</p>
            </div>
            <a href="{{ route('employer.applicants.index') }}" class="text-sm font-extrabold text-brand-600">View All</a>
        </div>

        @if ($recentApplicants->isNotEmpty())
            <div class="mt-6 grid gap-3">
                @foreach ($recentApplicants as $application)
                    <a href="{{ route('employer.applicants.show', $application) }}" class="flex flex-col gap-4 rounded-2xl border border-slate-200 p-4 hover:border-brand-200 hover:bg-brand-50/40 sm:flex-row sm:items-center">
                        <span class="grid size-12 shrink-0 place-items-center overflow-hidden rounded-2xl bg-brand-50 font-display font-extrabold text-brand-700">
                            @if ($application->applicant?->avatar)
                                <img src="{{ asset('storage/'.$application->applicant->avatar) }}" class="h-full w-full object-cover">
                            @else
                                {{ strtoupper(substr($application->applicant?->first_name ?? 'A', 0, 1)) }}
                            @endif
                        </span>

                        <div class="min-w-0 flex-1">
                            <h3 class="truncate text-sm font-extrabold">{{ $application->applicant?->full_name }}</h3>
                            <p class="mt-1 truncate text-xs text-slate-500">{{ $application->job?->title }}</p>
                        </div>

                        <div class="flex items-center justify-between gap-3 sm:block sm:text-right">
                            <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold capitalize text-brand-700">
                                {{ str_replace('_', ' ', $application->status) }}
                            </span>
                            <small class="mt-0 block text-xs text-slate-400 sm:mt-2">{{ $application->applied_at?->diffForHumans() }}</small>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="mt-6 rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-10 text-center">
                <i data-lucide="users-round" class="mx-auto size-10 text-brand-500"></i>
                <h3 class="mt-4 font-display text-lg font-extrabold">No applicants yet</h3>
                <p class="mt-2 text-sm text-slate-500">Applicants will appear here after they apply.</p>
            </div>
        @endif
    </section>

    <aside class="space-y-5">
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-xl font-extrabold">Job Post Summary</h2>
                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">{{ $pendingJobs }} pending</span>
            </div>

            @if ($recentJobs->isNotEmpty())
                <div class="mt-5 grid gap-4">
                    @foreach ($recentJobs as $job)
                        <a href="{{ route('employer.jobs.show', $job) }}" class="rounded-2xl border border-slate-200 p-4 hover:border-brand-200">
                            <h3 class="truncate text-sm font-extrabold">{{ $job->title }}</h3>
                            <div class="mt-2 flex items-center justify-between text-xs">
                                <span class="capitalize text-slate-500">{{ $job->status }}</span>
                                <span class="font-bold text-brand-600">{{ $job->applications_count }} applicants</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="mt-4 text-sm leading-7 text-slate-500">Create your first job post to start hiring.</p>
            @endif
        </section>

        <article class="rounded-3xl bg-gradient-to-br from-brand-700 to-fuchsia-700 p-6 text-white shadow-xl">
            <i data-lucide="sparkles" class="size-9 text-fuchsia-200"></i>
            <h2 class="mt-5 font-display text-2xl font-extrabold">Build a complete company profile.</h2>
            <p class="mt-3 text-sm leading-7 text-fuchsia-100">A strong company profile helps applicants understand your organization.</p>
            <a href="{{ route('employer.company.edit') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-extrabold">
                Update Company
                <i data-lucide="arrow-right" class="size-4"></i>
            </a>
        </article>
    </aside>
</div>
@endsection
