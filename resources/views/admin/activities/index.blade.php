@extends('layouts.admin')
@section('title', 'Activity Logs')
@section('page_title', 'Activity Logs')

@section('content')
    <div>
        <h2 class="font-display text-3xl font-extrabold">Administrator Activity Logs</h2>
        <p class="mt-2 text-sm text-slate-500">Review important administrative actions.</p>
    </div>

    <section class="mt-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="overflow-x-auto">
            <div data-datatable-wrapper class="overflow-x-auto">
                <table data-local-datatable class="min-w-full">
                    <thead>
                        <tr class="border-b border-slate-200 text-left text-xs uppercase text-slate-400">
                            <th class="px-4 py-4">Action</th>
                            <th class="px-4 py-4">Description</th>
                            <th class="px-4 py-4">Administrator</th>
                            <th class="px-4 py-4">Date & Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($activities as $activity)
                            <tr>
                                <td class="px-4 py-5">
                                    <span class="inline-flex rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-700">
                                        {{ $activity->action }}
                                    </span>
                                </td>
                                <td class="px-4 py-5 text-sm text-slate-600">
                                    {{ $activity->description }}
                                </td>
                                <td class="px-4 py-5">
                                    <strong class="block text-sm font-semibold text-slate-800">
                                        {{ $activity->admin?->full_name ?? 'System' }}
                                    </strong>
                                </td>
                                <td class="px-4 py-5 text-sm text-slate-500">
                                    {{ $activity->created_at?->format('M d, Y h:i A') }}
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





