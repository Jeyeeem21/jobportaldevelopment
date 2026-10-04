@extends('layouts.admin')
@section('title', ucfirst($group).' Settings')
@section('page_title', ucfirst($group).' Settings')
@section('content')
<div class="grid gap-7 xl:grid-cols-[minmax(0,1fr)_340px]">
    <form action="{{ route('admin.settings.update', $group) }}" method="POST" enctype="multipart/form-data" class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
        @csrf @method('PUT')
        <h2 class="font-display text-2xl font-extrabold">{{ ucfirst($group) }} Configuration</h2>
        <p class="mt-2 text-sm text-slate-500">Update the settings used by the website. Features awaiting availability are marked below.</p>
        @if($errors->any())<div class="mt-5 rounded-2xl bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>@endif
        <div class="mt-7 grid gap-5">
            @foreach($fields as $field)
                <div>
                    @if(! $field['implemented'])
                        <p class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800"><strong>{{ $field['label'] }}</strong><br>This feature is not available yet.</p>
                        @continue
                    @endif
                    @if($field['type'] === 'boolean')
                        <label class="flex items-start justify-between gap-5 rounded-2xl border border-slate-200 p-4"><span><strong class="block text-sm">{{ $field['label'] }}</strong><small class="text-slate-500">Enable or disable this feature.</small></span><input type="checkbox" name="{{ $field['key'] }}" value="1" @checked(($settings[$field['key']] ?? '0') == '1') class="size-5 rounded text-brand-600"></label>
                    @elseif($field['type'] === 'textarea')
                        <label class="mb-2 block text-sm font-bold">{{ $field['label'] }}</label><textarea name="{{ $field['key'] }}" rows="4" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm">{{ old($field['key'], $settings[$field['key']] ?? '') }}</textarea>
                    @elseif($field['type'] === 'image')
                        <label class="mb-2 block text-sm font-bold">{{ $field['label'] }}</label>@if(!empty($settings[$field['key']]))<img src="{{ asset('storage/'.$settings[$field['key']]) }}" class="mb-3 h-24 max-w-xs rounded-xl object-contain">@endif<input type="file" name="{{ $field['key'] }}" accept="image/*,.ico" class="block w-full rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm">
                    @else
                        <label class="mb-2 block text-sm font-bold">{{ $field['label'] }}</label><input type="{{ $field['type'] === 'integer' ? 'number' : 'text' }}" name="{{ $field['key'] }}" value="{{ old($field['key'], $settings[$field['key']] ?? '') }}" class="min-h-12 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                    @endif
                </div>
            @endforeach
        </div>
        <button class="mt-7 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-6 py-3 text-sm font-extrabold text-white">Save Settings</button>
    </form>
    <aside class="h-fit rounded-3xl bg-gradient-to-br from-navy-950 to-brand-800 p-6 text-white shadow-xl"><i data-lucide="settings-2" class="size-9 text-cyan-300"></i><h2 class="mt-5 font-display text-xl font-extrabold">Connected Settings</h2><p class="mt-3 text-sm leading-7 text-slate-300">Changes are stored in the database and applied globally. Cached setting values are cleared automatically after saving.</p></aside>
</div>
@endsection
