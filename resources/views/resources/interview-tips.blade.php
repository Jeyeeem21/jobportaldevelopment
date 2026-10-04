@extends('layouts.public')

@section('title', 'Interview Tips — '.($siteSettings['name'] ?? 'JobPortal'))
@section('meta_description', 'Prepare for job interviews with practical tips and sample questions.')

@section('content')
<x-resource-hero
    eyebrow="Interview Preparation"
    title="Show employers the value you can bring to their team."
    description="Prepare before the meeting, communicate confidently during the interview, and follow up professionally afterward."
    icon="messages-square"
/>

<section class="py-16">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-3">
            @foreach ($stages as $stage)
                <article class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                    <span class="grid size-14 place-items-center rounded-2xl bg-gradient-to-br from-brand-600 to-fuchsia-600 text-white shadow-lg shadow-brand-900/20">
                        <i data-lucide="{{ $stage['icon'] }}" class="size-7"></i>
                    </span>

                    <h2 class="mt-6 font-display text-2xl font-extrabold">
                        {{ $stage['title'] }}
                    </h2>

                    <p class="mt-3 text-sm leading-7 text-slate-500">
                        {{ $stage['description'] }}
                    </p>

                    <ul class="mt-6 grid gap-4">
                        @foreach ($stage['tips'] as $tip)
                            <li class="flex items-start gap-3 text-sm leading-7 text-slate-600">
                                <i data-lucide="circle-check" class="mt-1 size-5 shrink-0 text-emerald-500"></i>
                                <span>{{ $tip }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="border-y border-slate-200 bg-white py-20">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-brand-600">
                Practice Questions
            </span>

            <h2 class="mt-3 font-display text-4xl font-extrabold">
                Common interview questions
            </h2>

            <p class="mt-4 text-sm leading-7 text-slate-500">
                Do not memorize exact scripts. Prepare key points and examples so your answers remain clear and natural.
            </p>
        </div>

        <div
            x-data="{ active: 0 }"
            class="mx-auto mt-10 max-w-4xl space-y-3"
        >
            @foreach ($questions as $question)
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                    <button
                        type="button"
                        @click="active = active === {{ $loop->index }} ? null : {{ $loop->index }}"
                        class="flex w-full items-center justify-between gap-4 px-5 py-5 text-left"
                    >
                        <span class="font-display text-base font-extrabold text-slate-900 sm:text-lg">
                            {{ $question['question'] }}
                        </span>

                        <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-white text-brand-600 shadow-sm">
                            <i
                                data-lucide="chevron-down"
                                class="size-5 transition"
                                :class="active === {{ $loop->index }} ? 'rotate-180' : ''"
                            ></i>
                        </span>
                    </button>

                    <div
                        x-cloak
                        x-show="active === {{ $loop->index }}"
                        x-collapse
                        class="border-t border-slate-200 bg-white px-5 py-5"
                    >
                        <p class="text-sm leading-7 text-slate-600">
                            {{ $question['answer'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="py-20">
    <div class="mx-auto grid max-w-7xl gap-6 px-5 lg:grid-cols-2 lg:px-8">
        <article class="rounded-3xl bg-gradient-to-br from-navy-950 to-brand-800 p-8 text-white shadow-xl">
            <span class="grid size-14 place-items-center rounded-2xl bg-white/10 text-cyan-300">
                <i data-lucide="list-checks" class="size-7"></i>
            </span>

            <h2 class="mt-6 font-display text-3xl font-extrabold">
                Prepare examples, not only statements.
            </h2>

            <p class="mt-4 text-sm leading-7 text-slate-300">
                Employers understand your abilities better when you explain a real situation, what you needed to accomplish, the action you took, and the result.
            </p>

            <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ([
                    ['S', 'Situation'],
                    ['T', 'Task'],
                    ['A', 'Action'],
                    ['R', 'Result'],
                ] as $item)
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 text-center">
                        <strong class="block font-display text-2xl text-cyan-300">{{ $item[0] }}</strong>
                        <small class="mt-1 block text-xs text-slate-300">{{ $item[1] }}</small>
                    </div>
                @endforeach
            </div>
        </article>

        <article class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
            <span class="grid size-14 place-items-center rounded-2xl bg-amber-50 text-amber-600">
                <i data-lucide="help-circle" class="size-7"></i>
            </span>

            <h2 class="mt-6 font-display text-3xl font-extrabold">
                Questions you can ask the employer
            </h2>

            <ul class="mt-6 grid gap-4">
                @foreach ([
                    'What would success look like during the first three months?',
                    'What are the biggest priorities for the person joining this role?',
                    'How does the team usually collaborate and communicate?',
                    'What learning and growth opportunities are available?',
                    'What are the next steps in the hiring process?',
                ] as $question)
                    <li class="flex items-start gap-3 text-sm leading-7 text-slate-600">
                        <i data-lucide="message-circle-question" class="mt-1 size-5 shrink-0 text-brand-600"></i>
                        <span>{{ $question }}</span>
                    </li>
                @endforeach
            </ul>
        </article>
    </div>
</section>

<section class="bg-gradient-to-r from-brand-700 via-brand-600 to-fuchsia-600 py-14 text-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-6 px-5 lg:flex-row lg:items-center lg:justify-between lg:px-8">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-fuchsia-200">
                Ready to Apply?
            </span>

            <h2 class="mt-3 font-display text-3xl font-extrabold">
                Discover your next opportunity.
            </h2>

            <p class="mt-2 text-sm text-white/80">
                Explore available jobs and start preparing for your next interview.
            </p>
        </div>

        <a
            href="{{ route('jobs.index') }}"
            class="inline-flex min-h-14 items-center justify-center gap-2 rounded-2xl bg-navy-950 px-7 text-sm font-extrabold text-white shadow-xl"
        >
            Browse Jobs
            <i data-lucide="arrow-right" class="size-5"></i>
        </a>
    </div>
</section>
@endsection
