@extends('layouts.admin')

@section('title', $config['title'])
@section('page_title', $config['title'])

@section('content')
<div
    x-data="{
        createOpen: false,
        editOpen: false,
        editAction: '',
        editItem: {},
        openEdit(item, action) {
            this.editItem = item;
            this.editAction = action;
            this.editOpen = true;
        }
    }"
>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-brand-600">
                Lookup Settings
            </span>

            <h2 class="mt-2 font-display text-3xl font-extrabold">
                {{ $config['title'] }}
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Manage options displayed in employer, applicant, search, and admin forms.
            </p>
        </div>

        <button
            type="button"
            @click="createOpen = true"
            class="inline-flex min-h-12 items-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-5 text-sm font-extrabold text-white shadow-lg"
        >
            <i data-lucide="plus" class="size-4"></i>
            Add {{ $config['singular'] }}
        </button>
    </div>

    <section class="mt-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="GET" class="grid gap-3 md:grid-cols-[minmax(0,1fr)_200px_auto]">
            <label class="flex min-h-12 items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4">
                <i data-lucide="search" class="size-4 text-slate-400"></i>

                <input
                    name="keyword"
                    value="{{ request('keyword') }}"
                    placeholder="Search {{ strtolower($config['title']) }}"
                    class="w-full bg-transparent text-sm outline-none"
                >
            </label>

            <select
                name="status"
                class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm"
            >
                <option value="">All statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>

            <button class="min-h-12 rounded-xl bg-navy-950 px-5 text-sm font-bold text-white">
                Filter
            </button>
        </form>

        @if ($type === 'educations')
            <form method="GET" class="mt-3">
                <input type="hidden" name="keyword" value="{{ request('keyword') }}">
                <input type="hidden" name="status" value="{{ request('status') }}">

                <select
                    name="education_level_id"
                    onchange="this.form.submit()"
                    class="min-h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm md:w-72"
                >
                    <option value="">All education levels</option>

                    
