@extends('layouts.admin')
@section('title','Companies Report')
@section('page_title','Companies Report')
@section('content')
@php($reportType = 'companies')
<div class="space-y-6"><h1 class="font-display text-3xl font-extrabold">Companies Report</h1>@include('admin.reports._filters')
<div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm"><div data-datatable-wrapper class="overflow-x-auto"><table data-local-datatable class="min-w-full text-sm"><thead class="bg-slate-50"><tr><th class="px-4 py-3 text-left">Company</th><th class="px-4 py-3 text-left">Registered</th></tr></thead><tbody class="divide-y divide-slate-100">@forelse($rows as $row)<tr><td class="px-4 py-3 font-bold">{{ $row->name ?? "—" }}</td><td class="px-4 py-3">{{ $row->created_at ?? "—" }}</td></tr>@empty<tr><td colspan="2" class="p-8 text-center text-slate-500">No records found.</td></tr>@endforelse</tbody></table></div></div></div>
@endsection