@extends('layouts.employer')
@section('title', 'Create Job')
@section('page_title', 'Create Job Post')
@section('content')
<a href="{{ route('employer.jobs.index') }}" class="mb-6 inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-brand-600">
    <i data-lucide="arrow-left" class="size-4"></i> Back to job posts
</a>
<form action="{{ route('employer.jobs.store') }}" method="POST">
    @csrf
    @include('employer.jobs._form')
</form>
<x-job-skill-modal :action="route('employer.jobs.skills.quick-store')" />
@endsection
