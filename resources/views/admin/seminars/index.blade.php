@extends('layouts.admin')

@section('title', 'Online Seminars')
@section('page_title', 'Online Seminars')

@section('content')
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-brand-600">
            Learning & Events
        </span>
        <h2 class="mt-2 font-display text-3xl font-extrabold">Online Seminars</h2>
        <p class="mt-2 text-sm text-slate-500">
            Create seminars and manage applicant registrations.
        </p>
    </div>

    <a
        href="{{ route('admin.seminars.create') }}"
        class="inline-flex min-h-12 items-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-5 text-sm font-extrabold text-white"
    >
        <i data-lucide="plus" class="size-4"></i>
        Create Seminar
    </a>
</div>

<section class="mt-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="GET" class="grid gap-3 md:grid-cols-[1fr_200px_auto]">
        <input
            name="keyword"
            value="{{ request('keyword') }}"
            placeholder="Search title, speaker, or platform"
            class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm"
        >

        <select
            name="status"
            class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm"
        >
            <option value="">All statuses</option>
            @foreach (['draft', 'published', 'completed', 'cancelled'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        <button class="rounded-xl bg-navy-950 px-5 text-sm font-bold text-white">
            Filter
        </button>
    </form>
</section>

<div class="mt-6 grid gap-5">
    @forelse ($seminars as $seminar)
        <article class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col lg:flex-row">
                <div class="h-52 bg-gradient-to-br from-navy-950 to-brand-700 lg:h-auto lg:w-72">
                    @if ($seminar->cover_image)
                        <img
                            src="{{ asset('storage/'.$seminar->cover_image) }}"
                            class="h-full w-full object-cover"
                        >
                    @endif
                </div>

                <div class="flex-1 p-6">
                    <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <div class="flex flex-wrap gap-2">
                                <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold capitalize text-brand-700">
                                    {{ $seminar->status }}
                                </span>

                                @if ($seminar->is_featured)
                                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">
                                        Featured
                                    </span>
                                @endif
                            </div>

                            <h3 class="mt-4 font-display text-2xl font-extrabold">
                                {{ $seminar->title }}
                            </h3>

                            <p class="mt-2 text-sm text-slate-500">
                                {{ $seminar->speaker_name }}
                                @if ($seminar->speaker_company)
                                    · {{ $seminar->speaker_company }}
                                @endif
                            </p>

                            <div class="mt-5 flex flex-wrap gap-4 text-sm text-slate-500">
                                <span>{{ $seminar->seminar_date->format('M d, Y') }}</span>
                                <span>{{ $seminar->start_time }} – {{ $seminar->end_time }}</span>
                                <span>{{ $seminar->platform }}</span>
                                <span>{{ $seminar->registrations_count }} registrations</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <a
                                href="{{ route('admin.seminars.attendance', $seminar) }}"
                                class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-emerald-50 px-4 text-sm font-bold text-emerald-700"
                            >
                                <i data-lucide="clipboard-check" class="size-4"></i>
                                Registered Applicants
                            </a>

                            <a
                                href="{{ route('admin.seminars.show', $seminar) }}"
                                class="inline-flex min-h-11 items-center rounded-xl border border-slate-200 px-4 text-sm font-bold text-slate-600"
                            >
                                Manage
                            </a>

                            <a
                                href="{{ route('admin.seminars.edit', $seminar) }}"
                                class="grid size-11 place-items-center rounded-xl bg-brand-50 text-brand-600"
                            >
                                <i data-lucide="pencil" class="size-4"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    @empty
        <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-16 text-center">
            <i data-lucide="presentation" class="mx-auto size-12 text-brand-500"></i>
            <h3 class="mt-5 font-display text-2xl font-extrabold">No seminars yet</h3>
            <p class="mt-2 text-sm text-slate-500">Create your first online seminar.</p>
        </div>
    @endforelse
</div>

<div class="mt-8">
    {{ $seminars->links() }}
</div>
@endsection
