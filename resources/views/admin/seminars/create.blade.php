@extends('layouts.admin')

@section('title', 'Create Seminar')
@section('page_title', 'Create Seminar')

@section('content')
<a
    href="{{ route('admin.seminars.index') }}"
    class="mb-6 inline-flex items-center gap-2 text-sm font-bold text-slate-500"
>
    <i data-lucide="arrow-left" class="size-4"></i>
    Back to seminars
</a>

<form
    action="{{ route('admin.seminars.store') }}"
    method="POST"
    enctype="multipart/form-data"
>
    @csrf

    @include('admin.seminars._form')

    <div class="mt-7 flex justify-end">
        <button class="min-h-13 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-7 text-sm font-extrabold text-white">
            Create Seminar
        </button>
    </div>
</form>
@endsection
