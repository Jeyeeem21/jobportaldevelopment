@props(['openOnLoad' => false])

@php($setupMessage = auth()->user()->jobPostingSetupMessage())

@if ($setupMessage)
    <div class="contents" x-data>
        <a href="{{ route('employer.jobs.create') }}" {{ $attributes }} aria-haspopup="dialog"
            @click.prevent="$refs.setupDialog.showModal()">
            {{ $slot }}
        </a>

        <x-employer.company-setup-dialog :message="$setupMessage"
            :open-on-load="$openOnLoad || (request()->routeIs('employer.dashboard') && session('showJobPostingSetup'))" />
    </div>
@else
    <a href="{{ route('employer.jobs.create') }}" {{ $attributes }}>{{ $slot }}</a>
@endif
