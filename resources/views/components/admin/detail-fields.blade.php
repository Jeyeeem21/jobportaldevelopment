@props(['fields', 'humanize' => false])

<dl class="grid gap-x-5 gap-y-4 text-sm sm:grid-cols-2">
    @foreach ($fields as $label => $value)
        <div class="min-w-0">
            <dt class="text-slate-500">{{ $label }}</dt>
            <dd class="mt-1 break-words font-semibold text-slate-900">{{ filled($value) ? ($humanize ? str_replace('_', ' ', (string) $value) : $value) : 'Not provided' }}</dd>
        </div>
    @endforeach
</dl>
