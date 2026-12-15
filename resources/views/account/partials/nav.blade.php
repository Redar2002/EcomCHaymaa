@php
    $items = [
        ['dashboard', 'Tableau de bord', 'home'],
        ['account.orders.index', 'Mes commandes', 'box'],
        ['profile.edit', 'Mon profil', 'user'],
    ];
    $user = auth()->user();
@endphp
<div class="hidden items-center gap-3 px-2 pb-6 lg:flex">
    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-sand-200 font-display text-lg font-medium text-camel-700">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
    <div class="min-w-0">
        <p class="truncate font-medium text-ink-900">{{ $user->name }}</p>
        <p class="truncate text-xs text-ink-500">{{ $user->email }}</p>
    </div>
</div>
<nav class="scrollbar-none -mx-5 flex gap-2 overflow-x-auto px-5 lg:mx-0 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:px-0" aria-label="Espace client">
    @foreach ($items as [$route, $label, $icon])
        @php $active = request()->routeIs($route) || ($route === 'account.orders.index' && request()->routeIs('account.orders.*')); @endphp
        <a href="{{ route($route) }}" class="relative flex shrink-0 items-center gap-3 rounded-full px-4 py-2.5 text-sm font-medium transition lg:rounded-xl
                  {{ $active ? 'bg-ink-900 text-white lg:bg-white lg:text-ink-900 lg:shadow-soft' : 'bg-white text-ink-600 ring-1 ring-ink-100 hover:text-ink-900 lg:bg-transparent lg:ring-0 lg:hover:bg-white/70' }}" @if($active) aria-current="page" @endif>
            @if ($active)<span class="absolute left-0 top-1/2 hidden h-5 w-0.5 -translate-y-1/2 rounded-full bg-primary-500 lg:block" aria-hidden="true"></span>@endif
            <x-icon :name="$icon" class="h-[1.125rem] w-[1.125rem]" /> {{ $label }}
        </a>
    @endforeach
    @can('access-admin')
        <a href="{{ route('admin.dashboard') }}" class="flex shrink-0 items-center gap-3 rounded-full bg-white px-4 py-2.5 text-sm font-medium text-ink-600 ring-1 ring-ink-100 transition hover:text-ink-900 lg:rounded-xl lg:bg-transparent lg:ring-0 lg:hover:bg-white/70"><x-icon name="chart" class="h-[1.125rem] w-[1.125rem]" /> Administration</a>
    @endcan
    <form method="POST" action="{{ route('logout') }}" class="shrink-0 lg:mt-4 lg:border-t lg:border-ink-100 lg:pt-4">
        @csrf
        <button class="flex w-full items-center gap-3 rounded-full bg-white px-4 py-2.5 text-sm font-medium text-ink-500 ring-1 ring-ink-100 transition hover:text-red-700 lg:rounded-xl lg:bg-transparent lg:ring-0 lg:hover:bg-white/70"><x-icon name="logout" class="h-[1.125rem] w-[1.125rem]" /> Déconnexion</button>
    </form>
</nav>
