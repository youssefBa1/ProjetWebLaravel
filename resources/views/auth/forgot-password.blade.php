@extends('layouts.app')

@section('title', 'Mot de passe oublié')

@section('content')
<div class="mx-auto max-w-md space-y-6">
    <h1 class="text-3xl font-semibold">Mot de passe oublié</h1>
    @if (session('status')) <x-alert>{{ session('status') }}</x-alert> @endif
    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <x-form.input name="email" label="E-mail" type="email" autocomplete="email" />
        <button class="cp-button w-full">Envoyer le lien</button>
    </form>
</div>
@endsection
