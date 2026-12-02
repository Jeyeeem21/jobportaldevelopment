@extends('layouts.admin')
@section('title', $company->name)
@section('page_title', 'Company Review')

@section('content')
    <a href="{{ route('admin.companies.index') }}" class="mb-6 inline-flex items-center gap-2 text-sm font-bold text-slate-600">
        <i data-lucide="arrow-left" class="size-4" aria-hidden="true"></i> Back to companies
    </a>

    @if ($company->created_by === auth()->id())
        <div class="mb-5 flex items-center gap-3">
            <a href="{{ route('admin.companies.edit', $company) }}" class="rounded-xl bg-brand-700 px-4 py-2 text-sm font-bold text-white">Edit Company</a>
            @if (!$company->jobs_count && !$company->employer_profiles_count)
                <x-delete-action :action="route('admin.companies.destroy', $company)" />
            @endif
        </div>
    @endif

    <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">
        <div class="grid gap-6">
            <x-admin.detail-card :title="$company->name" icon="building-2">
                <x-admin.detail-fields :fields="[
                    'Industry' => $company->industry?->name,
                    'Company Size' => $company->companySize?->name,
                    'Year Founded' => $company->founded_year,
                    'Registration Number' => $company->registration_number,
                    'Jobs' => $company->jobs_count,
                ]" />
                <h3 class="mt-5 border-t border-slate-100 pt-5 text-sm font-bold text-slate-900">About the company</h3>
                <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-slate-700">{{ $company->description ?: 'Not provided' }}</p>
            </x-admin.detail-card>

            <div class="grid gap-6 lg:grid-cols-2">
                <x-admin.detail-card title="Contact and Website" icon="contact-round">
                    <x-admin.detail-fields :fields="['Email' => $company->email, 'Phone' => $company->phone, 'Website' => $company->website]" />
                </x-admin.detail-card>
                <x-admin.detail-card title="Office Address" icon="map-pin">
                    <x-admin.detail-fields :fields="['Address' => $company->address, 'Postal Code' => $company->postal_code]" />
                </x-admin.detail-card>
            </div>
        </div>

        <x-admin.detail-card title="Verification" icon="shield-check">
            <form action="{{ route('admin.companies.status', $company) }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')
                <x-admin.company-input name="verification_status" label="Verification status"
                    :options="['pending' => 'Pending', 'verified' => 'Verified', 'rejected' => 'Rejected']"
                    :value="old('verification_status', $company->verification_status)" required />
                <x-admin.company-input name="status" label="Company status"
                    :options="['active' => 'Active', 'inactive' => 'Inactive', 'suspended' => 'Suspended']"
                    :value="old('status', $company->status)" required />
                <x-admin.company-input name="remarks" label="Remarks" type="textarea" :value="old('remarks')" rows="4" maxlength="2000" />
                <button type="submit" class="min-h-12 w-full rounded-xl bg-brand-700 px-4 text-sm font-bold text-white">Update Status</button>
            </form>
        </x-admin.detail-card>
    </div>
@endsection
