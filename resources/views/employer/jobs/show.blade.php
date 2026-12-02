@extends('layouts.employer')

@section('title', $job->title)
@section('page_title', 'Job Details')

@section('content')
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <a href="{{ route('employer.jobs.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-brand-600">
        <i data-lucide="arrow-left" class="size-4"></i> Back to job posts
    </a>

    <div class="flex gap-3">
        <a href="{{ route('employer.jobs.edit', $job) }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-sm font-bold text-slate-600">
            <i data-lucide="pencil" class="size-4"></i> Edit
        </a>
        <a href="{{ route('employer.applicants.index', ['job_id' => $job->id]) }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-4 text-sm font-bold text-white">
            <i data-lucide="users-round" class="size-4"></i> Applicants
        </a>
    </div>
</div>

<div class="mt-7 grid gap-7 xl:grid-cols-[minmax(0,1fr)_340px]">
    <div class="space-y-7">
        <section class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
            <div class="flex flex-wrap gap-2">
                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold capitalize text-blue-700">{{ $job->posting_status }}</span>
                <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold capitalize text-brand-700">{{ $job->approval_status }}</span>
                @if ($job->is_urgent)<span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-rose-700">Urgent</span>@endif
            </div>

            <h2 class="mt-5 font-display text-3xl font-extrabold">{{ $job->title }}</h2>
            <p class="mt-2 text-sm font-semibold text-brand-600">{{ $job->company?->name }}</p>

            <div class="mt-5 flex flex-wrap gap-5 text-sm text-slate-500">
                <span class="flex items-center gap-2"><i data-lucide="map-pin" class="size-4"></i>{{ $job->location ?: 'Not specified' }}</span>
                <span class="flex items-center gap-2"><i data-lucide="briefcase" class="size-4"></i>{{ $job->jobType?->name }}</span>
                <span class="flex items-center gap-2"><i data-lucide="laptop" class="size-4"></i>{{ $job->workSetup?->name }}</span>
            </div>
        </section>

        {{-- Selected Job Skills --}}
        <section class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="grid size-9 place-items-center rounded-xl bg-emerald-50 text-emerald-700">
                            <i data-lucide="badge-check" class="size-4"></i>
                        </span>
                        <h2 class="font-display text-2xl font-extrabold">Job Skills</h2>
                    </div>
                    <p class="mt-2 text-sm text-slate-500">
                        Skills selected as relevant requirements for this job post.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-extrabold text-emerald-700">
                    <i data-lucide="check-circle-2" class="size-3.5"></i>
                    {{ $job->skills->count() }} Selected
                </span>
            </div>

            @if ($job->skills->isNotEmpty())
                <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($job->skills->sortBy('name') as $skill)
                        <div class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                                <i data-lucide="check" class="size-4"></i>
                            </span>

                            <div class="min-w-0">
                                <p class="truncate text-sm font-extrabold text-slate-900">
                                    {{ $skill->name }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    Selected Skill
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                    <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-white text-slate-400 shadow-sm">
                        <i data-lucide="list-checks" class="size-5"></i>
                    </span>
                    <p class="mt-3 text-sm font-extrabold text-slate-700">No skills selected</p>
                    <p class="mt-1 text-xs text-slate-500">
                        Edit this job post to add relevant skills.
                    </p>
                </div>
            @endif
        </section>

        @if (($job->seminar_requirement ?? 'none') !== 'none' && $job->seminar)
            <section class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="flex items-start gap-4">
                        <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-violet-50 text-violet-700">
                            <i data-lucide="presentation" class="size-5"></i>
                        </span>
                        <div>
                            <h2 class="font-display text-2xl font-extrabold">Seminar Requirement</h2>
                            <p class="mt-1 text-sm text-slate-500">
                                {{ $job->seminar_requirement === 'required' ? 'Applicants must attend this seminar.' : 'This seminar is recommended but optional.' }}
                            </p>
                        </div>
                    </div>
                    <span class="inline-flex w-fit rounded-full px-3 py-1.5 text-xs font-extrabold
                        {{ $job->seminar_requirement === 'required' ? 'bg-rose-50 text-rose-700' : 'bg-blue-50 text-blue-700' }}">
                        {{ ucfirst($job->seminar_requirement) }}
                    </span>
                </div>

                <div class="mt-5 rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <p class="font-extrabold text-slate-900">{{ $job->seminar->title }}</p>
                    <div class="mt-3 flex flex-wrap gap-4 text-sm text-slate-500">
                        <span class="flex items-center gap-2">
                            <i data-lucide="calendar" class="size-4"></i>
                            {{ $job->seminar->seminar_date?->format('M d, Y') }}
                        </span>
                        <span class="flex items-center gap-2">
                            <i data-lucide="map-pin" class="size-4"></i>
                            {{ $job->seminar->platform }}
                        </span>
                    </div>
                </div>
            </section>
        @endif

        @foreach ([
            ['Job Description', $job->description],
            ['Benefits', $job->benefits],
        ] as $section)
            @if ($section[1])
                <section class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                    <h2 class="font-display text-2xl font-extrabold">{{ $section[0] }}</h2>
                    <div class="mt-4 whitespace-pre-line text-sm leading-8 text-slate-600">{{ $section[1] }}</div>
                </section>
            @endif
        @endforeach
    </div>

    <aside class="space-y-5">
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-display text-xl font-extrabold">Overview</h2>
            <div class="mt-5 grid gap-4 text-sm">
                <div><small class="text-slate-400">Reference</small><p class="mt-1 font-bold">{{ $job->reference_no }}</p></div>
                <div><small class="text-slate-400">Salary</small><p class="mt-1 font-bold">{{ $job->salary_display }}</p></div>
                <div><small class="text-slate-400">Positions</small><p class="mt-1 font-bold">{{ $job->number_of_positions }}</p></div>
                <div><small class="text-slate-400">Applications</small><p class="mt-1 font-bold">{{ $job->applications_count }}</p></div>
                <div><small class="text-slate-400">Gender Requirement</small><p class="mt-1 font-bold">{{ ucfirst($job->gender_requirement ?? 'No preference') }}</p></div>
                <div><small class="text-slate-400">Closes ({{ config('app.timezone') }})</small><p class="mt-1 font-bold">{{ $job->closes_at?->format('M d, Y g:i A') ?? 'Not specified' }}</p></div>
            </div>
        </section>

        @if ($job->approval_status === 'rejected' || in_array($job->posting_status, ['closed', 'expired'], true))
            <section class="rounded-3xl border border-rose-200 bg-rose-50 p-6 text-rose-800">
                <h2 class="font-display text-lg font-extrabold">Rejection Reason</h2>
                <p class="mt-3 text-sm leading-7">{{ $job->rejection_reason }}</p>
            </section>
        @endif
    </aside>
</div>
@endsection
