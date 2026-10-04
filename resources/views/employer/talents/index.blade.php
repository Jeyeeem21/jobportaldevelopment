@extends('layouts.employer')

@section('title', 'Talent Search')
@section('page_title', 'Talent Search')

@section('content')
<div>
    <p class="text-xs font-extrabold uppercase tracking-[.2em] text-brand-600">Talent Directory</p>
    <h1 class="mt-2 font-display text-3xl font-extrabold text-slate-950">Find applicants</h1>
    <p class="mt-2 text-sm text-slate-500">
        Search applicants by name, headline, or visible skills. Results update automatically while you type.
    </p>
</div>

<section class="mt-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <div class="overflow-x-auto">
        <div data-datatable-wrapper class="overflow-x-auto">
            <table data-local-datatable class="min-w-full">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs uppercase text-slate-400">
                        <th class="px-4 py-4">Applicant</th>
                        <th class="px-4 py-4">Headline</th>
                        <th class="px-4 py-4">Skills</th>
                        <th class="px-4 py-4">Location</th>
                        <th class="px-4 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($applicants as $applicant)
                        @php($profile = $applicant->applicantProfile)
                        <tr>
                            <td class="px-4 py-5">
                                <strong class="block text-sm text-slate-900">{{ $applicant->full_name }}</strong>
                                <small class="text-xs text-slate-500">{{ $applicant->email }}</small>
                            </td>
                            <td class="px-4 py-5 text-sm text-slate-600">
                                {{ $profile?->headline ?: 'Applicant' }}
                            </td>
                            <td class="px-4 py-5">
                                @if ($profile?->skills_public && $applicant->applicantSkills->isNotEmpty())
                                    <div class="flex max-w-md flex-wrap gap-1.5">
                                        @foreach ($applicant->applicantSkills->take(10) as $item)
                                            <span class="rounded-full bg-cyan-50 px-2.5 py-1 text-xs font-bold text-cyan-700">
                                                {{ $item->skill?->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-xs font-semibold text-slate-400">Skills private</span>
                                @endif
                            </td>
                            <td class="px-4 py-5 text-sm text-slate-500">
                                {{ collect([$profile?->city?->name, $profile?->country?->name])->filter()->implode(', ') ?: '—' }}
                            </td>
                            <td class="px-4 py-5 text-right">
                                <a href="{{ route('employer.talents.show', $applicant) }}"
                                    class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-bold">
                                    View Profile
                                </a>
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
