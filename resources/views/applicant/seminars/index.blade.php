@extends('layouts.applicant')

@section('title', 'My Seminars')
@section('page_title', 'My Seminars')

@section('content')
<div>
    <h2 class="font-display text-3xl font-extrabold">My Seminar Registrations</h2>
    <p class="mt-2 text-sm text-slate-500">Review your upcoming and previous seminar registrations.</p>
</div>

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
                                <a href="{{ route('applicant.seminars.show', $registration) }}"
                                    class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-bold">View</a>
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
