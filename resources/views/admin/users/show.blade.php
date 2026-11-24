@extends('layouts.admin')
@section('title','User Details')
@section('page_title','User Details')
@section('content')
<a href="{{ route('admin.users.index') }}" class="mb-6 inline-flex items-center gap-2 text-sm font-bold text-slate-500"><i data-lucide="arrow-left" class="size-4"></i>Back to users</a>
<div class="grid gap-7 xl:grid-cols-[minmax(0,1fr)_380px]">
<section class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
<h2 class="font-display text-3xl font-extrabold">{{ $user->full_name }}</h2><p class="mt-2 text-sm text-slate-500">{{ $user->email }}</p>
<div class="mt-7 grid gap-5 sm:grid-cols-2"><div><small class="text-slate-400">Phone</small><p class="font-bold">{{ $user->phone ?: 'Not provided' }}</p></div><div><small class="text-slate-400">Role</small><p class="font-bold capitalize">{{ $user->role }}</p></div><div><small class="text-slate-400">Status</small><p class="font-bold capitalize">{{ $user->status }}</p></div><div><small class="text-slate-400">Last Login</small><p class="font-bold">{{ $user->last_login_at?->format('M d, Y h:i A') ?? 'Never' }}</p></div></div>
<p class="mt-5 text-sm text-slate-500">Middle name: {{ $user->middle_name ?: 'Not provided' }} · Joined {{ $user->created_at?->format('M d, Y') }}</p>
@include('admin.users._applicant-profile')
@if($user->employerProfile)
    <p class="mt-5 text-sm font-bold">Company: {{ $user->employerProfile->company?->name ?? 'Not provided' }}</p>
@endif
</section>
<form action="{{ route('admin.users.update',$user) }}" method="POST" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">@csrf @method('PUT')
<h2 class="font-display text-xl font-extrabold">Update Account</h2>
<div class="mt-5 space-y-4">
<label for="account_role" class="block text-sm font-bold">Role</label>
<select id="account_role" name="role" class="min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm">@foreach(['admin','employer','applicant'] as $role)<option value="{{ $role }}" @selected(old('role', $user->role)===$role)>{{ ucfirst($role) }}</option>@endforeach</select>
<label for="account_status" class="block text-sm font-bold">Status</label>
<select id="account_status" name="status" class="min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm">@foreach(['active','inactive','suspended'] as $status)<option value="{{ $status }}" @selected(old('status', $user->status)===$status)>{{ ucfirst($status) }}</option>@endforeach</select>
<button class="min-h-12 w-full rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 text-sm font-bold text-white">Save Changes</button>
</div></form>
</div>
@endsection