<div data-datatable-wrapper class="overflow-x-auto rounded-2xl border border-slate-200 bg-white">
    <table data-local-datatable class="min-w-full">
        <thead>
            <tr class="border-b border-slate-200 text-left text-xs uppercase text-slate-400">
                <th class="px-4 py-4">Lookups</th>
                <th class="px-4 py-4 text-right">Details / Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($educationLevels as $educationLevel)
                <tr>
                    <td class="px-4 py-5 align-top">
                        <div class="text-sm font-semibold text-slate-900">
                            {'{'} $educationLevel->title ?? $educationLevel->name ?? $educationLevel->full_name ?? $educationLevel->reference_no ?? 'Record' {'}'}
                        </div>
                    </td>
                    <td class="px-4 py-5 align-top">

                        <option
                            value="{{ $educationLevel->id }}"
                            @selected((string) request('education_level_id') === (string) $educationLevel->id)
                        >
                            {{ $educationLevel->name }}
                        </option>
                    
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

                </select>
            </form>
        @endif
    </section>

    @if ($items->isNotEmpty())
        <div class="mt-6 grid gap-4">
            @foreach ($items as $item)
                @php
                    $itemPayload = collect($fields)
                        ->mapWithKeys(fn ($field) => [
                            $field['name'] => $item->{$field['name']} ?? null
                        ])
                        ->put('id', $item->id);
                @endphp

                <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-col gap-5 lg:flex-row lg:items-center">
                        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-700">
                            <i data-lucide="{{ $config['icon'] }}" class="size-5"></i>
                        </span>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-display text-lg font-extrabold">
                                    {{ $item->name }}
                                </h3>

                                @if (isset($item->is_active))
                                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $item->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $item->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                @endif
                            </div>

                            @if ($type === 'educations' && $item->educationLevel)
                                <p class="mt-1 text-sm font-semibold text-brand-600">
                                    {{ $item->educationLevel->name }}
                                </p>
                            @endif

                            @if (! empty($item->description))
                                <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-500">
                                    {{ $item->description }}
                                </p>
                            @endif

                            <div class="mt-3 flex flex-wrap gap-4 text-xs text-slate-400">
                                @if (isset($item->slug))
                                    <span>Slug: {{ $item->slug }}</span>
                                @endif

                                @if (isset($item->sort_order))
                                    <span>Order: {{ $item->sort_order }}</span>
                                @endif

                                @if (isset($item->minimum_years))
                                    <span>
                                        Experience:
                                        {{ $item->minimum_years ?? 0 }}
                                        –
                                        {{ $item->maximum_years ?? 'No maximum' }}
                                        years
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <button
                                type="button"
                                @click='openEdit(
                                    @json($itemPayload),
                                    @json(route("admin.lookups.update", [$type, $item->id]))
                                )'
                                class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-slate-200 px-4 text-sm font-bold text-slate-600 hover:border-brand-300 hover:text-brand-600"
                            >
                                <i data-lucide="pencil" class="size-4"></i>
                                Edit
                            </button>

                            <form
                                action="{{ route('admin.lookups.destroy', [$type, $item->id]) }}"
                                method="POST"
                                onsubmit="return confirm('Delete this {{ strtolower($config['singular']) }}?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button class="grid size-11 place-items-center rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100">
                                    <i data-lucide="trash-2" class="size-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            
        </div>
    @else
        <div class="mt-7 rounded-3xl border border-dashed border-slate-300 bg-white p-16 text-center">
            <i data-lucide="{{ $config['icon'] }}" class="mx-auto size-12 text-brand-500"></i>

            <h3 class="mt-5 font-display text-2xl font-extrabold">
                No {{ strtolower($config['title']) }} found
            </h3>

            <p class="mt-2 text-sm text-slate-500">
                Add the first option using the button above.
            </p>
        </div>
    @endif

    {{-- Create modal --}}
    <div
        x-cloak
        x-show="createOpen"
        x-transition.opacity
        class="fixed inset-0 z-[80] grid place-items-center overflow-y-auto bg-slate-950/70 p-5 backdrop-blur-sm"
    >
        <div
            @click.outside="createOpen = false"
            class="w-full max-w-2xl rounded-[2rem] bg-white p-6 shadow-2xl sm:p-8"
        >
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-2xl font-extrabold">
                        Add {{ $config['singular'] }}
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Create a new selectable option.
                    </p>
                </div>

                <button type="button" @click="createOpen = false">
                    <i data-lucide="x" class="size-5 text-slate-400"></i>
                </button>
            </div>

            <form
                action="{{ route('admin.lookups.store', $type) }}"
                method="POST"
                class="mt-7 grid gap-5"
            >
                @csrf

                @include('admin.lookups.partials.fields', [
                    'mode' => 'create',
                    'fields' => $fields,
                    'educationLevels' => $educationLevels,
                ])

                <div class="flex justify-end gap-3">
                    <button
                        type="button"
                        @click="createOpen = false"
                        class="min-h-12 rounded-xl border border-slate-200 px-5 text-sm font-bold text-slate-600"
                    >
                        Cancel
                    </button>

                    <button class="min-h-12 rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-6 text-sm font-extrabold text-white">
                        Save {{ $config['singular'] }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit modal --}}
    <div
        x-cloak
        x-show="editOpen"
        x-transition.opacity
        class="fixed inset-0 z-[80] grid place-items-center overflow-y-auto bg-slate-950/70 p-5 backdrop-blur-sm"
    >
        <div
            @click.outside="editOpen = false"
            class="w-full max-w-2xl rounded-[2rem] bg-white p-6 shadow-2xl sm:p-8"
        >
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-2xl font-extrabold">
                        Edit {{ $config['singular'] }}
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Update the selected option.
                    </p>
                </div>

                <button type="button" @click="editOpen = false">
                    <i data-lucide="x" class="size-5 text-slate-400"></i>
                </button>
            </div>

            <form
                :action="editAction"
                method="POST"
                class="mt-7 grid gap-5"
            >
                @csrf
                @method('PUT')

                @include('admin.lookups.partials.fields', [
                    'mode' => 'edit',
                    'fields' => $fields,
                    'educationLevels' => $educationLevels,
                ])

                <div class="flex justify-end gap-3">
                    <button
                        type="button"
                        @click="editOpen = false"
                        class="min-h-12 rounded-xl border border-slate-200 px-5 text-sm font-bold text-slate-600"
                    >
                        Cancel
                    </button>

                    <button class="min-h-12 rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-6 text-sm font-extrabold text-white">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
