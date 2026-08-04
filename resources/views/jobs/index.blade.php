@extends('layouts.public')

@section('title', $pageTitle.' — OSY_SkiMat')
@section('meta_description', $pageDescription)

@section('content')
<x-public-page-header
    eyebrow="Career Opportunities"
    :title="$pageTitle"
    :description="$pageDescription"
/>

<section class="relative z-10 -mt-8 pb-24">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <form
            action="{{ request()->url() }}"
            method="GET"
            class="rounded-3xl border border-slate-200 bg-white p-5 shadow-2xl shadow-slate-300/40"
        >
            <div class="grid gap-4 lg:grid-cols-[1.35fr_repeat(3,1fr)_auto]">
                <label class="flex min-h-14 items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 focus-within:border-brand-500 focus-within:bg-white focus-within:ring-4 focus-within:ring-brand-100">
                    <i data-lucide="search" class="size-5 shrink-0 text-slate-400"></i>
                    <input
                        name="keyword"
                        value="{{ request('keyword') }}"
                        placeholder="Job title, keyword, or company"
                        class="w-full border-0 bg-transparent text-sm outline-none"
                    >
                </label>

                <select
                    name="category"
                    class="min-h-14 rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
                >
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <select
                    name="job_type"
                    class="min-h-14 rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
                >
                    <option value="">All job types</option>
                    @foreach ($jobTypes as $jobType)
                        <option value="{{ $jobType->slug }}" @selected(request('job_type') === $jobType->slug)>
                            {{ $jobType->name }}
                        </option>
                    @endforeach
                </select>

                <select
                    name="work_setup"
                    class="min-h-14 rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
                >
                    <option value="">All work setups</option>
                    @foreach ($workSetups as $workSetup)
                        <option value="{{ $workSetup->slug }}" @selected(request('work_setup') === $workSetup->slug)>
                            {{ $workSetup->name }}
                        </option>
                    @endforeach
                </select>

                <button class="min-h-14 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-6 text-sm font-extrabold text-white shadow-lg shadow-brand-900/20">
                    Search
                </button>
            </div>
            
        </form>

        <div class="mt-10 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-display text-2xl font-extrabold text-slate-900">
                    Available Opportunities
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    {{ number_format($jobs->total()) }} job{{ $jobs->total() === 1 ? '' : 's' }} found
                </p>
            </div>

            @if (request()->hasAny(['keyword', 'category', 'job_type', 'work_setup']))
                <a
                    href="{{ request()->url() }}"
                    class="inline-flex items-center gap-2 text-sm font-bold text-brand-600"
                >
                    <i data-lucide="rotate-ccw" class="size-4"></i>
                    Clear filters
                </a>
            @endif
        </div>

        @if ($jobs->isNotEmpty())
            <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($jobs as $job)
                    <x-public-job-card :job="$job" />
                @endforeach
            </div>

            <div class="mt-10">
                {{ $jobs->links() }}
            </div>
        @else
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
        @endif
    </div>
</section>
@endsection
