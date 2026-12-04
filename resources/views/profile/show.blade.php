@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')
<div class="space-y-6">
    <div><h1 class="text-3xl font-semibold">Profil de {{ $user->name }}</h1><p class="text-stone-600">Mes évaluations et avis</p></div>
    @forelse ($reviews as $review)
        <article class="rounded border bg-white p-4">
            <a class="font-semibold text-amber-700" href="{{ route('media.show', ['type' => $review->media->type, 'externalId' => $review->media->external_id]) }}">{{ $review->media->title }}</a>
            <p class="mt-1">{{ $review->rating }}/5</p>
            @if ($review->content)<p class="mt-2">{{ $review->content }}</p>@endif
        </article>
    @empty
        <p class="rounded bg-stone-100 p-5">Aucune évaluation publiée.</p>
    @endforelse
</div>
@endsection
