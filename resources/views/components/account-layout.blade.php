@props(['title' => 'Mon compte', 'breadcrumbs' => []])
<x-app-layout :title="$title">
    <div class="container-page py-8">
        <x-breadcrumbs :items="array_merge(['Mon compte' => route('dashboard')], $breadcrumbs)" />
        <div class="mt-6 grid gap-8 lg:grid-cols-[240px_1fr]">
            <aside>@include('account.partials.nav')</aside>
            <div class="min-w-0">{{ $slot }}</div>
        </div>
    </div>
</x-app-layout>
