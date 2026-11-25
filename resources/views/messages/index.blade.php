@extends($layout)
@section('title', 'Messages')
@section('page_title', 'Messages')
@section('content')
    <div class="mb-6">
        <h2 class="font-display text-3xl font-extrabold">Application Messages</h2>
        <p class="mt-2 text-sm leading-6 text-slate-500">Talk with the applicant, hiring team, and administrators while an application is under review. Previous conversations remain available to read.</p>
    </div>
    <x-live-search placeholder="Search by job, applicant, or application number..." />
    <div class="space-y-4">
        @forelse($applications as $application)
            <a href="{{ route('messages.show', $application) }}" class="block rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-brand-300">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h3 class="break-words text-lg font-extrabold">{{ $application->job?->title ?? 'Unavailable job' }}</h3>
                        <p class="mt-1 break-words text-sm text-slate-500">{{ $application->applicant?->full_name ?? 'Former applicant' }} · {{ $application->job?->company?->name ?? 'Unavailable company' }}</p>
                    </div>
                    @if($application->unread_messages_count)
                        <span class="shrink-0 rounded-full bg-brand-600 px-3 py-1 text-xs font-bold text-white">{{ $application->unread_messages_count }} unread</span>
                    @endif
                </div>
                <p class="mt-3 truncate text-sm text-slate-600">{{ $application->latestMessage?->body ?? 'No messages yet. Start the conversation.' }}</p>
                <div class="mt-3 flex flex-wrap justify-between gap-2 text-xs text-slate-400">
                    <span>{{ $application->application_no }} · {{ ucwords(str_replace('_', ' ', $application->status)) }}</span>
                    <span>{{ $application->latestMessage?->created_at?->diffForHumans() }}</span>
                </div>
            </a>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">No conversations found. Messaging becomes available when an application is under review.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $applications->links() }}</div>
@endsection
