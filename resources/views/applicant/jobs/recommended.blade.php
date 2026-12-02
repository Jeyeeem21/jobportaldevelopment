@extends('layouts.applicant')

@section('title','Recommended Jobs')
@section('page_title','Recommended Jobs')

@section('content')
<x-live-search voice placeholder="Search recommended jobs, companies, locations, or skills..." />
<div class="mx-auto max-w-7xl">
    <div class="rounded-[2rem] bg-gradient-to-br from-navy-950 via-[#102d65] to-brand-800 p-8 text-white">
        <span class="text-xs font-extrabold uppercase tracking-[.22em] text-cyan-300">Personalized Opportunities</span>
        <h2 class="mt-3 font-display text-4xl font-extrabold">Recommended Jobs</h2>
        <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">Ranked using your skills, proficiency level, experience, and employer requirements.</p>
    </div>

    <div class="mt-7 grid gap-5">
        @forelse($recommendedJobs as $job)
            @php($m=$job->current_match)
            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <div class="flex flex-wrap gap-2">
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-extrabold text-emerald-700">{{ number_format($m->match_score,0) }}% Match</span>
                            <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-700">{{ $m->match_level }}</span>
                        </div>

                        <h3 class="mt-4 font-display text-2xl font-extrabold">{{ $job->title }}</h3>
                        <p class="mt-2 text-sm font-bold text-brand-600">{{ $job->company?->name }}</p>
                        <p class="mt-2 text-sm text-slate-500">{{ $job->location }} · {{ $job->workSetup?->name }} · {{ $job->jobType?->name }}</p>

                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach($job->jobSkills->take(8) as $js)
                                @php($matched=in_array($js->skill_id,$m->matched_skill_ids ?? [],true))
                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $matched ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $matched ? '✓' : '○' }} {{ $js->skill?->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="lg:text-right">
                        <div class="text-sm text-slate-500">Required skills</div>
                        <div class="mt-1 font-display text-2xl font-extrabold">{{ $m->matched_required_skills }}/{{ $m->total_required_skills }}</div>
                        <a href="{{ route('jobs.show',$job) }}" class="mt-4 inline-flex min-h-12 items-center rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-6 text-sm font-extrabold text-white">View Job</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center">
                Add more skills to get better job recommendations.
            </div>
        @endforelse
    </div>
</div>
<div class="mt-8">{{ $recommendedJobs->links() }}</div>
@endsection
