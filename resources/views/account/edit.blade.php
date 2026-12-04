@extends('layouts.app')

@section('title', 'Mon compte')

@section('content')
<div class="mx-auto max-w-2xl space-y-8">
    <h1 class="text-3xl font-semibold">Mon compte</h1>
    @if (session('success')) <x-alert>{{ session('success') }}</x-alert> @endif
    <section class="space-y-4 rounded border border-stone-200 bg-white p-6">
        <h2 class="text-xl font-semibold">Informations personnelles</h2>
        <form method="POST" action="{{ route('account.profile.update') }}" class="space-y-4">
            @csrf @method('PUT')
            <x-form.input name="name" label="Nom" value="{{ $user->name }}" />
            <x-form.input name="email" label="E-mail" type="email" value="{{ $user->email }}" />
            <button class="rounded bg-stone-900 px-4 py-2 text-white">Enregistrer</button>
        </form>
    </section>
    <section class="space-y-4 rounded border border-stone-200 bg-white p-6">
        <h2 class="text-xl font-semibold">Changer le mot de passe</h2>
        <form method="POST" action="{{ route('account.password.update') }}" class="space-y-4">
            @csrf @method('PUT')
            <x-form.input name="current_password" label="Mot de passe actuel" type="password" />
            <x-form.input name="password" label="Nouveau mot de passe" type="password" />
            <x-form.input name="password_confirmation" label="Confirmation" type="password" />
            <button class="rounded bg-stone-900 px-4 py-2 text-white">Changer le mot de passe</button>
        </form>
    </section>
</div>
@endsection
