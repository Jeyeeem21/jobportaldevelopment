@extends('layouts.admin')
@section('title','Youth Employment Report')
@section('page_title','Youth Employment Report')
@section('content')
@php($reportType = 'youth')
<div class="space-y-6"><h1 class="font-display text-3xl font-extrabold">Youth Employment Report</h1>@include('admin.reports._filters')
<div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm"><div data-datatable-wrapper class="overflow-x-auto"><table data-local-datatable class="min-w-full text-sm"><thead class="bg-slate-50"><tr><th class="px-4 py-3 text-left">Applicant</th><th class="px-4 py-3 text-left">Email</th><th class="px-4 py-3 text-left">Registered</th></tr></thead><tbody class="divide-y divide-slate-100">@forelse($rows as $row)<tr><td class="px-4 py-3 font-bold">{{ trim(($row->last_name ?? "").", ".($row->first_name ?? "")) }}</td><td class="px-4 py-3">{{ $row->email ?? "—" }}</td><td class="px-4 py-3">{{ $row->created_at ?? "—" }}</td></tr>@empty<tr><td colspan="3" class="p-8 text-center text-slate-500">No records found.</td></tr>@endforelse</tbody></table></div></div></div>
@endsection