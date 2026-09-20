@extends('layouts.admin')
@section('title','Community Impact Reports')
@section('page_title','Community Impact Reports')
@section('content')
@php($reportType = 'summary')
<div class="space-y-6">
<div><p class="text-xs font-extrabold uppercase tracking-[.2em] text-brand-600">Reports</p><h1 class="mt-2 font-display text-3xl font-extrabold">Community Impact Summary</h1><p class="mt-2 text-sm text-slate-500">Document the community impact delivered through employers, youth applications, employment, jobs and seminars.</p></div>
@include('admin.reports._filters')
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
@foreach([['Companies / Employers',$summary['companies'],'building-2'],['Registered Youth',$summary['registered_youth'],'users-round'],['Youth Who Applied',$summary['youth_applied'],'user-check'],['Total Applications',$summary['applications'],'file-check-2'],['Youth Hired / Accepted',$summary['youth_hired'],'badge-check'],['Jobs Posted',$summary['jobs'],'briefcase-business'],['Seminars Conducted',$summary['seminars'],'presentation'],['Seminar Registrations',$summary['registrations'],'clipboard-list'],['Seminar Attendees',$summary['attendees'],'users']] as [$label,$value,$icon])
<div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm"><div class="flex items-center gap-4"><span class="grid size-12 place-items-center rounded-2xl bg-brand-50 text-brand-700"><i data-lucide="{{ $icon }}" class="size-5"></i></span><div><p class="text-sm font-bold text-slate-500">{{ $label }}</p><p class="mt-1 text-3xl font-extrabold">{{ number_format($value) }}</p></div></div></div>
@endforeach
</div></div>
@endsection