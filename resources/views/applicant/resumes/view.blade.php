@extends('layouts.applicant')
@section('title', 'View Resume')
@section('page_title', 'View Resume')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div><a href="{{ route('applicant.resumes.index') }}" class="text-sm font-bold text-brand-600">Back to resumes</a><h2 class="mt-3 font-display text-2xl font-extrabold">{{ $resume->title }}</h2></div>
    <a href="{{ route('applicant.resumes.download', $resume) }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-brand-600 px-5 text-sm font-bold text-white"><i data-lucide="download" class="size-4"></i>Download</a>
</div>
@if($extension === 'pdf')
    <iframe title="Resume preview" src="{{ route('applicant.resumes.preview', $resume) }}" class="h-[75vh] w-full rounded-2xl border border-slate-200 bg-white"></iframe>
@elseif($paragraphs)
    <p class="mb-4 text-xs text-slate-500">Text preview. Download the original file to see its full formatting and images.</p>
    <article class="mx-auto max-w-4xl space-y-3 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
        @foreach($paragraphs as $paragraph)<p class="whitespace-pre-wrap break-words text-sm leading-7">{{ $paragraph }}</p>@endforeach
    </article>
@else
    <div class="rounded-2xl border border-slate-200 bg-white p-8 text-sm text-slate-500">A preview is not available for this file. Use Download to open the original document.</div>
@endif
@endsection
