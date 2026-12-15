<x-admin-layout title="Messages">
    <x-admin.page-header title="Messages" :subtitle="$unreadCount.' non lu(s)'" />
    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.messages.index', request()->except(['filtre', 'page'])) }}" class="chip {{ request('filtre') !== 'non-lus' ? 'chip-active' : '' }}">Tous</a>
        <a href="{{ route('admin.messages.index', array_merge(request()->except('page'), ['filtre' => 'non-lus'])) }}" class="chip {{ request('filtre') === 'non-lus' ? 'chip-active' : '' }}">Non lus <span class="text-sand-500">{{ $unreadCount }}</span></a>
    </div>
    <form method="GET" class="mb-6 flex gap-2 rounded-3xl bg-white p-4 shadow-soft">
        @if (request('filtre'))<input type="hidden" name="filtre" value="{{ request('filtre') }}">@endif
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Nom, e-mail, sujet, contenu…" class="form-control" aria-label="Rechercher un message">
        <x-button variant="soft" icon="search">Rechercher</x-button>
    </form>
    <div class="overflow-hidden rounded-3xl bg-white shadow-soft">
        <ul class="divide-y divide-sand-200">
            @forelse ($messages as $message)
                <li class="flex items-center gap-4 px-5 py-4 hover:bg-sand-50 {{ $message->isRead() ? '' : 'bg-primary-50/40' }}">
                    <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $message->isRead() ? 'bg-transparent' : 'bg-primary-500' }}" aria-hidden="true"></span>
                    <a href="{{ route('admin.messages.show', $message) }}" class="min-w-0 flex-1">
                        <p class="flex flex-wrap items-center gap-2 text-sm">
                            <span class="{{ $message->isRead() ? 'font-medium' : 'font-bold' }}">{{ $message->name }}</span>
                            <span class="text-sand-500">{{ $message->email }}</span>
                            @unless ($message->isRead())<x-badge color="orange">Nouveau</x-badge>@endunless
                        </p>
                        <p class="truncate text-sm {{ $message->isRead() ? 'text-sand-600' : 'font-semibold text-sand-900' }}">{{ $message->subject }} — <span class="font-normal text-sand-500">{{ \Illuminate\Support\Str::limit($message->message, 90) }}</span></p>
                    </a>
                    <span class="hidden shrink-0 text-xs text-sand-500 sm:block">{{ $message->created_at->diffForHumans() }}</span>
                    <x-confirm-delete :action="route('admin.messages.destroy', $message)" icon-only message="Ce message sera définitivement supprimé." />
                </li>
            @empty
                <li class="px-6 py-12 text-center text-sand-500">Aucun message.</li>
            @endforelse
        </ul>
    </div>
    <div class="mt-6">{{ $messages->links() }}</div>
</x-admin-layout>
