@extends('layouts.admin')

@section('title', $seminar->title)
@section('page_title', 'Seminar Management')

@section('content')

<div x-data="{ publicPreviewOpen: false }">
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <a
        href="{{ route('admin.seminars.index') }}"
        class="inline-flex items-center gap-2 text-sm font-bold text-slate-500"
    >
        <i data-lucide="arrow-left" class="size-4"></i>
        Back to seminars
    </a>

    <div class="flex flex-wrap gap-2">
        <a
            href="{{ route('admin.seminars.attendance', $seminar) }}"
            class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-slate-950 px-4 text-sm font-bold text-white"
        >
            <i data-lucide="clipboard-check" class="size-4"></i>
            Attendance List
        </a>

        <button type="button" @click="publicPreviewOpen = true"
            class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-slate-200 px-4 text-sm font-bold text-slate-600">
            <i data-lucide="eye" class="size-4"></i>
            Public Page
        </button>

            <a href="{{ route('admin.seminars.edit', $seminar) }}"
                class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-4 text-sm font-bold text-white">
                Edit Seminar
            </a>

        @if ($seminar->registrations()->where('status', 'attended')->whereNotNull('certificate_generated_at')->whereNotNull('certificate_path')->whereNull('certificate_emailed_at')->exists())
            <form method="POST" action="{{ route('admin.seminars.certificates.email-unsent', $seminar) }}">
                @csrf
                <button class="inline-flex min-h-11 items-center rounded-xl bg-emerald-50 px-4 text-sm font-bold text-emerald-700">
                    Email Issued Certificates
                </button>
            </form>
        @endif
    </div>
</div>

<section class="mt-7 overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
    <div class="h-72 bg-gradient-to-br from-navy-950 to-brand-800">
        @if ($seminar->cover_image)
            <img
                src="{{ asset('storage/'.$seminar->cover_image) }}"
                class="h-full w-full object-cover"
            >
        @endif
    </div>

    <div class="p-7">
        <div class="flex flex-wrap gap-2">
            <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold capitalize text-brand-700">
                {{ $seminar->status }}
            </span>

            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                {{ $seminar->registrations_count }} Registered
            </span>
        </div>

        <h2 class="mt-5 font-display text-3xl font-extrabold">
            {{ $seminar->title }}
        </h2>

        <p class="mt-2 text-sm text-slate-500">
            {{ $seminar->speaker_names }} · {{ $seminar->platform }}
        </p>
    </div>
</section>

<section class="mt-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <x-seminar-speakers :seminar="$seminar" :wide="true" />
</section>

<section class="mt-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <h2 class="font-display text-2xl font-extrabold">Registrations</h2>

    <div class="mt-6 overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr class="border-b border-slate-200 text-left text-xs uppercase text-slate-400">
                    <th class="px-4 py-4">Applicant</th>
                    <th class="px-4 py-4">Registration No.</th>
                    <th class="px-4 py-4">Registered</th>
                    <th class="px-4 py-4">Status</th>
                    <th class="px-4 py-4">Update</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse ($seminar->registrations as $registration)
                    <tr>
                        <td class="px-4 py-5">
                            <strong class="block text-sm">
                                {{ $registration->applicant?->full_name }}
                            </strong>
                            <small class="text-xs text-slate-500">
                                {{ $registration->applicant?->email }}
                            </small>
                        </td>

                        <td class="px-4 py-5 text-sm">
                            {{ $registration->registration_no }}
                        </td>

                        <td class="px-4 py-5 text-sm text-slate-500">
                            {{ $registration->registered_at?->format('M d, Y h:i A') }}
                        </td>

                        <td class="px-4 py-5 text-sm capitalize">
                            {{ $registration->status }}
                        </td>

                        <td class="px-4 py-5">
                            <form
                                action="{{ route('admin.seminars.registrations.status', [$seminar, $registration]) }}"
                                method="POST"
                                class="flex gap-2"
                            >
                                @csrf
                                @method('PATCH')

                                <select
                                    name="status"
                                    class="min-h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm"
                                >
                                    @foreach (['registered', 'confirmed', 'attended', 'absent', 'cancelled'] as $status)
                                        <option
                                            value="{{ $status }}"
                                            @selected($registration->status === $status)
                                        >
                                            {{ ucfirst($status) }}
                                        </option>
                                    @endforeach
                                </select>

                                <button class="rounded-xl bg-brand-50 px-4 text-sm font-bold text-brand-700">
                                    Save
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center text-sm text-slate-500">
                            No applicants have registered yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

<div x-cloak x-show="publicPreviewOpen" x-transition.opacity
    class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/70 p-4"
    @keydown.escape.window="publicPreviewOpen=false">
    <div @click.outside="publicPreviewOpen=false"
        class="flex h-[90vh] w-full max-w-6xl flex-col overflow-hidden rounded-3xl bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
            <div>
                <strong class="block">Public Page Preview</strong>
                <small class="text-slate-500">{{ $seminar->title }}</small>
            </div>
            <button type="button" @click="publicPreviewOpen=false"
                class="grid size-10 place-items-center rounded-xl bg-slate-100">
                <i data-lucide="x" class="size-5"></i>
            </button>
        </div>
        <iframe src="{{ route('seminars.show', $seminar) }}" class="min-h-0 flex-1 w-full bg-white"></iframe>
    </div>
</div>
</div>
