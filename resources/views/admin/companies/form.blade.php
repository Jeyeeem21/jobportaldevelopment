@extends('layouts.admin')

@section('title', $company->exists ? 'Edit Company' : 'Add Company')
@section('page_title', $company->exists ? 'Edit Company' : 'Add Company')

@section('content')
<div class="mx-auto max-w-[90rem]">
<a href="{{ $company->exists ? route('admin.companies.show', $company) : route('admin.companies.index') }}" class="mb-6 inline-flex gap-2 text-sm font-bold text-brand-700">
    <i data-lucide="arrow-left" class="size-4"></i> Back to {{ $company->exists ? 'company details' : 'companies' }}
</a>
<form method="POST" action="{{ $company->exists ? route('admin.companies.update', $company) : route('admin.companies.store') }}" class="space-y-5">
    @csrf
    @if ($company->exists)
        @method('PUT')
    @endif
    <x-admin.company-fields :company="$company" />
    <div class="flex justify-end">
        <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-brand-700 px-5 text-sm font-bold text-white hover:bg-brand-800 sm:w-auto">
            <i data-lucide="save" class="size-4" aria-hidden="true"></i>
            {{ $company->exists ? 'Save changes' : 'Save company' }}
        </button>
    </div>
</form>
</div>
@endsection
