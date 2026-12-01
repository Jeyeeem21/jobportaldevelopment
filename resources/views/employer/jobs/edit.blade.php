@extends('layouts.employer')
@section('title', 'Edit Job')
@section('page_title', 'Edit Job Post')
@section('content')
<a href="{{ route('employer.jobs.show', $job) }}" class="mb-6 inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-brand-600">
    <i data-lucide="arrow-left" class="size-4"></i> Back to job details
</a>
<form action="{{ route('employer.jobs.update', $job) }}" method="POST">
    @csrf
    @method('PUT')
    @include('employer.jobs._form')
</form>
<x-job-skill-modal :action="route('employer.jobs.skills.quick-store')" />
@endsection
