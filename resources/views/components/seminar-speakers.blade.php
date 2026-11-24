@props(['seminar', 'wide' => false])
<div>
    <div class="flex items-center justify-between gap-3"><h2 class="font-display text-xl font-extrabold">{{ $seminar->speakers->count() === 1 ? 'Speaker' : 'Speakers' }}</h2><span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-700">{{ $seminar->speakers->count() }} {{ $seminar->speakers->count() === 1 ? 'speaker' : 'speakers' }}</span></div>
    <div class="mt-5 grid gap-4 {{ $wide ? 'md:grid-cols-2 xl:grid-cols-3' : '' }}">
        @foreach($seminar->speakers as $speaker)
            <article class="flex min-w-0 items-start gap-4 rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                <span class="grid size-12 shrink-0 place-items-center overflow-hidden rounded-2xl bg-brand-100 text-lg font-extrabold text-brand-700">
                    @if(!empty($speaker['photo']))<img src="{{ asset('storage/'.$speaker['photo']) }}" alt="{{ $speaker['name'] }}" class="h-full w-full object-cover">@else{{ mb_strtoupper(mb_substr($speaker['name'] ?? '', 0, 1)) }}@endif
                </span>
                <div class="min-w-0"><h3 class="break-words text-sm font-extrabold text-slate-900">{{ $speaker['name'] }}</h3>@if(!empty($speaker['title']))<p class="mt-1 break-words text-sm text-brand-600">{{ $speaker['title'] }}</p>@endif @if(!empty($speaker['company']))<p class="mt-1 break-words text-xs leading-5 text-slate-500">{{ $speaker['company'] }}</p>@endif</div>
            </article>
        @endforeach
    </div>
</div>
