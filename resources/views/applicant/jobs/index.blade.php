@extends('layouts.applicant')

@section('title', 'Find Job')
@section('page_title', 'Find Job')

@section('content')
<div>
    <h2 class="font-display text-3xl font-extrabold">Find Job</h2>
    <p class="mt-2 text-sm text-slate-500">Explore available opportunities without leaving your applicant portal.</p>
</div>

<section class="mt-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm"
    x-data="{
        search: '',
        category: '',
        type: '',
        setup: '',
        matches(el) {
            const text = (el.dataset.search || '').toLowerCase();
            return (!this.search || text.includes(this.search.toLowerCase()))
                && (!this.category || el.dataset.category === this.category)
                && (!this.type || el.dataset.type === this.type)
                && (!this.setup || el.dataset.setup === this.setup);
        }
    }">
    <div class="grid gap-3 lg:grid-cols-[1.4fr_repeat(3,minmax(0,220px))]">
        <div data-voice-job-search class="flex min-h-12 items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4">
            <i data-lucide="search" class="size-4 text-slate-400"></i>
            <input x-model.debounce.100ms="search" type="search" placeholder="Search job, company, skill or location"
                aria-label="Search jobs" data-speech-input
                class="w-full min-w-0 border-0 bg-transparent p-0 text-sm outline-none focus:ring-0">
            <x-job-search-mic />
        </div>

        <select x-model="category" class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->slug }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <select x-model="type" class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm">
            <option value="">All job types</option>
            @foreach ($jobTypes as $jobType)
                <option value="{{ $jobType->slug }}">{{ $jobType->name }}</option>
            @endforeach
        </select>

        <select x-model="setup" class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm">
            <option value="">All work setups</option>
            @foreach ($workSetups as $workSetup)
                <option value="{{ $workSetup->slug }}">{{ $workSetup->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mt-7 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($jobs as $job)
            <article
                x-show="matches($el)"
                x-transition.opacity
                data-search="{{ strtolower($job->title.' '.$job->company?->name.' '.$job->location.' '.$job->category?->name) }}"
                data-category="{{ $job->category?->slug }}"
                data-type="{{ $job->jobType?->slug }}"
                data-setup="{{ $job->workSetup?->slug }}"
                class="flex h-full flex-col rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-brand-600">{{ $job->company?->name }}</p>
                        <h3 class="mt-2 font-display text-xl font-extrabold">
                            <a href="{{ route('jobs.show', $job) }}" class="hover:text-brand-600">{{ $job->title }}</a>
                        </h3>
                    </div>

                    @if (in_array($job->id, $savedJobIds, true))
                        <span title="Saved" class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                            <i data-lucide="bookmark-check" class="size-5"></i>
                        </span>
                    @else
                        <form action="{{ route('applicant.saved-jobs.store', $job) }}" method="POST">
                            @csrf
                            <button type="submit" title="Save job"
                                class="grid size-10 shrink-0 place-items-center rounded-xl text-slate-400 transition hover:bg-brand-50 hover:text-brand-600">
                                <i data-lucide="bookmark" class="size-5"></i>
                            </button>
                        </form>
                    @endif
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    @if ($job->jobType)<span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">{{ $job->jobType->name }}</span>@endif
                    @if ($job->workSetup)<span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">{{ $job->workSetup->name }}</span>@endif
                </div>

                <div class="mt-5 flex-1 space-y-2 text-sm text-slate-500">
                    <p>{{ $job->location ?? 'Location not specified' }}</p>
                    <p>{{ $job->salary_display }}</p>
                </div>

                <div class="mt-5 border-t border-slate-100 pt-5">
                    <a href="{{ route('jobs.show', $job) }}" class="text-sm font-extrabold text-brand-600">View Job →</a>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
