@extends($layout)
@section('title', 'Application Conversation')
@section('page_title', 'Messages')
@section('content')
    <a href="{{ route('messages.index') }}" class="mb-5 inline-flex text-sm font-bold text-brand-600">← Back to messages</a>
    <section class="mx-auto max-w-4xl rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 p-5 sm:p-7">
            <h2 class="font-display text-2xl font-extrabold">{{ $application->job?->title ?? 'Unavailable job' }}</h2>
            <p class="mt-2 break-words text-sm text-slate-500">{{ $application->applicant?->full_name ?? 'Former applicant' }} · {{ $application->job?->company?->name ?? 'Unavailable company' }}</p>
            <p class="mt-2 text-xs font-semibold text-brand-600">{{ $application->application_no }} · {{ ucwords(str_replace('_', ' ', $application->status)) }}</p>
            <p class="mt-3 text-xs leading-5 text-slate-500">Visible to this applicant, this company's hiring team, and administrators.</p>
        </div>
        <div class="space-y-5 p-5 sm:p-7" aria-label="Conversation history">
            @forelse($messages->getCollection()->reverse() as $message)
                @php($ownMessage = $message->sender_id === auth()->id())
                <article class="max-w-[95%] rounded-2xl p-4 sm:max-w-[85%] {{ $ownMessage ? 'ml-auto bg-brand-50' : 'mr-auto bg-slate-100' }}">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <strong class="text-slate-700">{{ $message->sender?->full_name ?? 'Former user' }} · {{ ucfirst($message->sender?->role ?? 'participant') }}</strong>
                        <time class="text-slate-400" datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('M d, Y h:i A') }}</time>
                    </div>
                    <p class="mt-2 whitespace-pre-wrap break-words text-sm leading-7 text-slate-700">{{ $message->body }}</p>
                </article>
            @empty
                <p class="py-5 text-center text-sm text-slate-400">No messages yet.</p>
            @endforelse
            {{ $messages->links() }}
        </div>
        <div class="border-t border-slate-100 p-5 sm:p-7">
            @if($application->status === 'under_review')
                <form action="{{ route('messages.store', $application) }}" method="POST" x-data="{ sending: false }" @submit="sending = true">
                    @csrf
                    <label for="message_body" class="mb-2 block text-sm font-bold">Your Message</label>
                    <textarea id="message_body" name="body" rows="4" required maxlength="5000" placeholder="Write a message..." class="w-full rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm focus:border-brand-500">{{ old('body') }}</textarea>
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                        <small class="text-slate-400">Up to 5,000 characters. Refresh to see new replies.</small>
                        <button type="submit" :disabled="sending" class="min-h-11 rounded-xl bg-brand-600 px-6 text-sm font-bold text-white disabled:opacity-50" x-text="sending ? 'Sending…' : 'Send Message'">Send Message</button>
                    </div>
                </form>
            @else
                <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">This conversation is read-only. New messages can be sent while the application is under review.</p>
            @endif
        </div>
    </section>
@endsection
