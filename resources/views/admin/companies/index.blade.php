@extends('layouts.admin')
@section('title', 'Companies')
@section('page_title', 'Companies')
@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
        <h2 class="font-display text-3xl font-extrabold">Company Management</h2>
        <p class="mt-2 text-sm text-slate-500">Review, verify, activate, or suspend employer companies.</p>
        </div>
        <a href="{{ route('admin.companies.create') }}" class="rounded-xl bg-brand-700 px-5 py-3 text-sm font-bold text-white">Add Company</a>
    </div>
    <section class="mt-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="GET" class="mb-7  gap-3 flex justify-end"><select name="verification_status"
                class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm">
                <option value="">All verification states</option>
                @foreach (['pending', 'verified', 'rejected'] as $s)
                    <option value="{{ $s }}" @selected(request('verification_status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select><button class="rounded-xl bg-navy-950 px-5 text-sm font-bold text-white">Filter</button></form>
        <div class="overflow-x-auto">
            <div data-datatable-wrapper class="overflow-x-auto">
                <table data-local-datatable class="min-w-full">
                    <thead>
                        <tr class="border-b border-slate-200 text-left text-xs uppercase text-slate-400">
                            <th class="px-4 py-4">Company</th>
                            <th class="px-4 py-4">Verification</th>
                            <th class="px-4 py-4">Status</th>
                            <th class="px-4 py-4">Jobs</th>
                            <th class="px-4 py-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($companies as $company)
                            <tr>
                                <td class="px-4 py-5">
                                    <strong class="block text-sm">{{ $company->name }}</strong>
                                    @if (!empty($company->email))
                                        <small class="text-xs text-slate-500">{{ $company->email }}</small>
                                    @endif
                                </td>
                                <td class="px-4 py-5 capitalize">
                                    {{ $company->verification_status ?? ($company->is_verified ? 'verified' : 'pending') }}
                                </td>
                                <td class="px-4 py-5 capitalize">{{ $company->status }}</td>
                                <td class="px-4 py-5 text-sm text-slate-600">
                                    {{ $company->jobs_count ?? ($company->jobs?->count() ?? 0) }}</td>
                                <td class="px-4 py-5 text-right">
                                    <a href="{{ route('admin.companies.show', $company) }}"
                                        class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-bold">View</a>
                                    @if($company->created_by === auth()->id() ? !$company->jobs_count && !$company->employer_profiles_count : $company->verification_status === 'rejected')<x-delete-action :action="route('admin.companies.destroy', $company)" />@endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-7"></div>
    </section>
@endsection
