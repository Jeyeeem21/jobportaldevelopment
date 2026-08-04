@extends('layouts.applicant')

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
        class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8"
    >
        <h2 class="font-display text-2xl font-extrabold">Change Password</h2>
        <p class="mt-2 text-sm text-slate-500">Use a strong and unique password for your account.</p>

        <form action="{{ route('applicant.settings.password') }}" method="POST" class="mt-7 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="mb-2 block text-sm font-bold text-slate-700">Current Password</label>
                <input id="current_password" name="current_password" type="password" required class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100">
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-bold text-slate-700">New Password</label>
                <input id="password" name="password" x-model="password" :type="show ? 'text' : 'password'" required class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100">
            </div>

            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-bold text-slate-700">Confirm New Password</label>
                <input id="password_confirmation" name="password_confirmation" x-model="confirmation" :type="show ? 'text' : 'password'" required class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100">
            </div>

            <label class="flex cursor-pointer items-center gap-3 text-sm text-slate-600">
                <input type="checkbox" x-model="show" class="size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                Show passwords
            </label>

            <div class="grid gap-2 rounded-2xl bg-slate-50 p-4 text-xs sm:grid-cols-2">
                @foreach ([
                    ['password.length >= 8', 'At least 8 characters'],
                    ["/[A-Z]/.test(password) && /[a-z]/.test(password)", 'Uppercase and lowercase'],
                    ["/[0-9]/.test(password)", 'At least one number'],
                    ["/[^A-Za-z0-9]/.test(password)", 'At least one symbol'],
                    ["password && password === confirmation", 'Passwords match'],
                ] as $rule)
                    <span class="flex items-center gap-2" :class="{{ $rule[0] }} ? 'text-emerald-600' : 'text-slate-500'">
                        <i data-lucide="circle-check" class="size-4"></i>
                        {{ $rule[1] }}
                    </span>
                @endforeach
            </div>

            <button
                type="submit"
                :disabled="!valid()"
                :class="valid() ? '' : 'cursor-not-allowed opacity-50'"
                class="flex min-h-13 w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-5 text-sm font-extrabold text-white shadow-lg"
            >
                <i data-lucide="shield-check" class="size-5"></i>
                Update Password
            </button>
        </form>
    </section>

    <aside class="space-y-5">
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-display text-xl font-extrabold">Account Information</h2>

            <div class="mt-5 grid gap-4 text-sm">
                <div>
                    <small class="text-xs text-slate-400">Email Address</small>
                    <p class="mt-1 font-bold">{{ $user->email }}</p>
                </div>

                <div>
                    <small class="text-xs text-slate-400">Account Type</small>
                    <p class="mt-1 font-bold capitalize">{{ $user->role }}</p>
                </div>

                <div>
                    <small class="text-xs text-slate-400">Account Status</small>
                    <p class="mt-1 font-bold capitalize text-emerald-600">{{ $user->status }}</p>
                </div>

                <div>
                    <small class="text-xs text-slate-400">Member Since</small>
                    <p class="mt-1 font-bold">{{ $user->created_at->format('F Y') }}</p>
                </div>
            </div>
        </section>

        <section class="rounded-3xl bg-gradient-to-br from-navy-950 to-brand-800 p-6 text-white shadow-xl">
            <i data-lucide="shield-check" class="size-8 text-cyan-300"></i>
            <h2 class="mt-5 font-display text-xl font-extrabold">Protect your account</h2>
            <p class="mt-3 text-sm leading-7 text-slate-300">Never share your password and avoid using the same password on multiple websites.</p>
        </section>
    </aside>
</div>
@endsection
