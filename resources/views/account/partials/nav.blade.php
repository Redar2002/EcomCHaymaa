@php
    $items = [
        ['dashboard', 'Tableau de bord', 'home'],
        ['account.orders.index', 'Mes commandes', 'box'],
        ['profile.edit', 'Mon profil', 'user'],
    ];
@endphp
<nav class="flex gap-2 overflow-x-auto rounded-3xl bg-white p-2 shadow-soft lg:flex-col" aria-label="Espace client">
    @foreach ($items as [$route, $label, $icon])
        @php $active = request()->routeIs($route) || ($route === 'account.orders.index' && request()->routeIs('account.orders.*')); @endphp
        <a href="{{ route($route) }}" class="flex shrink-0 items-center gap-3 rounded-2xl px-4 py-2.5 text-sm font-medium transition {{ $active ? 'bg-primary-50 text-primary-700' : 'hover:bg-sand-100' }}" @if($active) aria-current="page" @endif>
            <x-icon :name="$icon" class="h-5 w-5" /> {{ $label }}
        </a>
    @endforeach
    @can('access-admin')
        <a href="{{ route('admin.dashboard') }}" class="flex shrink-0 items-center gap-3 rounded-2xl px-4 py-2.5 text-sm font-medium hover:bg-sand-100"><x-icon name="chart" class="h-5 w-5" /> Administration</a>
    @endcan
    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
        @csrf
        <button class="flex w-full items-center gap-3 rounded-2xl px-4 py-2.5 text-sm font-medium text-sand-600 hover:bg-sand-100"><x-icon name="logout" class="h-5 w-5" /> Déconnexion</button>
    </form>
</nav>
