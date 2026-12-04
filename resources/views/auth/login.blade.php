@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="mx-auto max-w-md space-y-6">
    <h1 class="text-3xl font-semibold">Connexion</h1>
    @if (session('status')) <x-alert>{{ session('status') }}</x-alert> @endif
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <x-form.input name="email" label="E-mail" type="email" autocomplete="email" />
        <x-form.input name="password" label="Mot de passe" type="password" autocomplete="current-password" />
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> Se souvenir de moi</label>
        <button class="rounded bg-stone-900 px-4 py-2 text-white">Se connecter</button>
    </form>
    <a class="text-amber-700 underline" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
</div>
@endsection
