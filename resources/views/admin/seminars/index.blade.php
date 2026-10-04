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
    <form method="GET" class="mb-7 flex justify-end gap-3">
        <select name="status"
            onchange="this.form.submit()"
            class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm">
            <option value="">All statuses</option>
            @foreach (['draft', 'published', 'completed', 'cancelled'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    </form>

    <div class="overflow-x-auto">
        <div data-datatable-wrapper class="overflow-x-auto">
            <table data-local-datatable class="min-w-full">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs uppercase text-slate-400">
                        <th class="px-4 py-4">Seminar</th>
                        <th class="px-4 py-4">Speaker</th>
                        <th class="px-4 py-4">Schedule</th>
                        <th class="px-4 py-4">Platform</th>
                        <th class="px-4 py-4">Registrations</th>
                        <th class="px-4 py-4">Created By</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-4 py-4 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @foreach ($seminars as $seminar)
                        <tr>
                            <td class="px-4 py-5">
                                <div class="flex items-center gap-3">
                                    @if ($seminar->cover_image)
                                        <img src="{{ asset('storage/' . $seminar->cover_image) }}"
                                            alt="{{ $seminar->title }}"
                                            class="size-12 rounded-xl object-cover">
                                    @else
                                        <div class="grid size-12 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                                            <i data-lucide="presentation" class="size-5"></i>
                                        </div>
                                    @endif

                                    <div>
                                        <strong class="block text-sm text-slate-900">
                                            {{ $seminar->title }}
                                        </strong>

                                        @if ($seminar->is_featured)
                                            <span class="mt-1 inline-flex rounded-full bg-amber-50 px-2 py-0.5 text-[11px] font-bold text-amber-700">
                                                Featured
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-5">
                                <strong class="block text-sm font-semibold text-slate-700">
                                    {{ $seminar->speaker_name }}
                                </strong>
                                @if ($seminar->speaker_company)
                                    <small class="text-xs text-slate-500">
                                        {{ $seminar->speaker_company }}
                                    </small>
                                @endif
                            </td>

                            <td class="px-4 py-5 text-sm text-slate-600">
                                <span class="block font-semibold">
                                    {{ $seminar->seminar_date->format('M d, Y') }}
                                </span>
                                <small class="text-xs text-slate-500">
                                    {{ $seminar->start_time }} – {{ $seminar->end_time }}
                                </small>
                            </td>

                            <td class="px-4 py-5 text-sm text-slate-600">
                                {{ $seminar->platform }}
                            </td>

                            <td class="px-4 py-5 text-sm text-slate-600">
                                {{ $seminar->registrations_count }}
                            </td>

                            <td class="px-4 py-5 text-sm text-slate-600">
                                {{ $seminar->creator?->isEmployer() ? 'Employer' : 'Admin' }}
                            </td>

                            <td class="px-4 py-5">
                                <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold capitalize text-brand-700">
                                    {{ $seminar->status }}
                                </span>
                            </td>

                            <td class="px-4 py-5">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.seminars.attendance', $seminar) }}"
                                        title="Registered Applicants"
                                        class="grid size-10 place-items-center rounded-xl bg-emerald-50 text-emerald-700">
                                        <i data-lucide="clipboard-check" class="size-4"></i>
                                    </a>

                                    <a href="{{ route('admin.seminars.show', $seminar) }}"
                                        class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-bold text-slate-600">
                                        Manage
                                    </a>

                                    @if (! $seminar->creator?->isEmployer())
                                        <a href="{{ route('admin.seminars.edit', $seminar) }}"
                                            title="Edit Seminar"
                                            class="grid size-10 place-items-center rounded-xl bg-brand-50 text-brand-600">
                                            <i data-lucide="pencil" class="size-4"></i>
                                        </a>
                                    @else
                                        <span title="Employer-created seminar (read only)"
                                            class="grid size-10 place-items-center rounded-xl bg-slate-100 text-slate-400">
                                            <i data-lucide="lock" class="size-4"></i>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-7"></div>
</section>
@endsection
