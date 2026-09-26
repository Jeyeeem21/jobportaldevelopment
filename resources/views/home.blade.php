@extends('layouts.app')

@section('title', \App\Models\SiteSetting::getValue('meta_title', ($siteSettings['name'] ?? 'JobPortal').' — Find Your Next Opportunity'))
@section('meta_description', \App\Models\SiteSetting::getValue('meta_description', $siteSettings['description'] ?? ''))

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-navy-950 via-[#082252] to-[#2a0d72] text-white">
    <div class="absolute -left-24 bottom-0 size-72 rounded-full bg-blue-500/10 blur-3xl"></div>
    <div class="absolute right-1/4 top-10 size-60 rounded-full bg-cyan-400/10 blur-3xl"></div>
    <div class="absolute -right-24 bottom-0 size-96 rotate-12 bg-gradient-to-br from-transparent via-brand-500/20 to-fuchsia-500/60 blur-2xl"></div>
<div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 28px 28px;"></div>
    <div class="relative mx-auto grid min-h-[620px] max-w-7xl items-center gap-12 px-5 py-16 lg:grid-cols-[1.08fr_.92fr] lg:px-8 lg:py-20">
        <div class="relative z-10">
            <span class="font-serif text-lg italic text-amber-300">{{ \App\Models\SiteSetting::getValue('hero_badge', 'Your dream job is waiting') }}</span>

            <h1 class="mt-4 max-w-3xl font-display text-5xl font-extrabold leading-[1.05] tracking-[-0.04em] sm:text-6xl lg:text-7xl">
                {{ \App\Models\SiteSetting::getValue('hero_title', 'Find the perfect job that fits your life.') }}
            </h1>

            <p class="mt-6 max-w-2xl text-base leading-8 text-slate-300 sm:text-lg">
                {{ \App\Models\SiteSetting::getValue('hero_description', 'Explore opportunities from trusted companies and take the next step in your career journey.') }}
            </p>

            <div
                x-data="{ tab: 'jobs' }"
                class="mt-9 max-w-3xl rounded-3xl border border-white/10 bg-navy-950/70 p-4 shadow-2xl shadow-black/30 backdrop-blur-xl"
            >
                {{-- Tabs --}}
                <div class="flex gap-8 border-b border-white/10 px-2">
                    <button
                        type="button"
                        @click="tab = 'jobs'"
                        :class="tab === 'jobs'
                            ? 'border-brand-400 text-white'
                            : 'border-transparent text-slate-400'"
                        class="flex items-center gap-2 border-b-2 px-1 pb-3 text-sm font-bold transition"
                    >
                        <i data-lucide="search" class="size-4"></i>
                        Find a Job
                    </button>

                    <button
                        type="button"
                        @click="tab = 'companies'"
                        :class="tab === 'companies'
                            ? 'border-brand-400 text-white'
                            : 'border-transparent text-slate-400'"
                        class="flex items-center gap-2 border-b-2 px-1 pb-3 text-sm font-bold transition"
                    >
                        <i data-lucide="building-2" class="size-4"></i>
                        Find a Company
                    </button>
                </div>

                {{-- Job Search --}}
                <form
                    x-show="tab === 'jobs'"
                    x-transition
                    action="{{ route('jobs.index') }}"
                    method="GET"
                    class="mt-4 grid gap-3 lg:grid-cols-[1.2fr_.85fr_auto]"
                >
                    <label class="flex min-h-14 items-center gap-3 rounded-xl bg-white px-4 text-slate-400">
                        <i data-lucide="search" class="size-5 shrink-0"></i>

                        <input
                            type="text"
                            name="keyword"
                            placeholder="Job title, keywords, or company"
                            class="w-full border-0 bg-transparent text-sm text-slate-900 outline-none"
                        >
                    </label>


                    <button
                        type="submit"
                        class="inline-flex min-h-14 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-6 text-sm font-bold text-white shadow-lg shadow-brand-900/30 transition hover:-translate-y-0.5"
                    >
                        <i data-lucide="search" class="size-5"></i>
                        Search Jobs
                    </button>
                </form>

                {{-- Company Search --}}
                <form
                    x-cloak
                    x-show="tab === 'companies'"
                    x-transition
                    action="{{ route('companies.index') }}"
                    method="GET"
                    class="mt-4 grid gap-3 lg:grid-cols-[1.2fr_.85fr_auto]"
                >
                    <label class="flex min-h-14 items-center gap-3 rounded-xl bg-white px-4 text-slate-400">
                        <i data-lucide="building-2" class="size-5 shrink-0"></i>

                        <input
                            type="text"
                            name="keyword"
                            placeholder="Company name or industry"
                            class="w-full border-0 bg-transparent text-sm text-slate-900 outline-none"
                        >
                    </label>


                    <button
                        type="submit"
                        class="inline-flex min-h-14 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-6 text-sm font-bold text-white shadow-lg shadow-brand-900/30 transition hover:-translate-y-0.5"
                    >
                        <i data-lucide="search" class="size-5"></i>
                        Search Companies
                    </button>
                </form>

                {{-- Popular Searches --}}
                <div
                    x-show="tab === 'jobs'"
                    class="mt-4 flex flex-wrap items-center gap-2 text-xs"
                >
                    <strong class="text-white">Popular searches:</strong>

                    <a
                        href="{{ route('jobs.index', ['keyword' => 'Web Developer']) }}"
                        class="rounded-full border border-slate-600 px-3 py-1.5 text-slate-300 transition hover:border-brand-400 hover:text-white"
                    >
                        Web Developer
                    </a>

                    <a
                        href="{{ route('jobs.index', ['keyword' => 'Graphic Designer']) }}"
                        class="rounded-full border border-slate-600 px-3 py-1.5 text-slate-300 transition hover:border-brand-400 hover:text-white"
                    >
                        Graphic Designer
                    </a>

                    <a
                        href="{{ route('jobs.index', ['keyword' => 'Marketing']) }}"
                        class="rounded-full border border-slate-600 px-3 py-1.5 text-slate-300 transition hover:border-brand-400 hover:text-white"
                    >
                        Marketing
                    </a>

                    <a
                        href="{{ route('jobs.index', ['keyword' => 'Data Analyst']) }}"
                        class="rounded-full border border-slate-600 px-3 py-1.5 text-slate-300 transition hover:border-brand-400 hover:text-white"
                    >
                        Data Analyst
                    </a>

                    <a
                        href="{{ route('jobs.remote') }}"
                        class="rounded-full border border-slate-600 px-3 py-1.5 text-slate-300 transition hover:border-brand-400 hover:text-white"
                    >
                        Remote
                    </a>
                </div>

                <div
                    x-cloak
                    x-show="tab === 'companies'"
                    class="mt-4 flex flex-wrap items-center gap-2 text-xs"
                >
                    <strong class="text-white">Popular industries:</strong>

                    @foreach (['Technology', 'Healthcare', 'Finance', 'BPO'] as $industry)
                        <a
                            href="{{ route('companies.index', ['keyword' => $industry]) }}"
                            class="rounded-full border border-slate-600 px-3 py-1.5 text-slate-300 transition hover:border-brand-400 hover:text-white"
                        >
                            {{ $industry }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="relative min-h-[430px] lg:min-h-[520px]">
            <div class="absolute inset-0 overflow-hidden rounded-[2.5rem] border border-white/10 bg-white/5 shadow-2xl shadow-black/30">
                <img
                    src="{{ \App\Models\SiteSetting::getValue('hero_image') ? asset('storage/'.\App\Models\SiteSetting::getValue('hero_image')) : 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1200&q=85' }}"
                    alt="Professionals collaborating"
                    class="h-full w-full object-cover opacity-90"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-navy-950 via-transparent to-transparent"></div>
            </div>

            <div class="absolute -left-4 top-10 flex items-center gap-3 rounded-2xl bg-gradient-to-r from-amber-500 to-orange-500 p-4 shadow-2xl shadow-orange-950/30 sm:left-4">
                <span class="grid size-10 place-items-center rounded-xl bg-white/15"><i data-lucide="briefcase" class="size-5"></i></span>
                <span><strong class="block text-sm">10,000+</strong><small class="text-xs text-white/80">Jobs available</small></span>
            </div>

            <div class="absolute -right-4 bottom-10 flex items-center gap-3 rounded-2xl bg-gradient-to-r from-emerald-500 to-cyan-500 p-4 shadow-2xl shadow-emerald-950/30 sm:right-4">
                <span class="grid size-10 place-items-center rounded-xl bg-white/15"><i data-lucide="users" class="size-5"></i></span>
                <span><strong class="block text-sm">Join 50,000+</strong><small class="text-xs text-white/80">Happy job seekers</small></span>
            </div>
        </div>
    </div>
</section>

@if(\App\Models\SiteSetting::getValue('show_home_stats', true))
<section class="relative z-10 -mt-10">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="grid overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl shadow-slate-300/40 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $stats = [
                    ['users', '50,000+', 'Active Job Seekers', 'bg-blue-50 text-blue-600'],
                    ['building-2', '15,000+', 'Companies Hiring', 'bg-emerald-50 text-emerald-600'],
                    ['briefcase-business', '10,000+', 'Job Openings', 'bg-brand-50 text-brand-600'],
                    ['badge-check', '25,000+', 'Successful Hires', 'bg-orange-50 text-orange-600'],
                ];
            @endphp

            @foreach ($stats as $stat)
                <div class="flex items-center gap-4 border-b border-slate-200 p-6 last:border-b-0 sm:border-r sm:[&:nth-child(2)]:border-r-0 lg:border-b-0 lg:[&:nth-child(2)]:border-r lg:last:border-r-0">
                    <span class="grid size-14 shrink-0 place-items-center rounded-full {{ $stat[3] }}">
                        <i data-lucide="{{ $stat[0] }}" class="size-6"></i>
                    </span>
                    <span>
                        <strong class="block font-display text-2xl font-extrabold">{{ $stat[1] }}</strong>
                        <small class="text-xs text-slate-500">{{ $stat[2] }}</small>
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if(\App\Models\SiteSetting::getValue('show_categories', true))
<section id="categories" class="py-24">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-brand-600">
                Explore Opportunities
            </span>

            <h2 class="mt-3 font-display text-4xl font-extrabold tracking-tight text-slate-900">
                Find Opportunities That Match Your Skills
            </h2>

            <p class="mt-4 text-slate-500">
                Discover jobs and opportunities based on your skills, experience, and interests —
                with options for different educational backgrounds.
            </p>
        </div>

        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">

            {{-- Food & Hospitality --}}
            <x-category-card
                icon="utensils"
                title="Food & Hospitality"
                jobs="Service Crew, Kitchen & Hotel"
                gradient="from-orange-500 to-red-700"
                button="{{ route('jobs.index', ['category' => 'Food & Hospitality']) }}"
            />

            {{-- Retail & Sales --}}
            <x-category-card
                icon="shopping-bag"
                title="Retail & Sales"
                jobs="Store Crew, Sales & Merchandising"
                gradient="from-emerald-500 to-emerald-800"
                button="{{ route('jobs.index', ['category' => 'Retail & Sales']) }}"
            />

            {{-- Skilled Trades --}}
            <x-category-card
                icon="hammer"
                title="Skilled Trades"
                jobs="Construction, Welding & Electrical"
                gradient="from-blue-600 to-indigo-900"
                button="{{ route('jobs.index', ['category' => 'Skilled Trades']) }}"
            />

            {{-- Logistics & Delivery --}}
            <x-category-card
                icon="truck"
                title="Logistics & Delivery"
                jobs="Warehouse, Delivery & Packing"
                gradient="from-violet-500 to-purple-800"
                button="{{ route('jobs.index', ['category' => 'Logistics & Delivery']) }}"
            />

            {{-- Automotive & Repair --}}
            <x-category-card
                icon="wrench"
                title="Automotive & Repair"
                jobs="Mechanic, Technician & Maintenance"
                gradient="from-slate-600 to-slate-900"
                button="{{ route('jobs.index', ['category' => 'Automotive & Repair']) }}"
            />

            {{-- Production & Manufacturing --}}
            <x-category-card
                icon="factory"
                title="Production"
                jobs="Factory, Machine & Production"
                gradient="from-cyan-500 to-teal-800"
                button="{{ route('jobs.index', ['category' => 'Production & Manufacturing']) }}"
            />

        </div>
    </div>
</section>
@endif

@if(\App\Models\SiteSetting::getValue('show_featured_jobs', true))
<section class="bg-white py-20" id="featured-jobs">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-[0.28em] text-brand-600">
                    Hand-picked Opportunities
                </span>

                <h2 class="mt-4 font-display text-4xl font-extrabold tracking-tight text-navy-950 sm:text-5xl">
                    Featured Jobs
                </h2>
            </div>

            <a
                href="{{ route('jobs.featured') }}"
                class="inline-flex items-center gap-2 text-sm font-extrabold text-brand-600 transition hover:text-brand-700"
            >
                View All Jobs
                <i data-lucide="arrow-right" class="size-4"></i>
            </a>
        </div>

        <div class="mt-10 grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_330px]">
            {{-- Job listings --}}
            <div>
                @if ($featuredJobs->isNotEmpty())
                    <div class="grid gap-4">
                        @foreach ($featuredJobs as $job)
                            <article
                                class="group rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-xl sm:p-6"
                            >
                                <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                                    {{-- Company logo --}}
                                    <div class="grid size-16 shrink-0 place-items-center overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                                        @if ($job->company?->logo)
                                            <img
                                                src="{{ asset('storage/'.$job->company->logo) }}"
                                                alt="{{ $job->company->name }}"
                                                class="h-full w-full object-cover"
                                            >
                                        @else
                                            <span class="font-display text-2xl font-extrabold text-brand-600">
                                                {{ strtoupper(substr($job->company?->name ?? 'J', 0, 1)) }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Main details --}}
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-start justify-between gap-4">
                                            <div class="min-w-0">
                                                <h3 class="truncate font-display text-lg font-extrabold text-navy-950 sm:text-xl">
                                                    <a
                                                        href="{{ route('jobs.show', $job) }}"
                                                        class="transition hover:text-brand-600"
                                                    >
                                                        {{ $job->title }}
                                                    </a>
                                                </h3>

                                                @if ($job->company)
                                                    <a
                                                        href="{{ route('companies.show', $job->company) }}"
                                                        class="mt-1 inline-flex items-center gap-1.5 text-sm font-bold text-blue-600 hover:text-blue-700"
                                                    >
                                                        {{ $job->company->name }}

                                                        @if ($job->company->verification_status === 'verified')
                                                            <i
                                                                data-lucide="badge-check"
                                                                class="size-4 fill-blue-600 text-white"
                                                            ></i>
                                                        @endif
                                                    </a>
                                                @endif
                                            </div>

                                            {{-- Save job --}}
                                            @auth
                                                @if (auth()->user()->isApplicant())
                                                    @if ($job->is_saved)
                                                        @php
                                                            $savedJob = auth()
                                                                ->user()
                                                                ->savedJobs()
                                                                ->where('job_id', $job->id)
                                                                ->first();
                                                        @endphp

                                                        @if ($savedJob)
                                                            <form
                                                                action="{{ route('applicant.saved-jobs.destroy', $savedJob) }}"
                                                                method="POST"
                                                            >
                                                                @csrf
                                                                @method('DELETE')

                                                                <button
                                                                    type="submit"
                                                                    class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600 transition hover:bg-brand-100"
                                                                    title="Remove saved job"
                                                                >
                                                                    <i
                                                                        data-lucide="bookmark"
                                                                        class="size-5 fill-current"
                                                                    ></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @else
                                                        <form
                                                            action="{{ route('applicant.saved-jobs.store', $job) }}"
                                                            method="POST"
                                                        >
                                                            @csrf

                                                            <button
                                                                type="submit"
                                                                class="grid size-10 shrink-0 place-items-center rounded-xl text-slate-400 transition hover:bg-brand-50 hover:text-brand-600"
                                                                title="Save job"
                                                            >
                                                                <i data-lucide="bookmark" class="size-5"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endif
                                            @else
                                                <a
                                                    href="{{ route('login') }}"
                                                    class="grid size-10 shrink-0 place-items-center rounded-xl text-slate-400 transition hover:bg-brand-50 hover:text-brand-600"
                                                    title="Login to save job"
                                                >
                                                    <i data-lucide="bookmark" class="size-5"></i>
                                                </a>
                                            @endauth
                                        </div>

                                        {{-- Job metadata --}}
                                        <div class="mt-4 flex flex-wrap gap-x-4 gap-y-2 text-xs text-slate-500 sm:text-sm">
                                            <span class="inline-flex items-center gap-1.5">
                                                <i data-lucide="map-pin" class="size-4 text-slate-400"></i>
                                                {{ $job->location ?: 'Location not specified' }}
                                            </span>

                                            @if ($job->workSetup)
                                                <span class="inline-flex items-center gap-1.5">
                                                    <i data-lucide="laptop" class="size-4 text-slate-400"></i>
                                                    {{ $job->workSetup->name }}
                                                </span>
                                            @endif

                                            <span class="inline-flex items-center gap-1.5">
                                                <i data-lucide="wallet-cards" class="size-4 text-slate-400"></i>
                                                {{ $job->salary_display }}
                                            </span>
                                        </div>

                                        {{-- Tags --}}
                                        <div class="mt-4 flex flex-wrap gap-2">
                                            @if ($job->jobType)
                                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-extrabold text-emerald-700">
                                                    {{ $job->jobType->name }}
                                                </span>
                                            @endif

                                            @if ($job->category)
                                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-extrabold text-slate-600">
                                                    {{ $job->category->name }}
                                                </span>
                                            @endif

                                            @if ($job->is_urgent)
                                                <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-extrabold text-rose-700">
                                                    Urgent
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Right actions --}}
                                    <div class="flex shrink-0 items-center justify-between gap-5 sm:block sm:min-w-36 sm:text-right">
                                        <small class="block text-xs text-slate-400">
                                            {{ $job->published_at?->diffForHumans() ?? 'Recently posted' }}
                                        </small>

                                        @auth
                                            @if (auth()->user()->isApplicant())
                                                <a
                                                    href="{{ route('jobs.show', $job) }}"
                                                    class="mt-0 inline-flex min-h-11 items-center justify-center rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-6 text-sm font-extrabold text-white shadow-lg shadow-brand-900/20 transition hover:-translate-y-0.5 sm:mt-5"
                                                >
                                                    Apply Now
                                                </a>
                                            @elseif (auth()->user()->isEmployer())
                                                <a
                                                    href="{{ route('jobs.show', $job) }}"
                                                    class="mt-0 inline-flex min-h-11 items-center justify-center rounded-xl border border-brand-200 bg-brand-50 px-5 text-sm font-extrabold text-brand-700 sm:mt-5"
                                                >
                                                    View Job
                                                </a>
                                            @else
                                                <a
                                                    href="{{ route('jobs.show', $job) }}"
                                                    class="mt-0 inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-200 px-5 text-sm font-extrabold text-slate-700 sm:mt-5"
                                                >
                                                    View Job
                                                </a>
                                            @endif
                                        @else
                                            <a
                                                href="{{ route('login') }}"
                                                class="mt-0 inline-flex min-h-11 items-center justify-center rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-6 text-sm font-extrabold text-white shadow-lg shadow-brand-900/20 transition hover:-translate-y-0.5 sm:mt-5"
                                            >
                                                Apply Now
                                            </a>
                                        @endauth
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 px-6 py-16 text-center">
                        <span class="mx-auto grid size-20 place-items-center rounded-full bg-brand-50 text-brand-600">
                            <i data-lucide="briefcase-business" class="size-9"></i>
                        </span>

                        <h3 class="mt-5 font-display text-2xl font-extrabold">
                            No featured jobs yet
                        </h3>

                        <p class="mx-auto mt-3 max-w-md text-sm leading-7 text-slate-500">
                            Approved and published featured jobs will appear here.
                        </p>

                        <a
                            href="{{ route('jobs.index') }}"
                            class="mt-6 inline-flex min-h-12 items-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-5 text-sm font-extrabold text-white"
                        >
                            Browse All Jobs
                            <i data-lucide="arrow-right" class="size-4"></i>
                        </a>
                    </div>
                @endif
            </div>

            {{-- Right sidebar --}}
            <aside class="grid gap-5">
                @guest
                    <article class="overflow-hidden rounded-[2rem] bg-gradient-to-br from-navy-950 to-[#173568] p-7 text-white shadow-xl">
                        <div class="grid h-32 place-items-center rounded-2xl bg-gradient-to-br from-brand-500/20 to-cyan-500/10">
                            <i data-lucide="user-round-search" class="size-20 text-brand-300"></i>
                        </div>

                        <h3 class="mt-7 font-display text-2xl font-extrabold">
                            Create Your Profile
                        </h3>

                        <p class="mt-3 text-sm leading-7 text-slate-300">
                            Get discovered by top employers and receive personalized job recommendations.
                        </p>

                        <div class="mt-6 grid gap-3 text-sm">
                            @foreach ([
                                'Upload your resume',
                                'Add skills and experience',
                                'Apply with one click',
                            ] as $feature)
                                <div class="flex items-center gap-3">
                                    <i data-lucide="circle-check" class="size-4 shrink-0 text-emerald-400"></i>
                                    <span>{{ $feature }}</span>
                                </div>
                            @endforeach
                        </div>

                        <a
                            href="{{ route('register', ['role' => 'applicant']) }}"
                            class="mt-7 flex min-h-12 items-center justify-center rounded-xl bg-gradient-to-r from-brand-500 to-fuchsia-500 text-sm font-extrabold text-white"
                        >
                            Create Profile Now
                        </a>
                    </article>
                @else
                    @if (auth()->user()->isApplicant())
                        <article class="overflow-hidden rounded-[2rem] bg-gradient-to-br from-navy-950 to-[#173568] p-7 text-white shadow-xl">
                            <div class="flex items-center gap-4">
                                <span class="grid size-16 place-items-center overflow-hidden rounded-2xl bg-white/10">
                                    @if (auth()->user()->avatar)
                                        <img
                                            src="{{ asset('storage/'.auth()->user()->avatar) }}"
                                            alt="{{ auth()->user()->full_name }}"
                                            class="h-full w-full object-cover"
                                        >
                                    @else
                                        <span class="font-display text-2xl font-extrabold">
                                            {{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}
                                        </span>
                                    @endif
                                </span>

                                <div>
                                    <small class="text-xs text-slate-300">Your profile</small>
                                    <h3 class="font-display text-lg font-extrabold">
                                        {{ auth()->user()->full_name }}
                                    </h3>
                                </div>
                            </div>

                            <div class="mt-6 flex items-center justify-between text-sm">
                                <span class="text-slate-300">Profile completion</span>
                                <strong>
                                    {{ auth()->user()->applicantProfile?->profile_completion ?? 0 }}%
                                </strong>
                            </div>

                            <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-white/10">
                                <div
                                    class="h-full rounded-full bg-gradient-to-r from-cyan-400 to-brand-400"
                                    style="width: {{ auth()->user()->applicantProfile?->profile_completion ?? 0 }}%"
                                ></div>
                            </div>

                            <a
                                href="{{ route('applicant.profile.edit') }}"
                                class="mt-6 flex min-h-12 items-center justify-center rounded-xl bg-gradient-to-r from-brand-500 to-fuchsia-500 text-sm font-extrabold"
                            >
                                Complete Your Profile
                            </a>
                        </article>
                    @endif
                @endguest

                @guest
                    <article class="rounded-[2rem] bg-gradient-to-br from-blue-600 to-indigo-800 p-7 text-white shadow-xl">
                        <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-cyan-200">
                            For Applicants
                        </span>

                        <h3 class="mt-5 font-display text-2xl font-extrabold leading-tight">
                            Turn Your Skills Into Opportunities.
                        </h3>

                        <p class="mt-3 text-sm leading-7 text-blue-100">
                            Showcase your skills and connect with the right employers.
                        </p>

                        <a
                            href="{{ route('register', ['role' => 'applicant']) }}"
                            class="mt-6 inline-flex items-center gap-2 text-sm font-extrabold"
                        >
                            Find Opportunities
                            <i data-lucide="arrow-right" class="size-4"></i>
                        </a>
                    </article>
                @else
                    @if (auth()->user()->isEmployer())
                        <article class="rounded-[2rem] bg-gradient-to-br from-blue-600 to-indigo-800 p-7 text-white shadow-xl">
                            <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-cyan-200">
                                Employer Tools
                            </span>

                            <h3 class="mt-5 font-display text-3xl font-extrabold leading-tight">
                                Grow your team.
                            </h3>

                            <p class="mt-3 text-sm leading-7 text-blue-100">
                                Manage your jobs and review current applicants.
                            </p>

                            <a
                                href="{{ route('employer.dashboard') }}"
                                class="mt-6 inline-flex items-center gap-2 text-sm font-extrabold"
                            >
                                Employer Dashboard
                                <i data-lucide="arrow-right" class="size-4"></i>
                            </a>
                        </article>
                    @endif
                @endguest
            </aside>
        </div>
    </div>
</section>
@endif

<section id="companies" class="py-20">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-brand-600">Trusted Employers</span>
                <h2 class="mt-3 font-display text-4xl font-extrabold tracking-tight text-slate-900">Top Companies Hiring</h2>
            </div>

            <a href="#" class="inline-flex items-center gap-2 text-sm font-bold text-brand-600">
                View All Companies
                <i data-lucide="arrow-right" class="size-4"></i>
            </a>
        </div>

        <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-8">
            @foreach (['Google', 'Microsoft', 'Amazon', 'Meta', 'Apple', 'Netflix', 'Airbnb', 'Salesforce'] as $company)
                <a href="#" class="grid min-h-24 place-items-center rounded-2xl border border-slate-200 bg-white p-4 text-center font-display text-base font-extrabold shadow-sm transition hover:-translate-y-1 hover:border-brand-300 hover:text-brand-600 hover:shadow-lg">
                    {{ $company }}
                </a>
            @endforeach
        </div>
    </div>
</section>

<section id="how-it-works" class="relative overflow-hidden bg-gradient-to-br from-navy-950 via-[#082252] to-[#153477] py-24 text-white">
    <div class="absolute right-0 top-0 size-96 rounded-full bg-brand-500/20 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-5 lg:px-8">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-cyan-300">Start Your Journey</span>
            <h2 class="mt-3 font-display text-4xl font-extrabold">How It Works</h2>
            <p class="mt-3 text-slate-300">Find your next opportunity in three simple steps.</p>
        </div>

        <div class="mt-12 grid gap-8 lg:grid-cols-3">
            @php
                $steps = [
                    ['search', '1', 'Search Jobs', 'Browse opportunities that match your skills, interests, and preferred location.', 'from-blue-500 to-brand-600'],
                    ['file-text', '2', 'Apply Easily', 'Submit applications quickly and track every application from one place.', 'from-brand-500 to-fuchsia-600'],
                    ['award', '3', 'Get Hired', 'Connect with employers, attend interviews, and land your dream role.', 'from-emerald-500 to-green-600'],
                ];
            @endphp

            @foreach ($steps as $step)
                <article class="flex items-center gap-5">
                    <div class="relative grid size-20 shrink-0 place-items-center rounded-full bg-gradient-to-br {{ $step[4] }} shadow-2xl shadow-black/20">
                        <i data-lucide="{{ $step[0] }}" class="size-8"></i>
                        <span class="absolute -right-1 -top-1 grid size-7 place-items-center rounded-full bg-white text-xs font-extrabold text-brand-700">{{ $step[1] }}</span>
                    </div>
                    <div>
                        <h3 class="font-display text-xl font-bold">{{ $step[2] }}</h3>
                        <p class="mt-2 text-sm leading-7 text-slate-300">{{ $step[3] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-gradient-to-r from-brand-700 via-brand-600 to-fuchsia-600">
    <div class="mx-auto flex max-w-7xl flex-col gap-7 px-5 py-10 text-white lg:flex-row lg:items-center lg:justify-between lg:px-8">
        <div class="flex items-center gap-5">
            <span class="grid size-16 shrink-0 place-items-center rounded-2xl bg-white/10 backdrop-blur">
                <i data-lucide="mail-open" class="size-8"></i>
            </span>
            <div>
                <h2 class="font-display text-2xl font-bold">Get Job Alerts to Your Inbox</h2>
                <p class="mt-1 text-sm text-white/80">Receive new job openings, career tips, and hiring updates directly by email.</p>
            </div>
        </div>

        <form class="grid w-full max-w-xl gap-3 sm:grid-cols-[1fr_auto]">
            <input type="email" placeholder="Enter your email address" class="min-h-14 rounded-xl border-0 bg-white px-5 text-sm text-slate-900 outline-none">
            <button class="min-h-14 rounded-xl bg-navy-950 px-6 text-sm font-bold text-white shadow-xl">Subscribe Now</button>
        </form>
    </div>
</section>
@endsection
