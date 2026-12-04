<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MusicBrainzService
{
    public function searchAlbums(string $query = ''): array
    {
        $term = $this->escapeSearchTerm($query);
        $artistTerms = collect(preg_split('/\s+/', $term, -1, PREG_SPLIT_NO_EMPTY))
            ->reject(fn (string $word): bool => in_array(mb_strtolower($word), ['the', 'and', 'of'], true))
            ->map(fn (string $word): string => 'artist:'.$word)
            ->implode(' AND ');
        $artistClause = $artistTerms !== '' ? '('.$artistTerms.') OR ' : '';
        $musicBrainzQuery = $term === ''
            ? 'primarytype:album'
            : '('.$artistClause.'releasegroup:"'.$term.'") AND primarytype:album';

        $data = $this->request('/release-group', ['query' => $musicBrainzQuery, 'limit' => 50, 'fmt' => 'json']);

        $searchTerms = collect(preg_split('/\s+/', mb_strtolower(trim($query)), -1, PREG_SPLIT_NO_EMPTY))
            ->reject(fn (string $word): bool => in_array($word, ['the', 'and', 'of'], true));

        return collect($data['release-groups'] ?? [])
            ->filter(fn (array $item): bool => ! isset($item['primary-type']) || strtolower((string) $item['primary-type']) === 'album')
            ->map(fn (array $item): array => $this->normalize($item, $query))
            ->filter(function (array $item) use ($searchTerms): bool {
                if ($searchTerms->isEmpty()) {
                    return true;
                }
                $title = mb_strtolower($item['title']);
                $artists = mb_strtolower(implode(' ', $item['artist_names']));

                return $searchTerms->every(fn (string $term): bool => str_contains($title, $term))
                    || $searchTerms->every(fn (string $term): bool => str_contains($artists, $term));
            })
            ->unique('external_id')
            ->sortByDesc('search_relevance')
            ->values()
            ->map(function (array $item): array {
                unset($item['search_relevance']);

                return $item;
            })
            ->all();
    }

    public function album(string $id): ?array
    {
        $item = $this->request('/release-group/'.rawurlencode($id), ['inc' => 'artist-credits+genres+tags+releases', 'fmt' => 'json']);
        if (! $item || ! isset($item['id'])) {
            return null;
        }
        $normalized = $this->normalize($item);
        $release = collect($item['releases'] ?? [])->first();
        $normalized['tracks'] = $this->tracksFromRelease($release ?? []);
        if ($normalized['tracks'] === [] && isset($release['id'])) {
            usleep(1_100_000);
            $releaseDetails = $this->request('/release/'.rawurlencode($release['id']), ['inc' => 'media+recordings', 'fmt' => 'json']);
            $normalized['tracks'] = $this->tracksFromRelease($releaseDetails);
        }
        $coverUrl = $this->coverUrl($id, 'front-500');
        try {
            $cover = Http::timeout(8)->get($coverUrl);
        } catch (\Throwable $exception) {
            Log::warning('Cover Art Archive request exception', ['mbid' => $id, 'exception' => $exception::class]);
            $cover = null;
        }
        if ($cover && ! $cover->successful()) {
            Log::warning('Cover Art Archive request failed', ['status' => $cover->status(), 'mbid' => $id]);
        }
        $normalized['image_url'] = $cover?->successful()
            ? $coverUrl
            : null;

        return $normalized;
    }

    private function request(string $path, array $query): array
    {
        $cacheKey = 'musicbrainz:v2:'.sha1($path.'?'.http_build_query($query));

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey, []);
        }

        if (! app()->environment('testing') && Cache::has('musicbrainz:v2:rate-limit')) {
            Log::notice('MusicBrainz request skipped by local rate limiter', ['path' => $path]);

            return [];
        }

        if (! app()->environment('testing')) {
            Cache::put('musicbrainz:v2:rate-limit', true, 1);
        }

        try {
            $client = Http::acceptJson()->withUserAgent(config('services.musicbrainz.user_agent'))->timeout(10);
            $url = config('services.musicbrainz.base_url').$path;
            $response = $client->get($url, $query);
            if (! app()->environment('testing') && in_array($response->status(), [429, 500, 502, 503, 504], true)) {
                sleep(1);
                $response = $client->get($url, $query);
            }
            if (! $response->successful()) {
                Log::warning('MusicBrainz request failed', [
                    'path' => $path,
                    'status' => $response->status(),
                    'body' => Str::limit($response->body(), 300),
                ]);

                return [];
            }

            $data = $response->json() ?? [];
            Cache::put($cacheKey, $data, now()->addSeconds(config('services.musicbrainz.cache_ttl', 900)));

            return $data;
        } catch (\Throwable $exception) {
            Log::warning('MusicBrainz request exception', [
                'path' => $path,
                'exception' => $exception::class,
                'message' => Str::limit($exception->getMessage(), 300),
            ]);

            return [];
        }
    }

    private function normalize(array $item, string $searchTerm = ''): array
    {
        $date = $item['first-release-date'] ?? null;
        $artists = collect($item['artist-credit'] ?? [])
            ->map(fn (array $credit): ?string => $credit['name'] ?? ($credit['artist']['name'] ?? null))
            ->filter()
            ->values()
            ->all();
        $title = (string) ($item['title'] ?? '');
        $artistText = implode(' ', $artists);
        $normalizedSearch = mb_strtolower(trim($searchTerm));
        $relevance = min(1000, (int) ($item['score'] ?? 0));
        if ($normalizedSearch !== '') {
            if (mb_strtolower($title) === $normalizedSearch) {
                $relevance += 100000;
            }
            if (mb_strtolower($artistText) === $normalizedSearch) {
                $relevance += 90000;
            }
            if (str_contains(mb_strtolower($title), $normalizedSearch)) {
                $relevance += 10000;
            }
            if (str_contains(mb_strtolower($artistText), $normalizedSearch)) {
                $relevance += 9000;
            }
        }

        return [
            'external_id' => (string) ($item['id'] ?? ''), 'api_source' => 'musicbrainz', 'type' => 'album',
            'title' => $title, 'artist_names' => $artists,
            'description' => null, 'image_url' => isset($item['id']) ? $this->coverUrl($item['id'], 'front-250') : null,
            'release_date' => is_string($date) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? $date : null,
            'release_date_raw' => $date,
            'genres' => collect($item['genres'] ?? [])->pluck('name')->filter()->values()->all(),
            'tags' => collect($item['tags'] ?? [])->pluck('name')->filter()->values()->all(),
            'tracks' => [], 'external_rating' => null, 'external_vote_count' => null,
            'search_relevance' => $relevance,
        ];
    }

    private function coverUrl(string $id, string $size): string
    {
        return config('services.cover_art_archive.base_url').'/release-group/'.rawurlencode($id).'/'.$size;
    }

    private function tracksFromRelease(array $release): array
    {
        return collect($release['media'] ?? [])
            ->flatMap(fn (array $medium): array => $medium['track-list'] ?? ($medium['tracks'] ?? []))
            ->map(fn (array $track): ?string => $track['title'] ?? ($track['recording']['title'] ?? null))
            ->filter()
            ->values()
            ->all();
    }

    private function escapeSearchTerm(string $term): string
    {
        return trim(str_replace(['\\', '"'], ['\\\\', '\\"'], $term));
    }
}
