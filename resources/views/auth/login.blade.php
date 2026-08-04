@extends('layouts.auth')

@section('title', 'Login')
@section('meta_description', 'Login to your OSY_SkiMat account.')

@section('content')
<div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-2xl shadow-slate-300/40 sm:p-9">
    <div>
        <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-brand-600">Welcome Back</span>
        <h1 class="mt-3 font-display text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Login to your account</h1>
        <p class="mt-3 text-sm leading-6 text-slate-500">Continue your job search, manage applications, or find the right candidates.</p>
    </div>

    @if ($errors->any())
        <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            <div class="flex gap-3">
                <i data-lucide="circle-alert" class="mt-0.5 size-5 shrink-0"></i>
                <div>
                    <strong class="font-bold">Please check your login details.</strong>
                    <ul class="mt-1 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('login.store') }}" method="POST" class="mt-8 space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-2 block text-sm font-bold text-slate-700">Email address</label>
            <div class="flex min-h-14 items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 transition focus-within:border-brand-500 focus-within:bg-white focus-within:ring-4 focus-within:ring-brand-100">
                <i data-lucide="mail" class="size-5 shrink-0 text-slate-400"></i>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    placeholder="you@example.com"
                    required
                    autofocus
                    class="w-full border-0 bg-transparent text-sm text-slate-900 outline-none"
                >
            </div>
        </div>

        <div x-data="{ visible: false }">
            <label for="password" class="mb-2 block text-sm font-bold text-slate-700">Password</label>
            <div class="flex min-h-14 items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 transition focus-within:border-brand-500 focus-within:bg-white focus-within:ring-4 focus-within:ring-brand-100">
                <i data-lucide="lock-keyhole" class="size-5 shrink-0 text-slate-400"></i>
                <input
                    id="password"
                    name="password"
                    :type="visible ? 'text' : 'password'"
                    autocomplete="current-password"
                    placeholder="Enter your password"
                    required
                    class="w-full border-0 bg-transparent text-sm text-slate-900 outline-none"
                >
                <button type="button" @click="visible = !visible" class="text-slate-400 hover:text-brand-600">
                    <i x-show="!visible" data-lucide="eye" class="size-5"></i>
                    <i x-cloak x-show="visible" data-lucide="eye-off" class="size-5"></i>
                </button>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    @checked(old('remember'))
                    class="size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                >
                Remember me
            </label>

            <a
                href="{{ route('password.request') }}"
                class="text-sm font-bold text-brand-600 hover:text-brand-700"
            >
                Forgot Password?
            </a>
        </div>

        <button type="submit" class="flex min-h-14 w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-6 text-sm font-extrabold text-white shadow-xl shadow-brand-900/20 transition hover:-translate-y-0.5">
            Login
            <i data-lucide="arrow-right" class="size-5"></i>
        </button>
    </form>

    <div class="my-7 flex items-center gap-4">
        <span class="h-px flex-1 bg-slate-200"></span>
        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">New to OSY_SkiMat?</span>
        <span class="h-px flex-1 bg-slate-200"></span>
    </div>

    <a href="{{ route('register') }}" class="flex min-h-14 w-full items-center justify-center rounded-2xl border border-slate-300 bg-white px-6 text-sm font-extrabold text-slate-700 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700">
        Create an account
    </a>
</div>
@endsection
