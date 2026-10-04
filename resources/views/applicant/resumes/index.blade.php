@extends('layouts.applicant')

@section('title', 'My Resumes')
@section('page_title', 'My Resumes')

@section('content')
<div class="grid gap-7 xl:grid-cols-[380px_minmax(0,1fr)]">
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="font-display text-2xl font-extrabold">Upload Resume</h2>
        <p class="mt-2 text-sm leading-7 text-slate-500">Upload PDF, DOC, or DOCX files up to 5 MB.</p>

        <form action="{{ route('applicant.resumes.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
            @csrf

            <div>
                <label for="title" class="mb-2 block text-sm font-bold text-slate-700">Resume Title</label>
                <input id="title" name="title" value="{{ old('title') }}" placeholder="e.g. Laravel Developer Resume" required class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100">
            </div>

            <div>
                <label for="resume" class="mb-2 block text-sm font-bold text-slate-700">Resume File</label>
                <label class="flex min-h-44 cursor-pointer flex-col items-center justify-center rounded-3xl border-2 border-dashed border-slate-300 bg-slate-50 px-5 text-center transition hover:border-brand-400 hover:bg-brand-50">
                    <i data-lucide="cloud-upload" class="size-10 text-brand-500"></i>
                    <strong class="mt-4 text-sm">Choose a resume file</strong>
                    <small class="mt-1 text-xs text-slate-500">PDF, DOC, or DOCX</small>
                    <input id="resume" name="resume" type="file" accept=".pdf,.doc,.docx" required class="sr-only">
                </label>
            </div>

            <label class="flex cursor-pointer items-center gap-3 text-sm text-slate-600">
                <input type="checkbox" name="is_default" value="1" class="size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                Set as default resume
            </label>

            <button class="flex min-h-13 w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-5 text-sm font-extrabold text-white shadow-lg">
                <i data-lucide="upload" class="size-4"></i>
                Upload Resume
            </button>
        </form>
    </section>

    <section>
        <div>
            <h2 class="font-display text-2xl font-extrabold">Uploaded Resumes</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $resumes->count() }} resume{{ $resumes->count() === 1 ? '' : 's' }} available</p>
        </div>

        @if ($resumes->isNotEmpty())
            <div class="mt-6 grid gap-4">
                
<div data-datatable-wrapper class="overflow-x-auto rounded-2xl border border-slate-200 bg-white">
    <table data-local-datatable class="min-w-full">
        <thead>
            <tr class="border-b border-slate-200 text-left text-xs uppercase text-slate-400">
                <th class="px-4 py-4">Resumes</th>
                <th class="px-4 py-4 text-right">Details / Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($resumes as $resume)
                <tr>
                    <td class="px-4 py-5 align-top">
                        <div class="text-sm font-semibold text-slate-900">
                            {'{'} $resume->title ?? $resume->name ?? $resume->full_name ?? $resume->reference_no ?? 'Record' {'}'}
                        </div>
                    </td>
                    <td class="px-4 py-5 align-top">

                    <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                            <span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-rose-50 text-rose-600">
                                <i data-lucide="file-text" class="size-7"></i>
                            </span>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="truncate font-display text-lg font-extrabold">{{ $resume->title }}</h3>
                                    @if ($resume->is_default)
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">Default</span>
                                    @endif
                                </div>

                                <p class="mt-1 truncate text-sm text-slate-500">{{ $resume->file_name }}</p>
                                <div class="mt-2 flex flex-wrap gap-3 text-xs text-slate-400">
                                    <span>{{ number_format(($resume->file_size ?? 0) / 1024, 1) }} KB</span>
                                    <span>Uploaded {{ $resume->created_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('applicant.resumes.download', $resume) }}" target="_blank" class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-slate-200 px-4 text-sm font-bold text-slate-600 hover:border-brand-300 hover:text-brand-600">
                                    <i data-lucide="eye" class="size-4"></i>
                                    View
                                </a>

                                @unless ($resume->is_default)
                                    <form action="{{ route('applicant.resumes.default', $resume) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-brand-50 px-4 text-sm font-bold text-brand-700">
                                            Set Default
                                        </button>
                                    </form>
                                @endunless

                                <form action="{{ route('applicant.resumes.destroy', $resume) }}" method="POST" onsubmit="return confirm('Delete this resume?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="grid size-11 place-items-center rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100">
                                        <i data-lucide="trash-2" class="size-4"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

            </div>
        @else
            <div class="mt-6 rounded-3xl border border-dashed border-slate-300 bg-white p-14 text-center">
                <i data-lucide="file-user" class="mx-auto size-12 text-brand-500"></i>
                <h3 class="mt-5 font-display text-xl font-extrabold">No resumes uploaded</h3>
                <p class="mt-2 text-sm text-slate-500">Upload your first resume using the form.</p>
            </div>
        @endif
    </section>
</div>
@endsection
