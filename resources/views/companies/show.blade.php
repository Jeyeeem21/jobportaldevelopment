@extends('layouts.public')

@section('title', $company->name.' — '.($siteSettings['name'] ?? 'JobPortal'))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($company->description), 155))

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-navy-950 via-[#082252] to-[#2a0d72] text-white">
    @if ($company->cover_image)
        <img
            src="{{ asset('storage/'.$company->cover_image) }}"
            alt="{{ $company->name }}"
            class="absolute inset-0 h-full w-full object-cover opacity-20"
        >
    @endif

    <div class="absolute inset-0 bg-gradient-to-r from-navy-950 via-navy-950/90 to-brand-900/50"></div>

    <div class="relative mx-auto max-w-7xl px-5 py-20 lg:px-8">
        <a href="{{ route('companies.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-300 hover:text-white">
            <i data-lucide="arrow-left" class="size-4"></i>
            Back to companies
        </a>

        <div class="mt-8 flex flex-col gap-6 sm:flex-row sm:items-center">
            <div class="grid size-24 shrink-0 place-items-center overflow-hidden rounded-3xl border border-white/15 bg-white text-brand-600 shadow-2xl">
                @if ($company->logo)
                    <img src="{{ asset('storage/'.$company->logo) }}" alt="{{ $company->name }}" class="h-full w-full object-cover">
                @else
                    <span class="font-display text-4xl font-extrabold">{{ strtoupper(substr($company->name, 0, 1)) }}</span>
                @endif
            </div>

            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="font-display text-4xl font-extrabold sm:text-5xl">
                        {{ $company->name }}
                    </h1>

                    @if ($company->verification_status === 'verified')
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-400/15 px-3 py-1 text-xs font-bold text-blue-200">
                            <i data-lucide="badge-check" class="size-4"></i>
                            Verified Employer
                        </span>
                    @endif
                </div>

                <div class="mt-4 flex flex-wrap gap-5 text-sm text-slate-300">
                    <span class="flex items-center gap-2">
                        <i data-lucide="layers-3" class="size-4"></i>
                        {{ $company->industry?->name ?? 'General Industry' }}
                    </span>

                    <span class="flex items-center gap-2">
                        <i data-lucide="map-pin" class="size-4"></i>
                        {{ $company->city?->name ?? 'Location unavailable' }}
                    </span>

                    @if ($company->website)
                        <a href="{{ $company->website }}" target="_blank" rel="noopener" class="flex items-center gap-2 hover:text-white">
                            <i data-lucide="globe-2" class="size-4"></i>
                            Website
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-16">
    <div class="mx-auto grid max-w-7xl gap-8 px-5 lg:grid-cols-[minmax(0,1fr)_330px] lg:px-8">
        <div>
            <article class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                <h2 class="font-display text-2xl font-extrabold">About the Company</h2>
                <div class="mt-5 whitespace-pre-line text-sm leading-8 text-slate-600">
                    {{ $company->description ?: 'Company description is not yet available.' }}
                </div>
            </article>

            <div class="mt-10 flex items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-brand-600">Career Opportunities</span>
                    <h2 class="mt-2 font-display text-3xl font-extrabold">Open Jobs</h2>
                </div>

                <span class="rounded-full bg-brand-50 px-4 py-2 text-sm font-bold text-brand-700">
                    {{ $company->jobs->count() }} available
                </span>
            </div>

            @if ($company->jobs->isNotEmpty())
                <div class="mt-6 grid gap-5 md:grid-cols-2">
                    @foreach ($company->jobs as $job)
                        <x-public-job-card :job="$job" />
                    @endforeach
                </div>
            @else
                <div class="mt-6 rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <i data-lucide="briefcase-business" class="mx-auto size-10 text-brand-500"></i>
                    <h3 class="mt-4 font-display text-xl font-extrabold">No open jobs right now</h3>
                    <p class="mt-2 text-sm text-slate-500">Check again later for new opportunities.</p>
                </div>
            @endif
        </div>

        <aside>
            <div class="sticky top-28 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-display text-xl font-extrabold">Company Information</h2>

                <div class="mt-6 grid gap-5">
                    <div>
                        <small class="text-xs text-slate-400">Industry</small>
                        <p class="mt-1 text-sm font-bold">{{ $company->industry?->name ?? 'Not specified' }}</p>
                    </div>

                    <div>
                        <small class="text-xs text-slate-400">Company Size</small>
                        <p class="mt-1 text-sm font-bold">{{ $company->companySize?->name ?? 'Not specified' }}</p>
                    </div>

                    <div>
                        <small class="text-xs text-slate-400">Founded</small>
                        <p class="mt-1 text-sm font-bold">{{ $company->founded_year ?: 'Not specified' }}</p>
                    </div>

                    <div>
                        <small class="text-xs text-slate-400">Location</small>
                        <p class="mt-1 text-sm font-bold">{{ $company->city?->name ?? 'Not specified' }}</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</section>
@endsection
