@props(['application'])
@if(auth()->user()
    && ($application->status === 'under_review' || $application->messages()->exists())
    && app(\App\Services\ApplicationConversationService::class)->visibleTo(auth()->user())->whereKey($application->id)->exists())
    <a href="{{ route('messages.show', $application) }}" class="my-5 inline-flex min-h-11 items-center gap-2 rounded-xl border border-brand-200 bg-brand-50 px-5 text-sm font-bold text-brand-700">
        <i data-lucide="messages-square" class="size-4"></i> Application Messages
    </a>
@endif
