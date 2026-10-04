@props([
    'logo',
    'title',
    'company',
    'location',
    'setup',
    'salary',
    'category',
    'date',
])

<article class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-brand-200 hover:shadow-xl hover:shadow-slate-200/70">
    <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
        <div class="grid size-14 shrink-0 place-items-center rounded-2xl border border-slate-200 bg-slate-50 font-display text-2xl font-extrabold text-blue-600">
            {{ $logo }}
        </div>

        <div class="min-w-0 flex-1">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="font-display text-base font-bold text-slate-900">{{ $title }}</h3>
                    <p class="mt-1 flex items-center gap-1.5 text-sm font-semibold text-blue-600">
                        {{ $company }}
                        <i data-lucide="badge-check" class="size-4"></i>
                    </p>
                </div>

                <button class="grid size-10 shrink-0 place-items-center rounded-xl text-slate-400 transition hover:bg-brand-50 hover:text-brand-600">
                    <i data-lucide="bookmark" class="size-5"></i>
                </button>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                <span class="inline-flex items-center gap-1.5"><i data-lucide="map-pin" class="size-4"></i>{{ $location }}</span>
                <span class="inline-flex items-center gap-1.5"><i data-lucide="laptop" class="size-4"></i>{{ $setup }}</span>
                <span class="inline-flex items-center gap-1.5"><i data-lucide="wallet" class="size-4"></i>{{ $salary }}</span>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">Full-time</span>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">{{ $category }}</span>
            </div>
        </div>

        <div class="flex items-center justify-between gap-4 sm:block sm:text-right">
            <small class="block text-xs text-slate-400">{{ $date }}</small>
            <a href="{{ route('jobs.index', ['keyword' => $title]) }}" class="mt-0 inline-flex rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-brand-900/20 transition hover:-translate-y-0.5 sm:mt-4">
                Find Jobs
            </a>
        </div>
    </div>
</article>
