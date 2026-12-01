@props(['name', 'label', 'value' => null, 'type' => 'text', 'options' => null, 'inputId' => null])

@php
    $id = $inputId ?? 'company_'.$name;
    $inputClass = 'mt-2 min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100';
@endphp

<div class="min-w-0">
    <label for="{{ $id }}" class="block text-sm font-bold text-slate-700">{{ $label }}</label>
    @if ($options !== null)
        <select id="{{ $id }}" name="{{ $name }}" {{ $attributes->class([$inputClass]) }}>
            <option value="">Select {{ str($label)->lower() }}</option>
            @foreach ($options as $key => $text)
                <option value="{{ $key }}" @selected((string) $value === (string) $key)>{{ $text }}</option>
            @endforeach
        </select>
    @elseif ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" {{ $attributes->class([$inputClass]) }}>{{ $value }}</textarea>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ $value }}" {{ $attributes->class([$inputClass]) }}>
    @endif
    @error($name)
        <p class="mt-2 text-sm text-rose-700">{{ $message }}</p>
    @enderror
</div>
