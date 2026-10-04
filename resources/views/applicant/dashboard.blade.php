@extends('layouts.applicant')

@section('title', 'Applicant Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="overflow-hidden rounded-[2rem] bg-gradient-to-br from-navy-950 via-[#0b2b63] to-brand-800 p-7 text-white shadow-xl sm:p-9">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 28px 28px;"></div>
    <div class="grid items-center gap-8 lg:grid-cols-[1fr_auto]">
        
        <div>
            <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-cyan-300">
                Welcome Back
            </span>

            <h2 class="mt-3 font-display text-3xl font-extrabold sm:text-4xl">
                Hello, {{ $user->first_name }}!
            </h2>

            <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">
                Review your applications, improve your profile, and discover opportunities selected for you.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
<a href="{{ route('applicant.profile.edit') }}" class="inline-flex min-h-12 items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 text-sm font-extrabold backdrop-blur">
                    Complete Profile
                    <i data-lucide="user-round-check" class="size-4"></i>
                </a>
            </div>
        </div>

        <div class="grid size-36 place-items-center rounded-[2rem] border border-white/15 bg-white/10 backdrop-blur">
            <div class="text-center">
                <strong class="font-display text-4xl">{{ $profile?->profile_completion ?? 0 }}%</strong>
                <small class="mt-1 block text-xs text-slate-300">Profile Complete</small>
            </div>
        </div>
    </div>
</div>

<div class="mt-7 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    @php
        $stats = [
            ['file-check-2', $applicationStats->sum(), 'Total Applications', 'bg-blue-50 text-blue-600'],
            ['scan-search', $applicationStats->get('under_review', 0), 'Under Review', 'bg-amber-50 text-amber-600'],
            ['calendar-check-2', $applicationStats->get('interview', 0), 'Interviews', 'bg-brand-50 text-brand-600'],
            ['bookmark', $savedJobsCount, 'Saved Jobs', 'bg-emerald-50 text-emerald-600'],
        ];
    @endphp

    @foreach ($stats as $stat)
        <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="grid size-12 place-items-center rounded-2xl {{ $stat[3] }}">
                    <i data-lucide="{{ $stat[0] }}" class="size-6"></i>
                </span>

                <i data-lucide="trending-up" class="size-5 text-slate-300"></i>
            </div>

            <strong class="mt-5 block font-display text-3xl font-extrabold">
                {{ number_format($stat[1]) }}
            </strong>

            <small class="mt-1 block text-sm text-slate-500">
                {{ $stat[2] }}
            </small>
        </article>
    @endforeach
</div>

<div class="mt-7 grid gap-7 xl:grid-cols-[minmax(0,1fr)_360px]">
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-display text-2xl font-extrabold">Recent Applications</h2>
                <p class="mt-1 text-sm text-slate-500">Track the latest updates on your applications.</p>
            </div>

            <a href="{{ route('applicant.applications.index') }}" class="text-sm font-extrabold text-brand-600">
                View All
            </a>
        </div>

        @if ($recentApplications->isNotEmpty())
            <div class="mt-6 grid gap-3">
                @foreach ($recentApplications as $application)
                    <a
                        href="{{ route('applicant.applications.show', $application) }}"
                        class="flex flex-col gap-4 rounded-2xl border border-slate-200 p-4 transition hover:border-brand-200 hover:bg-brand-50/40 sm:flex-row sm:items-center"
                    >
                        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-slate-100 font-display text-lg font-extrabold text-brand-600">
                            {{ strtoupper(substr($application->job?->company?->name ?? 'J', 0, 1)) }}
                        </span>

                        <div class="min-w-0 flex-1">
                            <h3 class="truncate font-display text-sm font-extrabold">
                                {{ $application->job?->title }}
                            </h3>
                            <p class="mt-1 truncate text-xs text-slate-500">
                                {{ $application->job?->company?->name }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between gap-4 sm:block sm:text-right">
                            <span class="inline-flex rounded-full bg-brand-50 px-3 py-1 text-xs font-bold capitalize text-brand-700">
                                {{ str_replace('_', ' ', $application->status) }}
                            </span>
                            <small class="mt-0 block text-xs text-slate-400 sm:mt-2">
                                {{ $application->applied_at?->diffForHumans() }}
                            </small>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="mt-6 rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-10 text-center">
                <i data-lucide="file-search" class="mx-auto size-10 text-brand-500"></i>
                <h3 class="mt-4 font-display text-lg font-extrabold">No applications yet</h3>
                <p class="mt-2 text-sm text-slate-500">Start exploring jobs and submit your first application.</p>
            </div>
        @endif
    </section>

    <aside class="grid content-start gap-5">
        <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-xl font-extrabold">Profile Progress</h2>
                <strong class="text-brand-600">{{ $profile?->profile_completion ?? 0 }}%</strong>
            </div>

            <div class="mt-4 h-3 overflow-hidden rounded-full bg-slate-100">
                <div
                    class="h-full rounded-full bg-gradient-to-r from-cyan-500 via-brand-500 to-fuchsia-500"
                    style="width: {{ $profile?->profile_completion ?? 0 }}%"
                ></div>
            </div>

            <div class="mt-5 grid gap-3 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Resume uploaded</span>
                    <i data-lucide="{{ $resumeCount > 0 ? 'circle-check' : 'circle' }}" class="size-5 {{ $resumeCount > 0 ? 'text-emerald-500' : 'text-slate-300' }}"></i>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Professional headline</span>
                    <i data-lucide="{{ filled($profile?->headline) ? 'circle-check' : 'circle' }}" class="size-5 {{ filled($profile?->headline) ? 'text-emerald-500' : 'text-slate-300' }}"></i>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Professional summary</span>
                    <i data-lucide="{{ filled($profile?->professional_summary) ? 'circle-check' : 'circle' }}" class="size-5 {{ filled($profile?->professional_summary) ? 'text-emerald-500' : 'text-slate-300' }}"></i>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Address & location</span>
                    <i data-lucide="{{ filled($profile?->address) && filled($profile?->city_id) ? 'circle-check' : 'circle' }}" class="size-5 {{ filled($profile?->address) && filled($profile?->city_id) ? 'text-emerald-500' : 'text-slate-300' }}"></i>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Work preferences</span>
                    <i data-lucide="{{ filled($profile?->preferred_work_setup) && filled($profile?->preferred_job_type) ? 'circle-check' : 'circle' }}" class="size-5 {{ filled($profile?->preferred_work_setup) && filled($profile?->preferred_job_type) ? 'text-emerald-500' : 'text-slate-300' }}"></i>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Skills added</span>
                    <i data-lucide="{{ $skillsCount > 0 ? 'circle-check' : 'circle' }}" class="size-5 {{ $skillsCount > 0 ? 'text-emerald-500' : 'text-slate-300' }}"></i>
                </div>
            </div>
        </article>

        <article class="rounded-3xl bg-gradient-to-br from-brand-700 to-fuchsia-700 p-6 text-white shadow-xl">
            <i data-lucide="file-user" class="size-9 text-fuchsia-200"></i>
            <h2 class="mt-5 font-display text-2xl font-extrabold">Keep your resume ready.</h2>
            <p class="mt-3 text-sm leading-7 text-fuchsia-100">Upload an updated resume so you can apply to opportunities more quickly.</p>
            <a href="{{ route('applicant.resumes.index') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-extrabold">
                Manage Resumes
                <i data-lucide="arrow-right" class="size-4"></i>
            </a>
        </article>
    </aside>
</div>

<section class="mt-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="font-display text-2xl font-extrabold">Recommended Jobs</h2>
            <p class="mt-1 text-sm text-slate-500">Opportunities based on your profile preferences.</p>
        </div>
</div>

    @if ($recommendedJobs->isNotEmpty())
        <div class="mt-6 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($recommendedJobs as $job)
                <x-public-job-card :job="$job" />
            @endforeach
        </div>
    @else
        <div class="mt-6 rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-10 text-center">
            <i data-lucide="sparkles" class="mx-auto size-10 text-brand-500"></i>
            <h3 class="mt-4 font-display text-lg font-extrabold">More recommendations coming soon</h3>
            <p class="mt-2 text-sm text-slate-500">Complete your profile to improve your job recommendations.</p>
        </div>
    @endif
</section>
@endsection
