@extends('layouts.admin')
@section('title', 'User Details')
@section('page_title', 'User Details')

@section('content')
    <a href="{{ route('admin.users.index') }}" class="mb-6 inline-flex items-center gap-2 text-sm font-bold text-slate-600 hover:text-brand-700">
        <i data-lucide="arrow-left" class="size-4" aria-hidden="true"></i>
        Back to users
    </a>

    <section class="mb-6 flex flex-wrap items-center gap-4 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        @if ($user->isApplicant() && $user->avatar)
            <span class="relative shrink-0">
                <img src="{{ asset('storage/'.$user->avatar) }}" alt="" class="size-16 rounded-2xl object-cover">
                <span class="absolute -bottom-1 -right-1 grid size-6 place-items-center rounded-full bg-brand-50 text-brand-700 ring-2 ring-white">
                    <i data-lucide="user-round" class="size-3.5" aria-hidden="true"></i>
                </span>
            </span>
        @else
            <span class="grid size-16 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-700">
                <i data-lucide="user-round" class="size-8" aria-hidden="true"></i>
            </span>
        @endif
        <div class="min-w-0">
            <h2 class="break-words font-display text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ $user->full_name }}</h2>
        </div>
    </section>

    <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_21rem]">
        <div class="grid min-w-0 gap-6">
            <div class="grid gap-6 lg:grid-cols-2">
                <x-admin.detail-card title="Contact Information" icon="contact-round">
                    <x-admin.detail-fields :humanize="true" :fields="[
                        'Email' => $user->email,
                        'Phone' => $user->phone,
                        'Middle Name' => $user->middle_name,
                    ]" />
                </x-admin.detail-card>

                <x-admin.detail-card title="Account Information" icon="shield-check">
                    <x-admin.detail-fields :humanize="true" :fields="[
                        'Role' => ucfirst($user->role),
                        'Status' => ucfirst($user->status),
                        'Joined' => $user->created_at?->format('M d, Y'),
                        'Last Login' => $user->last_login_at?->format('M d, Y h:i A') ?? 'Never',
                    ]" />
                </x-admin.detail-card>
            </div>

            @include('admin.users._applicant-profile')

            @if ($user->employerProfile)
                <x-admin.detail-card title="Employer Information" icon="building-2">
                    <x-admin.detail-fields :humanize="true" :fields="['Company' => $user->employerProfile->company?->name]" />
                </x-admin.detail-card>
            @endif
        </div>

        <x-admin.detail-card title="Update Account" icon="settings-2" class="xl:sticky xl:top-6">
            <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <p class="text-sm text-slate-600">Role <strong class="text-slate-900">{{ ucfirst($user->role) }}</strong></p>
                <div>
                    <label for="account_status" class="block text-sm font-bold text-slate-900">Status</label>
                    <select id="account_status" name="status"
                        class="mt-2 min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm">
                        @foreach (['active', 'inactive', 'suspended'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $user->status) === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="mt-2 text-sm text-rose-700">{{ $message }}</p>
                    @enderror
                </div>
                <button class="min-h-12 w-full rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 text-sm font-bold text-white">
                    Save Changes
                </button>
            </form>
        </x-admin.detail-card>
    </div>
@endsection
