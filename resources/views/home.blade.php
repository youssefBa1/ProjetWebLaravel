@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <h1 class="text-4xl font-semibold tracking-tight">Bienvenue sur CultPeak</h1>

    <p class="mt-4 max-w-2xl text-lg text-stone-600">
        Découvrez, notez et critiquez des films, des séries TV et des albums musicaux.
    </p>
    <div class="mt-8 flex flex-wrap gap-3">
        <a href="{{ route('media.movie.index') }}" class="rounded bg-stone-900 px-4 py-2 text-white">Films</a>
        <a href="{{ route('media.tv.index') }}" class="rounded border border-stone-300 px-4 py-2 text-stone-700">Séries</a>
        <a href="{{ route('media.album.index') }}" class="rounded border border-stone-300 px-4 py-2 text-stone-700">Albums</a>
        <a href="{{ route('media.search') }}" class="rounded border border-stone-300 px-4 py-2 text-stone-700">Recherche</a>
    </div>
@endsection
