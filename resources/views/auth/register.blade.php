@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="mx-auto max-w-md space-y-6">
    <h1 class="text-3xl font-semibold">Créer un compte</h1>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <x-form.input name="name" label="Nom" autocomplete="name" />
        <x-form.input name="email" label="E-mail" type="email" autocomplete="email" />
        <x-form.input name="password" label="Mot de passe" type="password" autocomplete="new-password" />
        <x-form.input name="password_confirmation" label="Confirmation" type="password" autocomplete="new-password" />
        <button class="cp-button w-full">Créer mon compte</button>
    </form>
</div>
@endsection
