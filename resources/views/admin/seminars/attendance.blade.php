@extends('layouts.admin')

@section('title', 'Seminar Attendance')
@section('page_title', 'Seminar Attendance')

@section('content')
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <a href="{{ route('admin.seminars.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500">
            <i data-lucide="arrow-left" class="size-4"></i> Back to seminars
        </a>
        <h2 class="mt-3 font-display text-3xl font-extrabold">{{ $seminar->title }}</h2>
        <p class="mt-2 text-sm text-slate-500">
            Registered applicants in alphabetical order · {{ $registrations->count() }} registered
        </p>
    </div>

    <div class="flex flex-wrap gap-2">
        
        <a href="{{ route('admin.seminars.attendance.excel', $seminar) }}"
            class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-emerald-600 px-4 text-sm font-bold text-white print:hidden">
            <i data-lucide="sheet" class="size-4"></i> Export Excel
        </a>
        <a href="{{ route('admin.seminars.attendance.pdf', $seminar) }}"
            class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-rose-600 px-4 text-sm font-bold text-white print:hidden">
            <i data-lucide="file-text" class="size-4"></i> Export PDF
        </a>
    </div>
</div>

<section class="mt-7 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm print:mt-4 print:border-0 print:shadow-none">
    <div class="border-b border-slate-200 p-6">
        <h3 class="font-display text-xl font-extrabold">Attendance Sheet</h3>
        <div class="mt-2 grid gap-1 text-sm text-slate-500 sm:grid-cols-2">
            <p><strong>Date:</strong> {{ $seminar->seminar_date?->format('M d, Y') }}</p>
            <p><strong>Time:</strong> {{ $seminar->start_time }} – {{ $seminar->end_time }}</p>
            <p><strong>Speakers:</strong> {{ $seminar->speaker_names }}</p>
            <p><strong>Platform/Venue:</strong> {{ $seminar->platform }}</p>
        </div>
    </div>

    <div data-datatable-wrapper class="overflow-x-auto">
        <table data-local-datatable class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-4">#</th>
                    <th class="px-4 py-4">Applicant</th>
                    <th class="px-4 py-4">Registration No.</th>
                    <th class="px-4 py-4">Status</th>
                    <th class="min-w-[180px] px-4 py-4">Signature</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($registrations as $registration)
                    <tr>
                        <td class="px-4 py-5">{{ $loop->iteration }}</td>
                        <td class="px-4 py-5">
                            <strong class="block">{{ $registration->applicant?->full_name }}</strong>
                            <small class="text-slate-500">{{ $registration->applicant?->email }}</small>
                        </td>
                        <td class="px-4 py-5">{{ $registration->registration_no }}</td>
                        <td class="px-4 py-5 capitalize">{{ $registration->status }}</td>
                        <td class="px-4 py-5"><div class="h-8 border-b border-slate-400"></div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-12 text-center text-slate-500">No registered applicants.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
