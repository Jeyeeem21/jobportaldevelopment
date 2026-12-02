@extends(auth()->user()?->isApplicant() ? 'layouts.applicant' : 'layouts.public')

@section('title', $job->title.' — '.$job->company?->name)
@section('page_title', 'Job Details')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($job->description), 155))

@section('content')
<section class="bg-gradient-to-br from-navy-950 via-[#082252] to-[#2a0d72] py-16 text-white">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <a href="{{ route(auth()->user()?->isApplicant() ? 'applicant.jobs.index' : 'jobs.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-300 hover:text-white">
            <i data-lucide="arrow-left" class="size-4"></i>
            Back to jobs
        </a>

        <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_auto] lg:items-end">
            <div>
                <div class="flex flex-wrap gap-2">
                    @if ($job->jobType)
                        <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-bold text-emerald-200">
                            {{ $job->jobType->name }}
                        </span>
                    @endif

                    @if ($job->workSetup)
                        <span class="rounded-full bg-blue-400/15 px-3 py-1 text-xs font-bold text-blue-200">
                            {{ $job->workSetup->name }}
                        </span>
                    @endif

                    @if ($job->is_featured)
                        <span class="rounded-full bg-amber-400/15 px-3 py-1 text-xs font-bold text-amber-200">
                            Featured
                        </span>
                    @endif
                </div>

                <h1 class="mt-5 max-w-4xl font-display text-4xl font-extrabold tracking-tight sm:text-5xl">
                    {{ $job->title }}
                </h1>

                <div class="mt-5 flex flex-wrap gap-5 text-sm text-slate-300">
                    <span class="flex items-center gap-2">
                        <i data-lucide="building-2" class="size-4"></i>
                        {{ $job->company?->name }}
                    </span>

                    <span class="flex items-center gap-2">
                        <i data-lucide="map-pin" class="size-4"></i>
                        {{ $job->location ?? 'Location not specified' }}
                    </span>

                    <span class="flex items-center gap-2">
                        <i data-lucide="clock-3" class="size-4"></i>
                        {{ $job->published_at?->diffForHumans() }}
                    </span>
                </div>
            </div>

            @include('jobs.partials.apply-button', [
                'job' => $job,
                'existingApplication' => $existingApplication,
            ])
        </div>
    </div>
</section>

<section class="py-16">
    <div class="mx-auto grid max-w-7xl gap-8 px-5 lg:grid-cols-[minmax(0,1fr)_340px] lg:px-8">
        <article class="space-y-8">
            <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                <h2 class="font-display text-2xl font-extrabold">Job Description</h2>
                <div class="mt-5 whitespace-pre-line text-sm leading-8 text-slate-600">
                    {{ $job->description }}
                </div>
            </div>

            @if ($job->responsibilities)
                <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                    <h2 class="font-display text-2xl font-extrabold">Responsibilities</h2>
                    <div class="mt-5 whitespace-pre-line text-sm leading-8 text-slate-600">
                        {{ $job->responsibilities }}
                    </div>
                </div>
            @endif

            @if ($job->qualifications)
                <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                    <h2 class="font-display text-2xl font-extrabold">Qualifications</h2>
                    <div class="mt-5 whitespace-pre-line text-sm leading-8 text-slate-600">
                        {{ $job->qualifications }}
                    </div>
                </div>
            @endif

            @if ($job->benefits)
                <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                    <h2 class="font-display text-2xl font-extrabold">Benefits</h2>
                    <div class="mt-5 whitespace-pre-line text-sm leading-8 text-slate-600">
                        {{ $job->benefits }}
                    </div>
                </div>
            @endif

            @if ($job->skills->isNotEmpty())
                <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                    <h2 class="font-display text-2xl font-extrabold">Required Skills</h2>

                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach ($job->skills as $skill)
                            <span class="rounded-full bg-brand-50 px-4 py-2 text-sm font-bold text-brand-700">
                                {{ $skill->name }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif
        </article>

        <aside class="space-y-5">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-display text-xl font-extrabold">Job Overview</h2>

                <div class="mt-6 grid gap-5">
                    <div class="flex gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                            <i data-lucide="wallet" class="size-5"></i>
                        </span>
                        <div>
                            <small class="text-xs text-slate-400">Salary</small>
                            <p class="mt-1 text-sm font-bold">{{ $job->salary_display }}</p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-blue-50 text-blue-600">
                            <i data-lucide="briefcase-business" class="size-5"></i>
                        </span>
                        <div>
                            <small class="text-xs text-slate-400">Experience</small>
                            <p class="mt-1 text-sm font-bold">{{ $job->experienceLevel?->name ?? 'Not specified' }}</p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                            <i data-lucide="graduation-cap" class="size-5"></i>
                        </span>
                        <div>
                            <small class="text-xs text-slate-400">Education</small>
                            <p class="mt-1 text-sm font-bold">{{ $job->educationLevel?->name ?? 'Not specified' }}</p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-orange-50 text-orange-600">
                            <i data-lucide="calendar-days" class="size-5"></i>
                        </span>
                        @if ($job->gender_requirement)
                            <div>
                                <p class="text-sm text-slate-500">Gender Requirement</p>
                                <p class="mt-1 text-sm font-bold">{{ ucfirst($job->gender_requirement) }}</p>
                            </div>
                        @endif
                        <div>
                            <small class="text-xs text-slate-400">Application Deadline</small>
                            <p class="mt-1 text-sm font-bold">{{ $job->closes_at?->format('F d, Y g:i A T') ?? 'Open until filled' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl bg-gradient-to-br from-navy-950 to-brand-800 p-6 text-white shadow-xl">
                <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-cyan-300">
                    About the Company
                </span>

                <h2 class="mt-4 font-display text-2xl font-extrabold">
                    {{ $job->company?->name }}
                </h2>

                <p class="mt-3 line-clamp-5 text-sm leading-7 text-slate-300">
                    {{ $job->company?->description ?: 'Learn more about this employer and their available opportunities.' }}
                </p>

                @if ($job->company)
                    <a
                        href="{{ route('companies.show', $job->company) }}"
                        class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-white"
                    >
                        View Company
                        <i data-lucide="arrow-right" class="size-4"></i>
                    </a>
                @endif
            </div>
        </aside>
    </div>
</section>

@if ($relatedJobs->isNotEmpty())
    <section class="border-t border-slate-200 bg-white py-16">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <h2 class="font-display text-3xl font-extrabold">Related Jobs</h2>

            <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                @forelse ($relatedJobs ?? collect() as $relatedJob)
                    {{-- existing related-job card --}}
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                        <p class="text-sm text-slate-500">
                            No related jobs available.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endif
@endsection
