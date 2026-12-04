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
    <section class="mt-10 space-y-5">
        <div>
            <h2 class="text-2xl font-semibold">Évaluations CultPeak</h2>
            <p class="text-slate-600">
                @if ($reviewCount)
                    {{ number_format($communityRating, 1, ',', ' ') }}/5 · {{ $reviewCount }} avis
                @else
                    Aucun avis pour le moment.
                @endif
            </p>
        </div>

        @auth
            @if (! $userReview)
                <form method="POST" action="{{ route('reviews.store', ['type' => $media['type'], 'externalId' => $media['external_id']]) }}" class="space-y-3 rounded border bg-white p-4">
                    @csrf
                    <h3 class="font-semibold">Votre évaluation</h3>
                    <select name="rating" required class="rounded border px-3 py-2">
                        <option value="">Note</option>
                        @for ($rating = 1; $rating <= 5; $rating++)
                            <option value="{{ $rating }}" @selected(old('rating') == $rating)>{{ $rating }}/5</option>
                        @endfor
                    </select>
                    <textarea name="content" rows="3" maxlength="5000" placeholder="Votre avis (facultatif)" class="block w-full rounded border px-3 py-2">{{ old('content') }}</textarea>
                    <button class="rounded bg-slate-900 px-4 py-2 text-white">Publier</button>
                </form>
            @else
                <form method="POST" action="{{ route('reviews.update', $userReview) }}" class="space-y-3 rounded border bg-white p-4">
                    @csrf @method('PATCH')
                    <h3 class="font-semibold">Modifier votre évaluation</h3>
                    <select name="rating" required class="rounded border px-3 py-2">
                        @for ($rating = 1; $rating <= 5; $rating++)
                            <option value="{{ $rating }}" @selected($userReview->rating === $rating)>{{ $rating }}/5</option>
                        @endfor
                    </select>
                    <textarea name="content" rows="3" maxlength="5000" class="block w-full rounded border px-3 py-2">{{ $userReview->content }}</textarea>
                    <button class="rounded bg-slate-900 px-4 py-2 text-white">Enregistrer</button>
                </form>
            @endif
        @else
            <p><a class="text-amber-700 underline" href="{{ route('login') }}">Connectez-vous</a> pour publier une évaluation.</p>
        @endauth

        <div class="space-y-4">
            @foreach ($reviews as $review)
                <article class="rounded border bg-white p-4">
                    <div class="flex items-center justify-between gap-4">
                        <p class="font-semibold">{{ $review->user->name }} · {{ $review->rating }}/5</p>
                        <p class="text-sm text-slate-500">{{ $review->created_at->format('d/m/Y') }}</p>
                    </div>
                    @if ($review->content)<p class="mt-2">{{ $review->content }}</p>@endif
                    <div class="mt-3 flex flex-wrap gap-3 text-sm">
                        @auth
                            @if (auth()->id() !== $review->user_id)
                                @if ($review->likes->contains(auth()->id()))
                                    <form method="POST" action="{{ route('reviews.likes.destroy', $review) }}">@csrf @method('DELETE')<button>Ne plus aimer ({{ $review->likes_count }})</button></form>
                                @else
                                    <form method="POST" action="{{ route('reviews.likes.store', $review) }}">@csrf<button>Aimer ({{ $review->likes_count }})</button></form>
                                @endif
                                <form method="POST" action="{{ route('reviews.reports.store', $review) }}" class="flex gap-2">@csrf<input name="reason" required maxlength="255" placeholder="Motif du signalement" class="rounded border px-2 py-1"><button class="text-red-700">Signaler</button></form>
                            @endif
                        @else
                            <span>{{ $review->likes_count }} appréciation(s)</span>
                        @endauth
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</main>
@endsection
