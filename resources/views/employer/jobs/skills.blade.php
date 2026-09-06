@extends('layouts.employer')

@section('title','Job Skills')
@section('page_title','Job Skills')

@section('content')
<div class="mx-auto max-w-6xl" x-data="{rows:@js($job->jobSkills->map(fn($r)=>[
    'skill_id'=>$r->skill_id,'is_required'=>$r->is_required ? 1 : 0,'weight'=>$r->weight,
    'minimum_proficiency'=>$r->minimum_proficiency,'minimum_years_experience'=>$r->minimum_years_experience
])->values())}">
    <div class="rounded-[2rem] bg-gradient-to-br from-navy-950 to-brand-800 p-8 text-white">
        <span class="text-xs font-extrabold uppercase tracking-[.22em] text-cyan-300">Skill Matching</span>
        <h2 class="mt-3 font-display text-3xl font-extrabold">{{ $job->title }}</h2>
    </div>

    <form action="{{ route('employer.jobs.skills.update',$job) }}" method="POST" class="mt-7">
        @csrf @method('PUT')

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex justify-between">
                <h3 class="font-display text-xl font-extrabold">Job Skill Requirements</h3>
                <button type="button" @click="rows.push({skill_id:'',is_required:1,weight:3,minimum_proficiency:'intermediate',minimum_years_experience:''})" class="rounded-xl bg-brand-50 px-4 py-2 text-sm font-bold text-brand-700">+ Add Skill</button>
            </div>

            <div class="mt-6 grid gap-4">
                <template x-for="(row,index) in rows" :key="index">
                    <div class="grid gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 lg:grid-cols-[1.3fr_140px_100px_160px_150px_44px]">
                        <select :name="`skills[${index}][skill_id]`" x-model="row.skill_id" required class="rounded-xl border border-slate-200 bg-white px-3">
                            <option value="">Skill</option>
                            @foreach($skills as $skill)<option value="{{ $skill->id }}">{{ $skill->name }}</option>@endforeach
                        </select>

                        <select :name="`skills[${index}][is_required]`" x-model="row.is_required" class="rounded-xl border border-slate-200 bg-white px-3">
                            <option value="1">Required</option>
                            <option value="0">Preferred</option>
                        </select>

                        <select :name="`skills[${index}][weight]`" x-model="row.weight" class="rounded-xl border border-slate-200 bg-white px-3">
                            @for($i=1;$i<=5;$i++)<option value="{{ $i }}">{{ $i }}</option>@endfor
                        </select>

                        <select :name="`skills[${index}][minimum_proficiency]`" x-model="row.minimum_proficiency" class="rounded-xl border border-slate-200 bg-white px-3">
                            @foreach(['beginner','intermediate','advanced','expert'] as $l)<option value="{{ $l }}">{{ ucfirst($l) }}</option>@endforeach
                        </select>

                        <input type="number" step=".1" min="0" :name="`skills[${index}][minimum_years_experience]`" x-model="row.minimum_years_experience" placeholder="Min years" class="rounded-xl border border-slate-200 bg-white px-3">

                        <button type="button" @click="rows.splice(index,1)" class="grid size-11 place-items-center rounded-xl bg-rose-50 text-rose-600"><i data-lucide="trash-2" class="size-4"></i></button>
                    </div>
                </template>
            </div>
        </section>

        <div class="mt-6 text-right">
            <button class="min-h-13 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-7 text-sm font-extrabold text-white">Save Job Skills</button>
        </div>
    </form>
</div>
@endsection
