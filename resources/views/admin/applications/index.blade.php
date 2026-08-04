@extends('layouts.admin')
@section('title','Applications')
@section('page_title','Applications')
@section('content')
<div><h2 class="font-display text-3xl font-extrabold">Application Monitoring</h2><p class="mt-2 text-sm text-slate-500">Monitor applications across all employers.</p></div>
<section class="mt-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
<form method="GET" class="mb-7 flex gap-3"><select name="status" class="min-h-12 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm"><option value="">All statuses</option>@foreach(['submitted','under_review','shortlisted','interview','offered','hired','rejected','withdrawn'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucwords(str_replace('_',' ',$s)) }}</option>@endforeach</select><button class="rounded-xl bg-navy-950 px-5 text-sm font-bold text-white">Filter</button></form>
<div class="grid gap-4">@foreach($applications as $application)<a href="{{ route('admin.applications.show',$application) }}" class="flex flex-col gap-4 rounded-3xl border border-slate-200 p-5 lg:flex-row lg:items-center"><div class="flex-1"><strong>{{ $application->applicant?->full_name }}</strong><p class="text-sm text-slate-500">{{ $application->applicant?->email }}</p></div><div class="flex-1"><strong>{{ $application->job?->title }}</strong><p class="text-sm text-slate-500">{{ $application->job?->company?->name }}</p></div><span class="capitalize">{{ str_replace('_',' ',$application->status) }}</span><i data-lucide="chevron-right" class="size-5 text-slate-300"></i></a>@endforeach</div>
<div class="mt-7">{{ $applications->links() }}</div>
</section>
@endsection
