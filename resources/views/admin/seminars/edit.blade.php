@extends('layouts.admin')

@section('title', 'Edit Seminar')
@section('page_title', 'Edit Seminar')

@section('content')
<a
    href="{{ route('admin.seminars.show', $seminar) }}"
    class="mb-6 inline-flex items-center gap-2 text-sm font-bold text-slate-500"
>
    <i data-lucide="arrow-left" class="size-4"></i>
    Back to seminar
</a>

<form
    action="{{ route('admin.seminars.update', $seminar) }}"
    method="POST"
    enctype="multipart/form-data"
>
    @csrf
    @method('PUT')

    @include('admin.seminars._form')

    <div class="mt-7 flex justify-end">
        <button class="min-h-13 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-7 text-sm font-extrabold text-white">
            Save Changes
        </button>
    </div>
</form>
@endsection
