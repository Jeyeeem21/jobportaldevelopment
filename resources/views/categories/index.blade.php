@extends('layouts.public')

@section('title', 'Job Categories — '.($siteSettings['name'] ?? 'JobPortal'))
@section('meta_description', 'Browse jobs by category and discover opportunities that match your skills.')

@section('content')
<x-live-search placeholder="Search job categories..." />
<x-public-page-header
    eyebrow="Explore Career Paths"
    title="Browse Job Categories"
    description="Find opportunities by profession, specialization, and industry."
/>

<section class="py-20">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        @if ($categories->isNotEmpty())
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($categories as $category)
                    <article class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:border-brand-200 hover:shadow-xl">
                        <div class="absolute -right-12 -top-12 size-36 rounded-full bg-brand-50 transition group-hover:scale-125"></div>

                        <div class="relative">
                            <span class="grid size-14 place-items-center rounded-2xl bg-gradient-to-br from-brand-600 to-fuchsia-600 text-white shadow-lg shadow-brand-900/20">
                                <i data-lucide="{{ $category->icon ?: 'briefcase-business' }}" class="size-7"></i>
                            </span>

                            <h2 class="mt-6 font-display text-2xl font-extrabold">
                                {{ $category->name }}
                            </h2>

                            <p class="mt-3 min-h-14 text-sm leading-7 text-slate-500">
                                {{ $category->description ?: 'Explore current opportunities in '.$category->name.'.' }}
                            </p>

                            <div class="mt-5 flex items-center justify-between">
                                <span class="rounded-full bg-brand-50 px-3 py-1.5 text-xs font-bold text-brand-700">
                                    {{ number_format($category->published_jobs_count) }} jobs
                                </span>

                                <a
                                    href="{{ route('jobs.index', ['category' => $category->slug]) }}"
                                    class="inline-flex items-center gap-2 text-sm font-extrabold text-brand-600"
                                >
                                    Browse Jobs
                                    <i data-lucide="arrow-right" class="size-4"></i>
                                </a>
                            </div>

                            @if ($category->children->isNotEmpty())
                                <div class="mt-6 border-t border-slate-100 pt-5">
                                    <p class="text-xs font-extrabold uppercase tracking-wider text-slate-400">
                                        Specializations
                                    </p>

                                    <div class="mt-3 flex flex-wrap gap-2">
                                        @foreach ($category->children->take(6) as $child)
                                            <a
                                                href="{{ route('jobs.index', ['category' => $child->slug]) }}"
                                                class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600 hover:bg-brand-50 hover:text-brand-700"
                                            >
                                                {{ $child->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                <i data-lucide="layers-3" class="mx-auto size-12 text-brand-500"></i>
                <h2 class="mt-5 font-display text-2xl font-extrabold">No categories available</h2>
                <p class="mt-3 text-sm text-slate-500">Job categories will appear here once they are added.</p>
            </div>
        @endif
    </div>
        <div class="mt-10">{{ $categories->links() }}</div>
</section>
@endsection
