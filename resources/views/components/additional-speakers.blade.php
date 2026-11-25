@props(['seminar'])
@if($seminar->additional_speakers)
    <div class="mt-6 space-y-5 border-t border-slate-100 pt-5">
        <h3 class="text-sm font-bold">Additional Speakers</h3>
        @foreach($seminar->additional_speakers as $speaker)
            <div class="min-w-0 break-words"><strong>{{ $speaker['name'] }}</strong><p class="mt-1 text-sm text-slate-500">{{ $speaker['title'] ?? '' }}</p><p class="text-sm text-slate-500">{{ $speaker['company'] ?? '' }}</p></div>
        @endforeach
    </div>
@endif
