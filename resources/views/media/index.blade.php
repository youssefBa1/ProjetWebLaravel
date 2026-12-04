@extends('layouts.app')

@section('content')
<main class="mx-auto max-w-6xl space-y-6 px-6 py-10">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm text-slate-500">CultPeak</p>
            <h1 class="text-3xl font-bold">{{ $title }}</h1>
        </div>
        <form method="get" action="{{ route('media.search') }}" class="flex gap-2">
            <input name="q" value="{{ $query ?? request('q') }}" placeholder="Rechercher" class="rounded border px-3 py-2">
            <select name="type" class="rounded border px-3 py-2">
                <option value="all" @selected(($type ?? request('type', 'all')) === 'all')>Tout</option>
                <option value="movie" @selected(($type ?? request('type')) === 'movie')>Films</option>
                <option value="tv_show" @selected(($type ?? request('type')) === 'tv_show')>Séries</option>
                <option value="album" @selected(($type ?? request('type')) === 'album')>Albums</option>
            </select>
            <button class="rounded bg-slate-900 px-4 py-2 text-white">Rechercher</button>
        </form>
    </div>

    @if (empty($results))
        <p class="rounded bg-slate-100 p-6 text-slate-600">Aucun résultat ou fournisseur momentanément indisponible.</p>
    @endif

    <div class="grid grid-cols-2 gap-5 md:grid-cols-4">
        @foreach ($results as $item)
            <a href="{{ route('media.show', ['type' => $item['type'], 'externalId' => $item['external_id']]) }}" class="overflow-hidden rounded-lg border bg-white shadow-sm">
                @if ($item['image_url'] ?? null)
                    <img src="{{ $item['image_url'] }}" alt="{{ $item['title'] }}" loading="lazy" class="{{ $item['type'] === 'album' ? 'aspect-square' : 'h-64' }} w-full object-cover" onerror="this.hidden=true;this.nextElementSibling.hidden=false">
                    <div hidden class="flex aspect-square items-center justify-center bg-slate-200 p-4 text-center">Image indisponible</div>
                @else
                    <div class="flex {{ $item['type'] === 'album' ? 'aspect-square' : 'h-64' }} items-center justify-center bg-slate-200 p-4 text-center">Image indisponible</div>
                @endif
                <div class="p-3">
                    <h2 class="font-semibold">{{ $item['title'] }}</h2>
                    @if (! empty($item['artist_names']))
                        <p class="text-sm text-slate-600">{{ implode(', ', $item['artist_names']) }}</p>
                    @endif
                    @if ($item['release_date'] ?? null)
                        <p class="text-sm text-slate-500">{{ $item['release_date'] }}</p>
                    @endif
                </div>
            </a>
        @endforeach
    </div>
</main>
@endsection
