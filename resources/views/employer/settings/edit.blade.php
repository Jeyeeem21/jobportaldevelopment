@extends('layouts.employer')

@section('title', 'Account Settings')
@section('page_title', 'Account Settings')

@section('content')
<div class="grid gap-7 xl:grid-cols-[minmax(0,1fr)_340px]">
    <section
        x-data="{
            password: '',
            confirmation: '',
            show: false,
            valid() {
                return this.password.length >= 8 &&
                    /[A-Z]/.test(this.password) &&
                    /[a-z]/.test(this.password) &&
                    /[0-9]/.test(this.password) &&
                    /[^A-Za-z0-9]/.test(this.password) &&
                    this.password === this.confirmation;
            }
        }"
        class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm"
    >
        <h2 class="font-display text-2xl font-extrabold">Change Password</h2>
        <p class="mt-2 text-sm text-slate-500">Protect your employer account using a strong password.</p>

        <form action="{{ route('employer.settings.password') }}" method="POST" class="mt-7 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-2 block text-sm font-bold">Current Password</label>
                <input name="current_password" type="password" required class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">New Password</label>
                <input name="password" x-model="password" :type="show ? 'text' : 'password'" required class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Confirm New Password</label>
                <input name="password_confirmation" x-model="confirmation" :type="show ? 'text' : 'password'" required class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
            </div>

            <label class="flex items-center gap-3 text-sm text-slate-600">
                <input type="checkbox" x-model="show" class="size-4 rounded text-brand-600">
                Show passwords
            </label>

            <button :disabled="!valid()" :class="valid() ? '' : 'cursor-not-allowed opacity-50'" class="flex min-h-13 w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-5 text-sm font-extrabold text-white">
                <i data-lucide="shield-check" class="size-5"></i> Update Password
            </button>
        </form>
    </section>

    <aside class="space-y-5">
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-display text-xl font-extrabold">Account Information</h2>
            <div class="mt-5 grid gap-4 text-sm">
                <div><small class="text-slate-400">Email</small><p class="mt-1 font-bold">{{ $user->email }}</p></div>
                <div><small class="text-slate-400">Role</small><p class="mt-1 font-bold capitalize">{{ $user->role }}</p></div>
                <div><small class="text-slate-400">Status</small><p class="mt-1 font-bold capitalize text-emerald-600">{{ $user->status }}</p></div>
                <div><small class="text-slate-400">Member Since</small><p class="mt-1 font-bold">{{ $user->created_at->format('F Y') }}</p></div>
            </div>
        </section>
    </aside>
</div>
@endsection
