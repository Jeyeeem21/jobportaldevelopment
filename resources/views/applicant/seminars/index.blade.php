@extends('layouts.applicant')

@section('title', 'My Seminars')
@section('page_title', 'My Seminars')

@section('content')
<div>
    <h2 class="font-display text-3xl font-extrabold">My Seminar Registrations</h2>
    <p class="mt-2 text-sm text-slate-500">Review your upcoming and previous seminar registrations.</p>
</div>

<section class="mt-6 flex flex-col gap-4 rounded-3xl border border-brand-100 bg-brand-50 p-6 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h3 class="font-display text-lg font-extrabold text-slate-900">Looking for a seminar?</h3>
        <p class="mt-1 text-sm text-slate-600">Browse published seminars, register, then return here to access the meeting link.</p>
    </div>

    <a
        href="{{ route('seminars.index') }}"
        class="inline-flex min-h-12 shrink-0 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-5 text-sm font-extrabold text-white"
    >
        Browse Seminars
        <i data-lucide="arrow-up-right" class="size-4"></i>
    </a>
</section>

<section class="mt-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <div class="overflow-x-auto">
        <div data-datatable-wrapper class="overflow-x-auto">
            <table data-local-datatable class="min-w-full">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs uppercase text-slate-400">
                        <th class="px-4 py-4">Seminar</th>
                        <th class="px-4 py-4">Date</th>
                        <th class="px-4 py-4">Platform</th>
                        <th class="px-4 py-4">Registration No.</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-4 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($registrations as $registration)
                        <tr>
                            <td class="px-4 py-5 font-semibold">{{ $registration->seminar?->title }}</td>
                            <td class="px-4 py-5 text-sm text-slate-500">{{ $registration->seminar?->seminar_date?->format('M d, Y') }}</td>
                            <td class="px-4 py-5 text-sm text-slate-500">{{ $registration->seminar?->platform }}</td>
                            <td class="px-4 py-5 text-sm text-slate-500">{{ $registration->registration_no }}</td>
                            <td class="px-4 py-5">
                                <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold capitalize text-brand-700">
                                    {{ str_replace('_', ' ', $registration->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-5 text-right">
                                @if (
                                    in_array($registration->status, ['registered', 'confirmed'], true)
                                    && $registration->seminar?->join_status === 'available'
                                )
                                    <a
                                        href="{{ $registration->seminar->meeting_link }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="mr-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-bold text-white"
                                    >
                                        Join now
                                    </a>
                                @endif
                                <a href="{{ route('applicant.seminars.show', $registration) }}"
                                    class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-bold">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @if ($registrations->isEmpty())
        <p class="mt-6 rounded-2xl bg-slate-50 p-5 text-center text-sm text-slate-500">
            You have no seminar registrations yet.
        </p>
    @endif
    <div class="mt-7"></div>
</section>
@endsection
