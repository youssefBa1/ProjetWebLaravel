@extends('layouts.app')
@section('title', 'Mon compte')
@section('content')
<div class="mx-auto max-w-2xl space-y-8"><div><p class="cp-eyebrow">Paramètres</p><h1 class="mt-2 text-4xl font-black text-white">Mon compte</h1></div>
    <section class="cp-panel space-y-4 p-6"><h2 class="text-xl font-semibold text-white">Informations personnelles</h2><form method="POST" action="{{ route('account.profile.update') }}" class="space-y-4">@csrf @method('PUT')<x-form.input name="name" label="Nom" value="{{ $user->name }}" /><x-form.input name="email" label="E-mail" type="email" value="{{ $user->email }}" /><button class="cp-button">Enregistrer</button></form></section>
    <section class="cp-panel space-y-4 p-6"><h2 class="text-xl font-semibold text-white">Changer le mot de passe</h2><form method="POST" action="{{ route('account.password.update') }}" class="space-y-4">@csrf @method('PUT')<x-form.input name="current_password" label="Mot de passe actuel" type="password" /><x-form.input name="password" label="Nouveau mot de passe" type="password" /><x-form.input name="password_confirmation" label="Confirmation" type="password" /><button class="cp-button">Changer le mot de passe</button></form></section>
</div>
@endsection
