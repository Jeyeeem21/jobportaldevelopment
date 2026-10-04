@extends('layouts.auth')

@section('title', 'Create Account')
@section('meta_description', 'Create an applicant or employer account on '.($siteSettings['name'] ?? 'JobPortal').'.')

@section('content')
<div
    x-data="{
        role: @js(old('role', request('role') === 'employer' && \App\Models\SiteSetting::getValue('allow_employer_registration', true) ? 'employer' : (\App\Models\SiteSetting::getValue('allow_applicant_registration', true) ? 'applicant' : 'employer'))),
        password: '',
        confirmPassword: '',
        showPassword: false,

        hasLength() {
            return this.password.length >= {{ max(8, (int) \App\Models\SiteSetting::getValue('password_min_length', 8)) }};
        },

        hasUppercase() {
            return /[A-Z]/.test(this.password);
        },

        hasLowercase() {
            return /[a-z]/.test(this.password);
        },

        hasNumber() {
            return /[0-9]/.test(this.password);
        },

        hasSymbol() {
            return /[^A-Za-z0-9]/.test(this.password);
        },

        matches() {
            return this.password.length > 0 &&
                this.password === this.confirmPassword;
        },

        validPassword() {
            return this.hasLength() &&
                this.hasUppercase() &&
                this.hasLowercase() &&
                this.hasNumber() &&
                this.hasSymbol() &&
                this.matches();
        }
    }"
    class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-2xl shadow-slate-300/40 sm:p-8"
