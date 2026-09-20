@extends('layouts.applicant')

@section('title', 'Account Settings')
@section('page_title', 'Account Settings')

@section('content')
<div class="grid gap-7 xl:grid-cols-[minmax(0,1fr)_340px]">

<section class="xl:col-span-2 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
    <div class="flex items-start gap-4">
        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-cyan-50 text-cyan-700">
            <i data-lucide="eye" class="size-6"></i>
        </span>
        <div>
            <h2 class="font-display text-2xl font-extrabold">Talent Visibility & Privacy</h2>
            <p class="mt-2 text-sm text-slate-500">Control whether employers and administrators can discover your profile, skills, and resume.</p>
        </div>
    </div>

    <form action="{{ route('applicant.settings.visibility') }}" method="POST" class="mt-7 space-y-5">
        @csrf
        @method('PUT')

        <label class="flex items-start gap-4 rounded-2xl border border-slate-200 p-5">
            <input type="checkbox" name="is_searchable" value="1" @checked(old('is_searchable', $user->applicantProfile?->is_searchable)) class="mt-1 size-5 rounded border-slate-300 text-brand-600">
            <span><strong class="block text-sm">Allow employers and admin to find my profile</strong><small class="mt-1 block text-slate-500">Your basic applicant profile can appear in Talent Search.</small></span>
        </label>

        <label class="flex items-start gap-4 rounded-2xl border border-slate-200 p-5">
            <input type="checkbox" name="skills_public" value="1" @checked(old('skills_public', $user->applicantProfile?->skills_public)) class="mt-1 size-5 rounded border-slate-300 text-brand-600">
            <span><strong class="block text-sm">Make my skills visible and searchable</strong><small class="mt-1 block text-slate-500">Employers/admin can see your skills and find you using skill filters.</small></span>
        </label>

        <div>
            <label for="public_resume_id" class="mb-2 block text-sm font-bold text-slate-700">Public Resume</label>
            <select id="public_resume_id" name="public_resume_id" class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                <option value="">Keep all resumes private</option>
                @foreach($user->resumes as $resume)
                    <option value="{{ $resume->id }}" @selected((string) old('public_resume_id', optional($user->resumes->firstWhere('is_public', true))->id) === (string) $resume->id)>
                        {{ $resume->title ?: $resume->file_name }}
                    </option>
                @endforeach
            </select>
            <p class="mt-2 text-xs text-slate-500">Only the selected resume is visible through Talent Search. Job application resumes are unaffected.</p>
        </div>

        <button class="inline-flex min-h-12 items-center gap-2 rounded-2xl bg-brand-600 px-5 text-sm font-extrabold text-white">
            <i data-lucide="save" class="size-4"></i> Save Privacy Settings
        </button>
    </form>
</section>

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
