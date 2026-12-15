@props(['title' => 'Mon compte', 'breadcrumbs' => []])
<x-app-layout :title="$title">
    <div class="container-page py-8 sm:py-12">
        <x-breadcrumbs :items="array_merge(['Mon compte' => route('dashboard')], $breadcrumbs)" />
        <div class="mt-8 grid gap-8 lg:grid-cols-[232px_1fr] lg:gap-12">
            <aside class="min-w-0 lg:sticky lg:top-28 lg:self-start">@include('account.partials.nav')</aside>
            <div class="min-w-0">{{ $slot }}</div>
        </div>
    </div>
</x-app-layout>
