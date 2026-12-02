@extends(request()->routeIs('applicant.jobs.index') ? 'layouts.applicant' : 'layouts.public')
@section('page_title', 'Find Job')

@section('title', $pageTitle . ' — '.($siteSettings['name'] ?? 'JobPortal'))
@section('meta_description', $pageDescription)

@section('content')
    <x-public-page-header eyebrow="Career Opportunities" :title="$pageTitle" :description="$pageDescription" />

    <section class="relative z-10 -mt-8 pb-24">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            {{-- Search / Filters --}}
            <form action="{{ request()->url() }}" method="GET"
                class="rounded-3xl border border-slate-200 bg-white p-5 shadow-2xl shadow-slate-300/40">
                <div class="grid gap-4 lg:grid-cols-[minmax(0,1.35fr)_repeat(3,minmax(0,1fr))]">
                    <div data-voice-job-search="jobs-voice-form"
                        class="flex min-h-14 items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 focus-within:border-brand-500 focus-within:bg-white focus-within:ring-4 focus-within:ring-brand-100">
                        <i data-lucide="search" class="size-5 shrink-0 text-slate-400"></i>
                        <input name="keyword" value="{{ request('keyword') }}" placeholder="Job title, keyword, or company"
                            aria-label="Job title, keyword, or company"
                            class="w-full min-w-0 border-0 bg-transparent text-sm outline-none" data-live-search data-speech-input>
                        <x-job-search-mic />
                    </div>

                    <select name="category" onchange="this.form.submit()"
                        class="min-h-14 rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="job_type" onchange="this.form.submit()"
                        class="min-h-14 rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
                        <option value="">All job types</option>
                        @foreach ($jobTypes as $jobType)
                            <option value="{{ $jobType->slug }}" @selected(request('job_type') === $jobType->slug)>
                                {{ $jobType->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="work_setup" onchange="this.form.submit()"
                        class="min-h-14 rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
                        <option value="">All work setups</option>
                        @isset($experienceLevels)
                            <option value="any-remote" @selected(request('work_setup') === 'any-remote')>Remote / Work From Home</option>
                        @endisset
                        @foreach ($workSetups as $workSetup)
                            <option value="{{ $workSetup->slug }}" @selected(request('work_setup') === $workSetup->slug)>
                                {{ $workSetup->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @isset($experienceLevels)
                    <div class="mt-4 grid gap-4 sm:grid-cols-[1fr_1fr_auto]">
                        <input type="search" name="location" value="{{ request('location') }}" aria-label="Location"
                            placeholder="City or location"
                            class="min-h-12 rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                        <select name="experience_level" aria-label="Experience level"
                            class="min-h-12 rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                            <option value="">All experience levels</option>
                            @foreach ($experienceLevels as $level)
                                <option value="{{ $level->slug }}" @selected(request('experience_level') === $level->slug)>
                                    {{ $level->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="min-h-12 rounded-2xl bg-navy-950 px-6 text-sm font-bold text-white">
                            Search jobs
                        </button>
                    </div>
                @endisset
            </form>

            @include('jobs._voice-search-form', [
                'formId' => 'jobs-voice-form',
                'scope' => request()->routeIs('jobs.featured') ? 'featured' : (request()->routeIs('jobs.remote') ? 'remote' : null),
                'applicant' => request()->routeIs('applicant.jobs.index'),
            ])
            @error('job_search_phrase')
                <p role="alert" class="mt-3 text-sm font-semibold text-red-700">{{ $message }}</p>
            @enderror
            @if (session('job_search_phrase'))
                <p class="mt-3 text-sm text-slate-600">Voice search: {{ session('job_search_phrase') }}</p>
            @endif

            @php
                $isApplicant = auth()->check() && auth()->user()->isApplicant();

                $pageJobs = $jobs->getCollection();

                if ($isApplicant) {
                    // Highest-matching jobs on the current page are shown first.
                    $rankedJobs = $pageJobs
                        ->sortByDesc(function ($job) {
                            return (float) ($job->current_match?->match_score ?? 0);
                        })
                        ->values();

                    // Recommend every job sharing at least one applicant skill.
                    // $rankedJobs is already sorted from highest to lowest match score.
                    $recommendedJobs = $rankedJobs
                        ->filter(function ($job) {
                            return ($job->current_match?->matched_skills ?? 0) > 0;
                        })
                        ->values();

                    $recommendedIds = $recommendedJobs->pluck('id')->all();

                    // Remaining jobs are placed under "You may also like these jobs".
                    $otherJobs = $rankedJobs
                        ->reject(function ($job) use ($recommendedIds) {
                            return in_array($job->id, $recommendedIds, true);
                        })
                        ->values();
                } else {
                    $recommendedJobs = collect();
                    $otherJobs = $pageJobs;
                }
            @endphp

            {{-- Applicant Personalized Recommendations --}}
            @if ($isApplicant && $recommendedJobs->isNotEmpty())
                <section class="mt-10">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <div
                                class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-3 py-1.5 text-xs font-extrabold uppercase tracking-[.16em] text-brand-700">
                                <i data-lucide="sparkles" class="size-4"></i>
                                Personalized matches
                            </div>

                            <h2 class="mt-3 font-display text-3xl font-extrabold text-slate-900">
                                Recommended Jobs For You
                            </h2>

                            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                                Jobs sharing at least one of your skills are recommended and ranked from your strongest match
                                downward.
                            </p>
                        </div>
                    </div>

                    <div class="mt-7 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($recommendedJobs as $job)
                            @php
                                $match = $job->current_match;
                                $score = (float) ($match?->match_score ?? 0);
                                $isStrongApplicant = $score >= 75;
                                $isVeryStrongApplicant = $score >= 90;
                            @endphp

                            <div class="relative">
                                {{-- Applicant strength badge is visually attached to the job card.
                                 Match percentage is intentionally not displayed. --}}
                                @if ($isVeryStrongApplicant)
                                    <div
                                        class="absolute -top-3 left-6 z-20 inline-flex items-center gap-1.5 rounded-full bg-emerald-600 px-3 py-1.5 text-xs font-extrabold text-white shadow-lg">
                                        <i data-lucide="badge-check" class="size-3.5"></i>
                                        Top Applicant
                                    </div>
                                @elseif ($isStrongApplicant)
                                    <div
                                        class="absolute -top-3 left-6 z-20 inline-flex items-center gap-1.5 rounded-full bg-emerald-600 px-3 py-1.5 text-xs font-extrabold text-white shadow-lg">
                                        <i data-lucide="badge-check" class="size-3.5"></i>
                                        Strong Applicant
                                    </div>
                                @elseif (($match?->match_score ?? 0) >= 15)
                                    <!-- <div class="absolute -top-3 left-6 z-20 inline-flex items-center gap-1.5 rounded-full bg-brand-600 px-3 py-1.5 text-xs font-extrabold text-white shadow-lg">
                                        <i data-lucide="sparkles" class="size-3.5"></i>
                                        Recommended for You
                                    </div> -->
                                @endif

                                <x-public-job-card :job="$job" />
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Remaining / General Jobs --}}
            <section
                class="{{ $isApplicant && $recommendedJobs->isNotEmpty() ? 'mt-14 border-t border-slate-200 pt-12' : 'mt-10' }}">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="font-display text-2xl font-extrabold text-slate-900">
                            @if ($isApplicant && $recommendedJobs->isNotEmpty())
                                You May Also Like These Jobs
                            @else
                                Available Opportunities
                            @endif
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            @if ($isApplicant && $recommendedJobs->isNotEmpty())
                                Explore more opportunities that may also fit your interests and career goals.
                            @else
                                {{ number_format($jobs->total()) }} job{{ $jobs->total() === 1 ? '' : 's' }} found
                            @endif
                        </p>
                    </div>

                    @if (request()->hasAny(['keyword', 'category', 'job_type', 'work_setup']))
                        <a href="{{ request()->url() }}"
                            class="inline-flex items-center gap-2 text-sm font-bold text-brand-600">
                            <i data-lucide="rotate-ccw" class="size-4"></i>
                            Clear filters
                        </a>
                    @endif
                </div>

                @if ($otherJobs->isNotEmpty())
                    <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($otherJobs as $job)
                            @php
                                $match = $isApplicant ? $job->current_match : null;
                                $score = (float) ($match?->match_score ?? 0);
                                $isStrongApplicant = $isApplicant && $score >= 75;
                                $isVeryStrongApplicant = $isApplicant && $score >= 90;
                            @endphp

                            <div class="relative">
                                <x-public-job-card :job="$job" />
                            </div>
                        @endforeach
                    </div>
                @elseif (!$isApplicant || $recommendedJobs->isEmpty())
                    <div class="mt-8 rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                        <span class="mx-auto grid size-20 place-items-center rounded-full bg-brand-50 text-brand-600">
                            <i data-lucide="search-x" class="size-9"></i>
                        </span>

                        <h3 class="mt-5 font-display text-2xl font-extrabold">
                            No jobs found
                        </h3>

                        <p class="mx-auto mt-3 max-w-md text-sm leading-7 text-slate-500">
                            Try changing your keywords or filters to discover more opportunities.
                        </p>
                    </div>
                @else
                    <div class="mt-8 rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center">
                        <p class="text-sm font-semibold text-slate-500">
                            You're already seeing the best matching jobs available on this page.
                        </p>
                    </div>
                @endif
            </section>

            @if ($jobs->hasPages())
                <div class="mt-10">
                    {{ $jobs->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
