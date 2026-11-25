@props(['job'])

<article class="group relative flex h-full flex-col rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-brand-200 hover:shadow-xl">
    @if ($job->is_featured)
        <span class="absolute -top-3 left-6 z-10 rounded-full bg-gradient-to-r from-brand-600 to-fuchsia-600 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-white shadow-lg">
            Featured Job
        </span>
    @endif

    <div class="flex items-start justify-between gap-4">
        <div class="flex min-w-0 flex-1 items-center gap-3">
            <div class="grid size-14 shrink-0 place-items-center overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                @if ($job->company?->logo)
                    <img
                        src="{{ asset('storage/'.$job->company->logo) }}"
                        alt="{{ $job->company->name }}"
                        class="h-full w-full object-cover"
                    >
                @else
                    <span class="font-display text-xl font-extrabold text-brand-600">
                        {{ strtoupper(substr($job->company?->name ?? 'J', 0, 1)) }}
                    </span>
                @endif
            </div>

            <div class="min-w-0">
                <p class="truncate text-sm font-bold text-brand-600">
                    {{ $job->company?->name }}
                </p>

                <p class="mt-1 text-xs text-slate-500">
                    {{ $job->published_at?->diffForHumans() ?? 'Recently posted' }}
                </p>
            </div>
        </div>

        @auth
            @if (auth()->user()->isApplicant())
                <form action="{{ route('applicant.saved-jobs.store', $job) }}" method="POST" data-save-job data-job-id="{{ $job->id }}" class="shrink-0">
                    @csrf
                    <button
                        type="submit"
                        class="grid size-10 shrink-0 place-items-center rounded-xl transition {{ ($isSaved ?? false) ? 'bg-brand-100 text-brand-700' : 'text-slate-400 hover:bg-brand-50 hover:text-brand-600' }}"
                        aria-label="{{ ($isSaved ?? false) ? 'Job saved' : 'Save job' }}"
                        aria-pressed="{{ ($isSaved ?? false) ? 'true' : 'false' }}"
                        title="{{ ($isSaved ?? false) ? 'Job saved' : 'Save job' }}"
                    >
                        <i data-lucide="bookmark" class="size-5 {{ ($isSaved ?? false) ? 'fill-current' : '' }}"></i>
                    </button>
                </form>
            @endif
        @endauth
    </div>

    <div class="mt-6 flex-1">
        <h2 class="font-display text-xl font-extrabold leading-7 text-slate-900">
            <a href="{{ route('jobs.show', $job) }}" class="transition hover:text-brand-600">
                {{ $job->title }}
            </a>
        </h2>

        <div class="mt-4 flex flex-wrap gap-2">
            @if ($job->jobType)
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                    {{ $job->jobType->name }}
                </span>
            @endif

            @if ($job->workSetup)
                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">
                    {{ $job->workSetup->name }}
                </span>
            @endif

            @if ($job->is_urgent)
                <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-rose-700">
                    Urgent
                </span>
            @endif
        </div>

        <div class="mt-5 grid gap-3 text-sm text-slate-500">
            <span class="flex items-center gap-2">
                <i data-lucide="map-pin" class="size-4 text-slate-400"></i>
                {{ $job->location ?? 'Location not specified' }}
            </span>

            <span class="flex items-center gap-2">
                <i data-lucide="wallet" class="size-4 text-slate-400"></i>
                {{ $job->salary_display }}
            </span>

            @if ($job->category)
                <span class="flex items-center gap-2">
                    <i data-lucide="layers-3" class="size-4 text-slate-400"></i>
                    {{ $job->category->name }}
                </span>
            @endif
        </div>
    </div>

    <div class="mt-6 flex items-center justify-between gap-4 border-t border-slate-100 pt-5">
        <span class="text-xs text-slate-400">
            {{ $job->applications_count }} applicants
        </span>

        <a
            href="{{ route('jobs.show', $job) }}"
            class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-4 py-2.5 text-sm font-extrabold text-white shadow-lg shadow-brand-900/20"
        >
            View Job
            <i data-lucide="arrow-right" class="size-4"></i>
        </a>
    </div>
</article>
