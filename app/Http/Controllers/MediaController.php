<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchMediaRequest;
use App\Models\Media;
use App\Services\MusicBrainzService;
use App\Services\TmdbService;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function movies(Request $request, TmdbService $tmdb)
    {
        return view('media.index', ['title' => 'Films', 'type' => 'movie', 'results' => $tmdb->discoverMovies($request->string('q')->toString() ?: null)]);
    }

    public function tvShows(Request $request, TmdbService $tmdb)
    {
        return view('media.index', ['title' => 'Séries', 'type' => 'tv_show', 'results' => $tmdb->discoverTvShows($request->string('q')->toString() ?: null)]);
    }

    public function albums(SearchMediaRequest $request, MusicBrainzService $musicbrainz)
    {
        $query = $request->validated('q');

        return view('media.index', ['title' => 'Albums', 'type' => 'album', 'results' => $musicbrainz->searchAlbums($query ?? '')]);
    }

    public function search(SearchMediaRequest $request, TmdbService $tmdb, MusicBrainzService $musicbrainz)
    {
        $data = $request->validated();
        $query = $data['q'] ?? '';
        $type = $data['type'] ?? 'all';
        $results = $type === 'album' ? $musicbrainz->searchAlbums($query) : $tmdb->search($query, $type);

        return view('media.index', ['title' => 'Recherche', 'type' => $type, 'results' => $results, 'query' => $query]);
    }

    public function show(string $type, string $externalId, TmdbService $tmdb, MusicBrainzService $musicbrainz)
    {
        $media = match ($type) {
            'movie' => $tmdb->movie($externalId),
            'tv_show' => $tmdb->tvShow($externalId),
            'album' => $musicbrainz->album($externalId),
            default => null,
        };
        abort_if(! $media, 404);

        $localMedia = Media::where('api_source', $media['api_source'])
            ->where('type', $type)
            ->where('external_id', $externalId)
            ->first();
        $reviewsQuery = $localMedia?->reviews()->with('user')->withCount('likes');
        if ($reviewsQuery && auth()->check()) {
            $reviewsQuery->with(['likes' => fn ($query) => $query->whereKey(auth()->id())]);
        }
        $reviews = $reviewsQuery?->latest()->get() ?? collect();
        $communityRating = $reviews->avg('rating');
        $reviewCount = $reviews->count();
        $userReview = auth()->check() ? $reviews->firstWhere('user_id', auth()->id()) : null;

        return view('media.show', compact('media', 'localMedia', 'reviews', 'communityRating', 'reviewCount', 'userReview'));
    }
}
