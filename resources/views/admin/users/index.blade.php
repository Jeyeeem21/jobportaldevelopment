@extends('layouts.admin')
@section('title', 'Users')
@section('page_title', 'Users')
@section('content')
    <div>
        <h2 class="font-display text-3xl font-extrabold">User Management</h2>
        <p class="mt-2 text-sm text-slate-500">Manage admin, employer, and applicant accounts.</p>
    </div>
    <section class="mt-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="GET" class="mb-7 gap-3 flex justify-end">
            <select name="role" class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm">
                <option value="">All roles</option>
                @foreach (['admin', 'employer', 'applicant'] as $role)
                    <option value="{{ $role }}" @selected(request('role') === $role)>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
            <select name="status" class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm">
                <option value="">All statuses</option>
                @foreach (['active', 'inactive', 'suspended'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="btn rounded-xl bg-navy-950 px-5 text-sm font-bold text-white">Filter</button>
        </form>
        <div class="overflow-x-auto">
            <div data-datatable-wrapper class="overflow-x-auto">
                <table data-local-datatable class="min-w-full">
                    <thead>
                        <tr class="border-b border-slate-200 text-left text-xs uppercase text-slate-400">
                            <th class="px-4 py-4">User</th>
                            <th class="px-4 py-4">Role</th>
                            <th class="px-4 py-4">Status</th>
                            <th class="px-4 py-4">Joined</th>
                            <th class="px-4 py-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $user)
                            <tr>
                                <td class="px-4 py-5"><strong class="block text-sm">{{ $user->full_name }}</strong><small
                                        class="text-xs text-slate-500">{{ $user->email }}</small></td>
                                <td class="px-4 py-5 capitalize">{{ $user->role }}</td>
                                <td class="px-4 py-5 capitalize">{{ $user->status }}</td>
                                <td class="px-4 py-5 text-sm text-slate-500">{{ $user->created_at->format('M d, Y') }}</td>
                                <td class="px-4 py-5 text-right"><a href="{{ route('admin.users.show', $user) }}"
                                        class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-bold">View</a>
                                    @if($user->id !== auth()->id())<x-delete-action :action="route('admin.users.destroy', $user)" message="Are you sure you want to delete this user account? Existing activity and application records will be retained." />@endif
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
