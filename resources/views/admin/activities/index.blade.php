@extends('layouts.admin')
@section('title','Activity Logs')
@section('page_title','Activity Logs')
@section('content')
<div><h2 class="font-display text-3xl font-extrabold">Administrator Activity Logs</h2><p class="mt-2 text-sm text-slate-500">Review important administrative actions.</p></div>
<section class="mt-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm"><form method="GET" class="mb-7 flex gap-3"><input name="action" value="{{ request('action') }}" placeholder="Search action" class="min-h-12 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm"><button class="rounded-xl bg-navy-950 px-5 text-sm font-bold text-white">Search</button></form><div class="grid gap-4">@foreach($activities as $activity)<article class="rounded-2xl border border-slate-200 p-5"><span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-700">{{ $activity->action }}</span><p class="mt-3 text-sm text-slate-600">{{ $activity->description }}</p><small class="mt-2 block text-xs text-slate-400">{{ $activity->admin?->full_name ?? 'System' }} · {{ $activity->created_at?->format('M d, Y h:i A') }}</small></article>@endforeach</div><div class="mt-7">{{ $activities->links() }}</div></section>
@endsection
