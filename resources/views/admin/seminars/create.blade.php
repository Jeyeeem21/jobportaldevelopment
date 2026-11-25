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

    @include('admin.seminars._save-bar')
</form>
@endsection
