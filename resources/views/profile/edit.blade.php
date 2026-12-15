<x-account-layout title="Mon profil" :breadcrumbs="['Mon profil' => null]">
    <h1 class="font-display text-3xl font-semibold">Mon profil</h1>
    <div class="mt-6 space-y-6">
        <div class="rounded-3xl bg-white p-6 shadow-soft sm:p-8">@include('profile.partials.update-profile-information-form')</div>
        <div class="rounded-3xl bg-white p-6 shadow-soft sm:p-8">@include('profile.partials.update-password-form')</div>
        <div class="rounded-3xl bg-white p-6 shadow-soft sm:p-8">@include('profile.partials.delete-user-form')</div>
    </div>
</x-account-layout>
