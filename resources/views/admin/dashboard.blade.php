@extends('layouts.admin')
@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard')
@section('content')
    <div class="rounded-[2rem] bg-gradient-to-br from-navy-950 via-[#0b2b63] to-brand-800 p-8 text-white shadow-xl">
        <div class="absolute inset-0 opacity-10"
            style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 28px 28px;">
        </div>
        <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-cyan-300">Platform Overview</span>
        <h2 class="mt-3 font-display text-4xl font-extrabold">Welcome, {{ auth()->user()->first_name }}!</h2>
        <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">Manage users, verify companies, approve job posts, monitor
            applications, and configure the entire website.</p>

    </div>

    <div class="mt-7 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([['users-round', $stats['users'], 'Total Users', 'bg-blue-50 text-blue-600'], ['building-2', $stats['companies'], 'Companies', 'bg-emerald-50 text-emerald-600'], ['briefcase-business', $stats['activeJobs'], 'Active Jobs', 'bg-brand-50 text-brand-600'], ['file-check-2', $stats['applications'], 'Applications', 'bg-amber-50 text-amber-600']] as $stat)
            <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <span class="grid size-12 place-items-center rounded-2xl {{ $stat[3] }}"><i
                        data-lucide="{{ $stat[0] }}" class="size-6"></i></span>
                <strong class="mt-5 block font-display text-3xl">{{ number_format($stat[1]) }}</strong>
                <small class="text-sm text-slate-500">{{ $stat[2] }}</small>
            </article>
        @endforeach
    </div>

    <div class="mt-7 grid gap-7 xl:grid-cols-2">
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-2xl font-extrabold">Pending Companies</h2>
                    <p class="text-sm text-slate-500">Waiting for verification.</p>
                </div><a href="{{ route('admin.companies.index', ['verification_status' => 'pending']) }}"
                    class="text-sm font-bold text-brand-600">View All</a>
            </div>
            <div class="mt-6 grid gap-3">
                @forelse($pendingCompanies as $company)
                    <a href="{{ route('admin.companies.show', $company) }}"
                        class="flex items-center gap-4 rounded-2xl border border-slate-200 p-4"><span
                            class="grid size-12 place-items-center rounded-xl bg-brand-50 font-bold text-brand-700">{{ strtoupper(substr($company->name, 0, 1)) }}</span>
                        <div class="flex-1"><strong class="text-sm">{{ $company->name }}</strong>
                            <p class="text-xs text-slate-500">{{ $company->industry?->name }}</p>
                        </div><i data-lucide="chevron-right" class="size-5 text-slate-300"></i>
                </a>@empty<p class="rounded-2xl bg-slate-50 p-6 text-center text-sm text-slate-500">No pending
                        companies.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-2xl font-extrabold">Pending Job Posts</h2>
                    <p class="text-sm text-slate-500">Waiting for admin approval.</p>
                </div><a href="{{ route('admin.jobs.index', ['approval_status' => 'pending']) }}"
                    class="text-sm font-bold text-brand-600">View All</a>
            </div>
            <div class="mt-6 grid gap-3">
                @forelse($pendingJobs as $job)
                    <a href="{{ route('admin.jobs.show', $job) }}"
                        class="flex items-center gap-4 rounded-2xl border border-slate-200 p-4"><span
                            class="grid size-12 place-items-center rounded-xl bg-blue-50 text-blue-600"><i
                                data-lucide="briefcase-business" class="size-5"></i></span>
                        <div class="flex-1"><strong class="text-sm">{{ $job->title }}</strong>
                            <p class="text-xs text-slate-500">{{ $job->company?->name }}</p>
                        </div><i data-lucide="chevron-right" class="size-5 text-slate-300"></i>
                </a>@empty<p class="rounded-2xl bg-slate-50 p-6 text-center text-sm text-slate-500">No pending jobs.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
