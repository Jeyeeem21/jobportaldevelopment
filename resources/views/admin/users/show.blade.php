@extends('layouts.admin')
@section('title','User Details')
@section('page_title','User Details')
@section('content')
<a href="{{ route('admin.users.index') }}" class="mb-6 inline-flex items-center gap-2 text-sm font-bold text-slate-500"><i data-lucide="arrow-left" class="size-4"></i>Back to users</a>
<div class="grid gap-7 xl:grid-cols-[minmax(0,1fr)_380px]">
<section class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
<h2 class="font-display text-3xl font-extrabold">{{ $user->full_name }}</h2><p class="mt-2 text-sm text-slate-500">{{ $user->email }}</p>
<div class="mt-7 grid gap-5 sm:grid-cols-2"><div><small class="text-slate-400">Phone</small><p class="font-bold">{{ $user->phone ?: 'Not provided' }}</p></div><div><small class="text-slate-400">Role</small><p class="font-bold capitalize">{{ $user->role }}</p></div><div><small class="text-slate-400">Status</small><p class="font-bold capitalize">{{ $user->status }}</p></div><div><small class="text-slate-400">Last Login</small><p class="font-bold">{{ $user->last_login_at?->format('M d, Y h:i A') ?? 'Never' }}</p></div></div>
</section>
<form action="{{ route('admin.users.update',$user) }}" method="POST" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">@csrf @method('PUT')
<h2 class="font-display text-xl font-extrabold">Update Account</h2>
<div class="mt-5 space-y-4">
@foreach([['first_name','First Name',$user->first_name],['middle_name','Middle Name',$user->middle_name],['last_name','Last Name',$user->last_name],['email','Email',$user->email],['phone','Phone',$user->phone]] as $f)<div><label class="mb-2 block text-sm font-bold">{{ $f[1] }}</label><input name="{{ $f[0] }}" value="{{ old($f[0],$f[2]) }}" class="min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm"></div>@endforeach
<select name="role" class="min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm">@foreach(['admin','employer','applicant'] as $role)<option value="{{ $role }}" @selected($user->role===$role)>{{ ucfirst($role) }}</option>@endforeach</select>
<select name="status" class="min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm">@foreach(['active','inactive','suspended'] as $status)<option value="{{ $status }}" @selected($user->status===$status)>{{ ucfirst($status) }}</option>@endforeach</select>
<button class="min-h-12 w-full rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 text-sm font-bold text-white">Save Changes</button>
</div></form>
</div>
@endsection
