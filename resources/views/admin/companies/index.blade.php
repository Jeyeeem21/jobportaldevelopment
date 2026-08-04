@extends('layouts.admin')
@section('title','Companies')
@section('page_title','Companies')
@section('content')
<div><h2 class="font-display text-3xl font-extrabold">Company Management</h2><p class="mt-2 text-sm text-slate-500">Review, verify, activate, or suspend employer companies.</p></div>
<section class="mt-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
<form method="GET" class="mb-7 grid gap-3 md:grid-cols-[1fr_220px_auto]"><input name="keyword" value="{{ request('keyword') }}" placeholder="Search company" class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm"><select name="verification_status" class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm"><option value="">All verification states</option>@foreach(['pending','verified','rejected'] as $s)<option value="{{ $s }}" @selected(request('verification_status')===$s)>{{ ucfirst($s) }}</option>@endforeach</select><button class="rounded-xl bg-navy-950 px-5 text-sm font-bold text-white">Filter</button></form>
<div class="grid gap-4">@foreach($companies as $company)<a href="{{ route('admin.companies.show',$company) }}" class="flex flex-col gap-4 rounded-3xl border border-slate-200 p-5 lg:flex-row lg:items-center"><div class="flex-1"><h3 class="font-display text-lg font-extrabold">{{ $company->name }}</h3><p class="text-sm text-slate-500">{{ $company->industry?->name }}</p></div><span class="capitalize">{{ $company->verification_status }}</span><span class="capitalize">{{ $company->status }}</span><strong>{{ $company->jobs_count }} jobs</strong><i data-lucide="chevron-right" class="size-5 text-slate-300"></i></a>@endforeach</div>
<div class="mt-7">{{ $companies->links() }}</div>
</section>
@endsection
