@props(['name' => 'q', 'placeholder' => 'Search...', 'value' => null, 'voice' => false])
<form method="GET" action="{{ request()->url() }}" data-live-search-form class="mb-6">
    @foreach (request()->except([$name, 'page']) as $key => $currentValue)
        @if (is_array($currentValue))
            @foreach ($currentValue as $item)
                <input type="hidden" name="{{ $key }}[]" value="{{ $item }}">
            @endforeach
        @elseif (filled($currentValue))
            <input type="hidden" name="{{ $key }}" value="{{ $currentValue }}">
        @endif
    @endforeach
    <div class="flex items-center gap-2" @if ($voice) data-voice-job-search @endif>
    <div class="relative grow">
        <i data-lucide="search" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-400"></i>
        <input type="search" name="{{ $name }}" value="{{ $value ?? request($name) }}" data-live-search
               autocomplete="off" placeholder="{{ $placeholder }}" @if ($voice) data-speech-input @endif
               class="min-h-12 w-full rounded-2xl border border-slate-200 bg-white pl-12 pr-24 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
        @if (request()->filled($name))
            <a href="{{ request()->url() }}" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg px-3 py-1.5 text-xs font-bold text-slate-500 hover:bg-slate-100">Clear</a>
        @endif
    </div>
    @if ($voice)
        <x-job-search-mic />
    @endif
    </div>
</form>
