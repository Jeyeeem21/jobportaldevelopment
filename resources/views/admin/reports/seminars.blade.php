@extends('layouts.admin')
@section('title','Seminars Report')
@section('page_title','Seminars Report')
@section('content')
@php($reportType = 'seminars')
<div class="space-y-6"><h1 class="font-display text-3xl font-extrabold">Seminars Report</h1>@include('admin.reports._filters')
<div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm"><div data-datatable-wrapper class="overflow-x-auto"><table data-local-datatable class="min-w-full text-sm"><thead class="bg-slate-50"><tr><th class="px-4 py-3 text-left">Seminar</th><th class="px-4 py-3 text-left">Status</th><th class="px-4 py-3 text-left">Created</th></tr></thead><tbody class="divide-y divide-slate-100">@forelse($rows as $row)<tr><td class="px-4 py-3 font-bold">{{ $row->title ?? "—" }}</td><td class="px-4 py-3">{{ ucfirst($row->status ?? "—") }}</td><td class="px-4 py-3">{{ $row->created_at ?? "—" }}</td></tr>@empty<tr><td colspan="3" class="p-8 text-center text-slate-500">No records found.</td></tr>@endforelse</tbody></table></div></div></div>
@endsection