>
    <div>
        <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-brand-600">
            Join {{ $siteSettings['name'] ?? 'JobPortal' }}
        </span>

        <h1 class="mt-3 font-display text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
            Create your account
        </h1>

        <p class="mt-3 text-sm leading-6 text-slate-500">
            Choose how you plan to use the platform, then complete your account information.
        </p>
    </div>

    @if ($errors->any())
        <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            <div class="flex gap-3">
                <i data-lucide="circle-alert" class="mt-0.5 size-5 shrink-0"></i>

                <div>
                    <strong class="font-bold">Please correct the following:</strong>

                    <ul class="mt-1 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST" class="mt-7 space-y-5">
        @csrf

        <fieldset>
            <legend class="mb-3 text-sm font-bold text-slate-700">
                I want to join as
            </legend>

            <div class="grid gap-3 sm:grid-cols-2">
                <label
                    class="cursor-pointer rounded-2xl border p-4 transition"
                    x-show="@js(\App\Models\SiteSetting::getValue('allow_applicant_registration', true))"
                    :class="role === 'applicant'
                        ? 'border-brand-500 bg-brand-50 ring-4 ring-brand-100'
                        : 'border-slate-200 bg-white hover:border-brand-200'"
                >
                    <input
                        x-model="role"
                        type="radio"
                        name="role"
                        value="applicant"
                        class="sr-only"
                    >

                    <span class="flex items-start gap-3">
                        <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-blue-100 text-blue-600">
                            <i data-lucide="user-round-search" class="size-5"></i>
                        </span>

                        <span>
                            <strong class="block text-sm font-extrabold text-slate-900">
                                Applicant
                            </strong>
                            <small class="mt-1 block leading-5 text-slate-500">
                                Find jobs and submit applications.
                            </small>
                        </span>
                    </span>
                </label>

                <label
                    class="cursor-pointer rounded-2xl border p-4 transition"
                    :class="role === 'employer'
                        ? 'border-brand-500 bg-brand-50 ring-4 ring-brand-100'
                        : 'border-slate-200 bg-white hover:border-brand-200'"
                    x-show="@js(\App\Models\SiteSetting::getValue('allow_employer_registration', true))"
                >
                    <input
                        x-model="role"
                        type="radio"
                        name="role"
                        value="employer"
                        class="sr-only"
                    >

                    <span class="flex items-start gap-3">
                        <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-emerald-100 text-emerald-600">
                            <i data-lucide="building-2" class="size-5"></i>
                        </span>

                        <span>
                            <strong class="block text-sm font-extrabold text-slate-900">
                                Employer
                            </strong>
                            <small class="mt-1 block leading-5 text-slate-500">
                                Post jobs and manage applicants.
                            </small>
                        </span>
                    </span>
                </label>
            </div>
        </fieldset>

        {{-- Applicant-only Google registration --}}
        <div
            x-cloak
            x-show="role === 'applicant'"
            x-transition
            class="rounded-2xl border border-blue-100 bg-blue-50/60 p-4"
        >
            <p class="text-sm font-bold text-slate-800">
                Faster applicant registration
            </p>

            <p class="mt-1 text-xs leading-5 text-slate-500">
                Create or access your applicant account using your Google account.
            </p>

            <a
                href="{{ route('auth.google.redirect') }}"
                class="mt-4 flex min-h-13 w-full items-center justify-center gap-3 rounded-xl border border-slate-300 bg-white px-5 text-sm font-extrabold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50"
            >
                <svg class="size-5" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#4285F4" d="M21.6 12.23c0-.71-.06-1.4-.18-2.07H12v3.92h5.38a4.6 4.6 0 0 1-2 3.02v2.51h3.24c1.9-1.75 2.98-4.33 2.98-7.38Z"/>
                    <path fill="#34A853" d="M12 22c2.7 0 4.97-.9 6.62-2.39l-3.24-2.51c-.9.6-2.05.96-3.38.96-2.61 0-4.82-1.76-5.61-4.13H3.04v2.6A10 10 0 0 0 12 22Z"/>
                    <path fill="#FBBC05" d="M6.39 13.93A6 6 0 0 1 6.08 12c0-.67.11-1.32.31-1.93v-2.6H3.04A10 10 0 0 0 2 12c0 1.61.38 3.14 1.04 4.53l3.35-2.6Z"/>
                    <path fill="#EA4335" d="M12 5.94c1.47 0 2.79.51 3.83 1.5l2.87-2.88C16.97 2.95 14.7 2 12 2a10 10 0 0 0-8.96 5.47l3.35 2.6C7.18 7.7 9.39 5.94 12 5.94Z"/>
                </svg>

                Continue with Google
            </a>

            <div class="my-4 flex items-center gap-3">
                <span class="h-px flex-1 bg-blue-100"></span>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    or complete the form
                </span>
                <span class="h-px flex-1 bg-blue-100"></span>
            </div>

            <p class="text-[11px] leading-5 text-slate-400">
                Google registration always creates an Applicant account. Employer accounts must use the regular registration form.
            </p>
        </div>


        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="first_name" class="mb-2 block text-sm font-bold text-slate-700">
                    First name <span class="text-rose-500">*</span>
                </label>

                <input
                    id="first_name"
                    name="first_name"
                    value="{{ old('first_name') }}"
                    required
                    autocomplete="given-name"
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none transition focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100"
                >
            </div>

            <div>
                <label for="middle_name" class="mb-2 block text-sm font-bold text-slate-700">
                    Middle name
                </label>

                <input
                    id="middle_name"
                    name="middle_name"
                    value="{{ old('middle_name') }}"
                    autocomplete="additional-name"
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none transition focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100"
                >
            </div>

            <div>
                <label for="last_name" class="mb-2 block text-sm font-bold text-slate-700">
                    Last name <span class="text-rose-500">*</span>
                </label>

                <input
                    id="last_name"
                    name="last_name"
                    value="{{ old('last_name') }}"
                    required
                    autocomplete="family-name"
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none transition focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100"
                >
            </div>

            <div>
                <label for="phone" class="mb-2 block text-sm font-bold text-slate-700">
                    Mobile number
                </label>

                <input
                    id="phone"
                    name="phone"
                    type="tel"
                    value="{{ old('phone') }}"
                    placeholder="+63 9XX XXX XXXX"
                    autocomplete="tel"
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none transition focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100"
                >
            </div>
        </div>

        <div>
            <label for="email" class="mb-2 block text-sm font-bold text-slate-700">
                Email address <span class="text-rose-500">*</span>
            </label>

            <div class="flex min-h-13 items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 transition focus-within:border-brand-500 focus-within:bg-white focus-within:ring-4 focus-within:ring-brand-100">
                <i data-lucide="mail" class="size-5 shrink-0 text-slate-400"></i>

                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    placeholder="you@example.com"
                    required
                    class="w-full border-0 bg-transparent text-sm outline-none"
                >
            </div>
        </div>

        <div x-show="role === 'applicant'" x-transition>
            <label for="headline" class="mb-2 block text-sm font-bold text-slate-700">
                Professional headline <span class="text-rose-500">*</span>
            </label>

            <input
                id="headline"
                name="headline"
                value="{{ old('headline') }}"
                placeholder="e.g. Senior Laravel Developer"
                :required="role === 'applicant'"
                class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none transition focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100"
            >
        </div>

        <div x-cloak x-show="role === 'employer'" x-transition>
            <label for="position" class="mb-2 block text-sm font-bold text-slate-700">
                Your position <span class="text-rose-500">*</span>
            </label>

            <input
                id="position"
                name="position"
                value="{{ old('position') }}"
                placeholder="e.g. HR Manager"
                :required="role === 'employer'"
                class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none transition focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100"
            >

            <p class="mt-2 text-xs text-slate-500">
                You can create or connect your company profile after registration.
            </p>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="password" class="mb-2 block text-sm font-bold text-slate-700">
                    Password <span class="text-rose-500">*</span>
                </label>

                <div class="flex min-h-13 items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 transition focus-within:border-brand-500 focus-within:bg-white focus-within:ring-4 focus-within:ring-brand-100">
                    <i data-lucide="lock-keyhole" class="size-5 shrink-0 text-slate-400"></i>

                    <input
                        id="password"
                        name="password"
                        x-model="password"
                        :type="showPassword ? 'text' : 'password'"
                        autocomplete="new-password"
                        required
                        class="w-full border-0 bg-transparent text-sm outline-none"
                    >

                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="text-slate-400 hover:text-brand-600"
                        aria-label="Toggle password visibility"
                    >
                        <i x-show="!showPassword" data-lucide="eye" class="size-5"></i>
                        <i x-cloak x-show="showPassword" data-lucide="eye-off" class="size-5"></i>
                    </button>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-bold text-slate-700">
                    Confirm password <span class="text-rose-500">*</span>
                </label>

                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    x-model="confirmPassword"
                    :type="showPassword ? 'text' : 'password'"
                    autocomplete="new-password"
                    required
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none transition focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100"
                >
            </div>
        </div>

        <div class="grid gap-2 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-xs sm:grid-cols-2">
            <span
                class="flex items-center gap-2"
                :class="hasLength() ? 'text-emerald-600' : 'text-slate-500'"
            >
                <span class="grid size-4 place-items-center">
                    <i x-show="hasLength()" data-lucide="circle-check" class="size-4"></i>
                    <i x-show="!hasLength()" data-lucide="circle" class="size-4"></i>
                </span>
                At least {{ max(8, (int) \App\Models\SiteSetting::getValue('password_min_length', 8)) }} characters
            </span>

            <span
                class="flex items-center gap-2"
                :class="hasUppercase() && hasLowercase()
                    ? 'text-emerald-600'
                    : 'text-slate-500'"
            >
                <span class="grid size-4 place-items-center">
                    <i x-show="hasUppercase() && hasLowercase()" data-lucide="circle-check" class="size-4"></i>
                    <i x-show="!(hasUppercase() && hasLowercase())" data-lucide="circle" class="size-4"></i>
                </span>
                Uppercase and lowercase
            </span>

            <span
                class="flex items-center gap-2"
                :class="hasNumber() ? 'text-emerald-600' : 'text-slate-500'"
            >
                <span class="grid size-4 place-items-center">
                    <i x-show="hasNumber()" data-lucide="circle-check" class="size-4"></i>
                    <i x-show="!hasNumber()" data-lucide="circle" class="size-4"></i>
                </span>
                At least one number
            </span>

            <span
                class="flex items-center gap-2"
                :class="hasSymbol() ? 'text-emerald-600' : 'text-slate-500'"
            >
                <span class="grid size-4 place-items-center">
                    <i x-show="hasSymbol()" data-lucide="circle-check" class="size-4"></i>
                    <i x-show="!hasSymbol()" data-lucide="circle" class="size-4"></i>
                </span>
                At least one symbol
            </span>

            <span
                class="flex items-center gap-2 sm:col-span-2"
                :class="matches() ? 'text-emerald-600' : 'text-slate-500'"
            >
                <span class="grid size-4 place-items-center">
                    <i x-show="matches()" data-lucide="circle-check" class="size-4"></i>
                    <i x-show="!matches()" data-lucide="circle" class="size-4"></i>
                </span>
                Passwords match
            </span>
        </div>

        <label class="flex cursor-pointer items-start gap-3 text-sm leading-6 text-slate-600">
            <input
                type="checkbox"
                name="terms"
                value="1"
                @checked(old('terms'))
                required
                class="mt-1 size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500"
            >

            <span>
                I agree to the
                <a href="{{ route('terms') }}" target="_blank" rel="noopener" class="font-bold text-brand-600">Terms of Service</a>
                and
                <a href="{{ route('privacy') }}" target="_blank" rel="noopener" class="font-bold text-brand-600">Privacy Policy</a>.
            </span>
        </label>

        <button
            type="submit"
            :disabled="!validPassword()"
            :class="validPassword()
                ? 'hover:-translate-y-0.5'
                : 'cursor-not-allowed opacity-50'"
            class="flex min-h-14 w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-6 text-sm font-extrabold text-white shadow-xl shadow-brand-900/20 transition"
        >
            Create Account
            <i data-lucide="arrow-right" class="size-5"></i>
        </button>
    </form>

    <p class="mt-7 text-center text-sm text-slate-500">
        Already have an account?
        <a
            href="{{ route('login') }}"
            class="font-extrabold text-brand-600 hover:text-brand-700"
        >
            Login here
        </a>
    </p>
</div>
@endsection
