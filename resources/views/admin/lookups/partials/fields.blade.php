@foreach ($fields as $field)
    @if ($field['type'] === 'textarea')
        <div>
            <label class="mb-2 block text-sm font-bold text-slate-700">
                {{ $field['label'] }}
            </label>

            <textarea
                name="{{ $field['name'] }}"
                rows="4"
                @if ($mode === 'edit')
                    x-text="editItem.{{ $field['name'] }} || ''"
                @endif
                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
            >{{ $mode === 'create' ? old($field['name']) : '' }}</textarea>
        </div>

    @elseif ($field['type'] === 'education_level')
        <div>
            <label class="mb-2 block text-sm font-bold text-slate-700">
                {{ $field['label'] }}
            </label>

            <select
                name="{{ $field['name'] }}"
                @if ($mode === 'edit')
                    x-model="editItem.{{ $field['name'] }}"
                @endif
                class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
            >
                <option value="">Select education level</option>

                @foreach ($educationLevels as $educationLevel)
                    <option
                        value="{{ $educationLevel->id }}"
                        @selected(
                            $mode === 'create' &&
                            (string) old($field['name']) === (string) $educationLevel->id
                        )
                    >
                        {{ $educationLevel->name }}
                    </option>
                @endforeach
            </select>
        </div>

    @elseif ($field['type'] === 'checkbox')
        <label class="flex cursor-pointer items-start justify-between gap-5 rounded-2xl border border-slate-200 p-4">
            <span>
                <strong class="block text-sm">
                    {{ $field['label'] }}
                </strong>

                <small class="mt-1 block text-slate-500">
                    Show this option in forms and filters.
                </small>
            </span>

            @if ($mode === 'create')
                <input
                    type="checkbox"
                    name="{{ $field['name'] }}"
                    value="1"
                    @checked(old($field['name'], true))
                    class="mt-1 size-5 rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                >
            @else
                <input
                    type="checkbox"
                    name="{{ $field['name'] }}"
                    value="1"
                    :checked="Boolean(editItem.{{ $field['name'] }})"
                    class="mt-1 size-5 rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                >
            @endif
        </label>

    @else
        <div>
            <label class="mb-2 block text-sm font-bold text-slate-700">
                {{ $field['label'] }}

                @if ($field['required'])
                    <span class="text-rose-500">*</span>
                @endif
            </label>

            <input
                name="{{ $field['name'] }}"
                type="{{ $field['type'] }}"
                min="{{ $field['type'] === 'number' ? 0 : null }}"
                @if ($mode === 'create')
                    value="{{ old($field['name']) }}"
                @else
                    :value="editItem.{{ $field['name'] }} ?? ''"
                @endif
                @required($field['required'])
                class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
            >
        </div>
    @endif
@endforeach
