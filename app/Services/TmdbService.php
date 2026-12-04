<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class TmdbService
{
    public function discoverMovies(?string $query = null): array
    {
        return $query ? $this->search($query, 'movie') : $this->normalizedResults('/discover/movie', 'movie');
    }

    public function discoverTvShows(?string $query = null): array
    {
        return $query ? $this->search($query, 'tv_show') : $this->normalizedResults('/discover/tv', 'tv_show');
    }

    public function search(string $query, string $type = 'all'): array
    {
        if ($type === 'movie' || $type === 'tv_show') {
            $path = $type === 'movie' ? '/search/movie' : '/search/tv';

            return collect($this->request($path, ['query' => $query])['results'] ?? [])
                ->map(fn (array $item): ?array => $this->normalize($item, $type))
                ->filter()->values()->all();
        }

        return collect($this->request('/search/multi', ['query' => $query])['results'] ?? [])
            ->filter(fn (array $item): bool => in_array($item['media_type'] ?? null, ['movie', 'tv'], true))
            ->map(fn (array $item): ?array => $this->normalize($item, ($item['media_type'] ?? '') === 'tv' ? 'tv_show' : 'movie'))
            ->filter()
            ->values()->all();
    }

    public function movie(string $id): ?array
    {
        return $this->normalize($this->request('/movie/'.rawurlencode($id))['data'] ?? null, 'movie');
    }

    private function normalizedResults(string $path, string $type): array
    {
        return collect($this->request($path)['results'] ?? [])
            ->map(fn (array $item): ?array => $this->normalize($item, $type))
            ->filter()->values()->all();
    }

    public function tvShow(string $id): ?array
    {
        return $this->normalize($this->request('/tv/'.rawurlencode($id))['data'] ?? null, 'tv_show');
    }

    private function request(string $path, array $query = []): array
    {
        $token = config('services.tmdb.read_access_token');
        $key = config('services.tmdb.api_key');
        if (! $token && ! $key) {
            return [];
        }

        $query += ['language' => config('services.tmdb.language', 'fr-FR')];
        if ($key) {
            $query['api_key'] = $key;
        }
        $cacheKey = 'tmdb:'.sha1($path.'?'.http_build_query($query));

        return Cache::remember($cacheKey, now()->addSeconds(config('services.tmdb.cache_ttl', 300)), function () use ($path, $query, $token): array {
            try {
                $response = $this->client($token)->get(config('services.tmdb.base_url').$path, $query);

                return $response->successful() ? ['data' => $response->json(), 'results' => $response->json('results', [])] : [];
            } catch (\Throwable) {
                return [];
            }
        });
    }

    private function client(?string $token): PendingRequest
    {
        return Http::acceptJson()->timeout(8)->retry(2, 200, throw: false)->when($token, fn (PendingRequest $http): PendingRequest => $http->withToken($token));
    }

    private function normalize(?array $item, string $type): ?array
    {
        if (! $item) {
            return null;
        }
        $date = $item[$type === 'movie' ? 'release_date' : 'first_air_date'] ?? null;

        return [
            'external_id' => (string) ($item['id'] ?? ''), 'api_source' => 'tmdb', 'type' => $type,
            'title' => $item['title'] ?? $item['name'] ?? '', 'description' => $item['overview'] ?? null,
            'image_url' => isset($item['poster_path']) ? 'https://image.tmdb.org/t/p/w500'.$item['poster_path'] : null,
            'release_date' => is_string($date) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? $date : null,
            'external_rating' => $item['vote_average'] ?? null, 'external_vote_count' => $item['vote_count'] ?? null,
        ];
    }
}
