@php
    $portalNotifications = auth()->user()->notifications()->latest()->limit(8)->get();
    $unreadNotificationCount = auth()->user()->unreadNotifications()->count();
@endphp

<div x-data="{ open: false }" class="relative">
    <button type="button" @click="open=!open"
        class="relative grid size-11 place-items-center rounded-xl border border-slate-200 bg-white text-slate-600"
        aria-label="Notifications">
        <i data-lucide="bell" class="size-5"></i>
        @if ($unreadNotificationCount > 0)
            <span class="absolute right-1.5 top-1.5 size-2.5 rounded-full bg-rose-500 ring-2 ring-white"></span>
        @endif
    </button>

    <div x-cloak x-show="open" x-transition @click.outside="open=false"
        class="fixed right-4 top-20 z-50 mt-3 w-[min(92vw,380px)] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl sm:absolute sm:right-0 sm:top-auto">
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
            <div>
                <strong class="text-sm">Notifications</strong>
                <p class="text-xs text-slate-400">{{ $unreadNotificationCount }} unread</p>
            </div>
            @if ($unreadNotificationCount)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button class="text-xs font-bold text-brand-600">Mark all read</button>
                </form>
            @endif
        </div>

        <div class="max-h-96 overflow-y-auto">
            @forelse ($portalNotifications as $notification)
                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                    @csrf
                    <button class="flex w-full gap-3 border-b border-slate-100 px-4 py-4 text-left hover:bg-slate-50 {{ $notification->read_at ? '' : 'bg-brand-50/50' }}">
                        <span class="relative mt-0.5 grid size-9 shrink-0 place-items-center rounded-xl bg-slate-100 text-slate-600">
                            <i data-lucide="{{ data_get($notification->data, 'icon', 'bell') }}" class="size-4"></i>
                            @if (! $notification->read_at)
                                <span class="absolute -right-0.5 -top-0.5 size-2.5 rounded-full bg-rose-500 ring-2 ring-white"></span>
                            @endif
                        </span>
                        <span class="min-w-0">
                            <strong class="block text-sm">{{ data_get($notification->data, 'title', 'Update') }}</strong>
                            <span class="mt-1 block text-xs leading-5 text-slate-500">{{ data_get($notification->data, 'message') }}</span>
                            <small class="mt-1 block text-[10px] text-slate-400">{{ $notification->created_at?->diffForHumans() }}</small>
                        </span>
                    </button>
                </form>
            @empty
                <p class="px-5 py-10 text-center text-sm text-slate-400">No notifications yet.</p>
            @endforelse
        </div>
    </div>
</div>
