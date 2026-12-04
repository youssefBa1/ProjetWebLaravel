@extends('layouts.app')

@section('content')
<main class="mx-auto max-w-4xl px-6 py-10">
    <a href="{{ url()->previous() }}" class="text-sm text-slate-500">← Retour</a>
    <div class="mt-6 grid gap-8 md:grid-cols-[220px_1fr]">
        <div>
            @if ($media['image_url'] ?? null)
                <img src="{{ $media['image_url'] }}" alt="{{ $media['title'] }}" loading="lazy" class="aspect-square w-full rounded-lg object-cover">
            @else
                <div class="flex h-72 items-center justify-center rounded bg-slate-200 text-center">Image indisponible</div>
            @endif
        </div>
        <div>
            <p class="text-sm uppercase text-slate-500">{{ $media['api_source'] }} · {{ $media['type'] }}</p>
            <h1 class="mt-2 text-3xl font-bold">{{ $media['title'] }}</h1>
            @if (! empty($media['artist_names']))
                <p class="mt-2 text-lg text-slate-600">{{ implode(', ', $media['artist_names']) }}</p>
            @endif
            @if ($media['release_date'] ?? null)
                <p class="mt-2 text-slate-600">Sortie : {{ $media['release_date'] }}</p>
            @endif
            @if ($media['description'] ?? null)
                <p class="mt-6 leading-7">{{ $media['description'] }}</p>
            @endif
            @if (($media['external_rating'] ?? null) !== null)
                <p class="mt-6 text-sm text-slate-600">Note externe : {{ $media['external_rating'] }} ({{ $media['external_vote_count'] }} votes)</p>
            @endif
            @if (! empty($media['genres']))
                <p class="mt-6 text-sm"><span class="font-semibold">Genres :</span> {{ implode(', ', $media['genres']) }}</p>
            @endif
            @if (! empty($media['tags']))
                <p class="mt-2 text-sm"><span class="font-semibold">Tags :</span> {{ implode(', ', $media['tags']) }}</p>
            @endif
            @if (! empty($media['tracks']))
                <div class="mt-6">
                    <h2 class="font-semibold">Titres</h2>
                    <ol class="mt-2 list-decimal space-y-1 pl-5 text-sm">
                        @foreach ($media['tracks'] as $track)
                            <li>{{ $track }}</li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </div>
    </div>
</main>
@endsection
