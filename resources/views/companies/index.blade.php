@extends('layouts.public')

@section('title', 'Companies — OSY_SkiMat')
@section('meta_description', 'Explore trusted companies and discover their open positions.')

@section('content')
<x-public-page-header
    eyebrow="Discover Employers"
    title="Companies Hiring Now"
    description="Learn more about trusted employers, their culture, and available opportunities."
/>

<section class="relative z-10 -mt-8 pb-24">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <form
            method="GET"
            action="{{ route('companies.index') }}"
            class="grid gap-4 rounded-3xl border border-slate-200 bg-white p-5 shadow-2xl shadow-slate-300/40 md:grid-cols-[1fr_280px_auto]"
        >
            <label class="flex min-h-14 items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 focus-within:border-brand-500 focus-within:bg-white focus-within:ring-4 focus-within:ring-brand-100">
                <i data-lucide="search" class="size-5 shrink-0 text-slate-400"></i>
                <input
                    name="keyword"
                    value="{{ request('keyword') }}"
                    placeholder="Search company name"
                    class="w-full border-0 bg-transparent text-sm outline-none"
                >
            </label>

            <select
                name="industry"
                class="min-h-14 rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
            >
                <option value="">All industries</option>
                @foreach ($industries as $industry)
                    <option value="{{ $industry->slug }}" @selected(request('industry') === $industry->slug)>
                        {{ $industry->name }}
                    </option>
                @endforeach
            </select>

            <button class="min-h-14 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-7 text-sm font-extrabold text-white">
                Search
            </button>
        </form>

        <div class="mt-10">
            <h2 class="font-display text-2xl font-extrabold">
                {{ number_format($companies->total()) }} Companies
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Explore company profiles and current job openings.
            </p>
        </div>

        @if ($companies->isNotEmpty())
            <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($companies as $company)
                    <article class="group flex h-full flex-col rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-brand-200 hover:shadow-xl">
                        <div class="flex items-start gap-4">
                            <div class="grid size-16 shrink-0 place-items-center overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                                @if ($company->logo)
                                    <img
                                        src="{{ asset('storage/'.$company->logo) }}"
                                        alt="{{ $company->name }}"
                                        class="h-full w-full object-cover"
                                    >
                                @else
                                    <span class="font-display text-2xl font-extrabold text-brand-600">
                                        {{ strtoupper(substr($company->name, 0, 1)) }}
                                    </span>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <h2 class="truncate font-display text-xl font-extrabold">
                                        {{ $company->name }}
                                    </h2>

                                    @if ($company->verification_status === 'verified')
                                        <i data-lucide="badge-check" class="size-5 shrink-0 text-blue-600"></i>
                                    @endif
                                </div>

                                <p class="mt-1 text-sm text-brand-600">
                                    {{ $company->industry?->name ?? 'General Industry' }}
                                </p>
                            </div>
                        </div>

                        <p class="mt-5 line-clamp-3 flex-1 text-sm leading-7 text-slate-500">
                            {{ $company->description ?: 'Discover current opportunities and learn more about this employer.' }}
                        </p>

                        <div class="mt-5 flex flex-wrap gap-3 text-xs text-slate-500">
                            <span class="flex items-center gap-1.5">
                                <i data-lucide="map-pin" class="size-4"></i>
                                {{ $company->city?->name ?? 'Location unavailable' }}
                            </span>

                            <span class="flex items-center gap-1.5">
                                <i data-lucide="briefcase-business" class="size-4"></i>
                                {{ number_format($company->active_jobs_count) }} open jobs
                            </span>
                        </div>

                        <a
                            href="{{ route('companies.show', $company) }}"
                            class="mt-6 flex min-h-12 items-center justify-center gap-2 rounded-xl border border-brand-200 bg-brand-50 text-sm font-extrabold text-brand-700 transition hover:bg-brand-600 hover:text-white"
                        >
                            View Company
                            <i data-lucide="arrow-right" class="size-4"></i>
                        </a>
                    </article>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $companies->links() }}
            </div>
        @else
            <div class="mt-8 rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                <i data-lucide="building-2" class="mx-auto size-12 text-brand-500"></i>
                <h2 class="mt-5 font-display text-2xl font-extrabold">No companies found</h2>
                <p class="mt-3 text-sm text-slate-500">Try changing your search keyword or industry.</p>
            </div>
        @endif
    </div>
</section>
@endsection
