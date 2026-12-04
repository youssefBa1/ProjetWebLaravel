@extends('layouts.app')

@section('title', 'Nouveau mot de passe')

@section('content')
<div class="mx-auto max-w-md space-y-6">
    <h1 class="text-3xl font-semibold">Nouveau mot de passe</h1>
    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-form.input name="email" label="E-mail" type="email" value="{{ $request->email }}" />
        <x-form.input name="password" label="Mot de passe" type="password" autocomplete="new-password" />
        <x-form.input name="password_confirmation" label="Confirmation" type="password" autocomplete="new-password" />
        <button class="rounded bg-stone-900 px-4 py-2 text-white">Réinitialiser</button>
    </form>
</div>
@endsection
