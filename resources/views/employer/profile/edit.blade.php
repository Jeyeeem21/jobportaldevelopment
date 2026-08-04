@extends('layouts.employer')

@section('title', 'My Profile')
@section('page_title', 'My Profile')

@section('content')
<form
    action="{{ route('employer.profile.update') }}"
    method="POST"
    enctype="multipart/form-data"
    x-data="{
        preview: '{{ $user->avatar ? asset('storage/'.$user->avatar) : '' }}',
        remove: false
    }"
    class="grid gap-7 xl:grid-cols-[minmax(0,1fr)_340px]"
>
    @csrf
    @method('PUT')
    <input type="hidden" name="remove_avatar" :value="remove ? 1 : 0">

    <section class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
        <h2 class="font-display text-2xl font-extrabold">Personal and Work Information</h2>

        <div class="mt-7 flex flex-col gap-6 sm:flex-row sm:items-center">
            <div class="grid size-28 shrink-0 place-items-center overflow-hidden rounded-[2rem] bg-brand-50 font-display text-3xl font-extrabold text-brand-700">
                <template x-if="preview"><img :src="preview" class="h-full w-full object-cover"></template>
                <template x-if="!preview"><span>{{ strtoupper(substr($user->first_name, 0, 1).substr($user->last_name, 0, 1)) }}</span></template>
            </div>

            <div class="flex flex-wrap gap-3">
                <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-brand-50 px-4 py-2 text-sm font-bold text-brand-700">
                    <i data-lucide="upload" class="size-4"></i> Choose Photo
                    <input type="file" name="avatar" accept="image/*" class="hidden" @change="preview = URL.createObjectURL($event.target.files[0]); remove = false">
                </label>
                <button type="button" @click="preview = ''; remove = true" class="rounded-xl bg-rose-50 px-4 py-2 text-sm font-bold text-rose-600">Remove</button>
            </div>
        </div>

        <div class="mt-8 grid gap-5 sm:grid-cols-2">
            @foreach ([
                ['first_name', 'First Name', $user->first_name, true],
                ['middle_name', 'Middle Name', $user->middle_name, false],
                ['last_name', 'Last Name', $user->last_name, true],
                ['phone', 'Mobile Number', $user->phone, false],
                ['position', 'Position', $profile?->position, true],
                ['department', 'Department', $profile?->department, false],
            ] as $field)
                <div>
                    <label class="mb-2 block text-sm font-bold">{{ $field[1] }}</label>
                    <input name="{{ $field[0] }}" value="{{ old($field[0], $field[2]) }}" @required($field[3]) class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                </div>
            @endforeach
        </div>

        <label class="mt-6 flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200 p-4">
            <input type="checkbox" name="is_primary_contact" value="1" @checked(old('is_primary_contact', $profile?->is_primary_contact)) class="mt-1 size-4 rounded text-brand-600">
            <span>
                <strong class="block text-sm">Primary company contact</strong>
                <small class="mt-1 block text-slate-500">Use this account as the main contact for company communications.</small>
            </span>
        </label>

        <button class="mt-7 flex min-h-13 items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-6 text-sm font-extrabold text-white">
            <i data-lucide="save" class="size-5"></i> Save Profile
        </button>
    </section>

    <aside>
        <div class="sticky top-28 rounded-3xl bg-gradient-to-br from-navy-950 to-brand-800 p-6 text-white shadow-xl">
            <i data-lucide="building-2" class="size-9 text-cyan-300"></i>
            <h2 class="mt-5 font-display text-xl font-extrabold">{{ $profile?->company?->name ?? 'No Company Profile' }}</h2>
            <p class="mt-3 text-sm leading-7 text-slate-300">Your employer profile is linked to the company shown here.</p>
            <a href="{{ route('employer.company.edit') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-extrabold">
                Manage Company
                <i data-lucide="arrow-right" class="size-4"></i>
            </a>
        </div>
    </aside>
</form>
@endsection
