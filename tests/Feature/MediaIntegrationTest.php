<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Services\MusicBrainzService;
use App\Services\TmdbService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MediaIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        config(['services.tmdb.api_key' => 'test-key', 'services.tmdb.read_access_token' => null]);
    }

    public function test_tmdb_search_is_normalized_without_mixing_external_rating_into_media_fields(): void
    {
        Http::fake(['api.themoviedb.org/3/search/movie*' => Http::response(['results' => [[
            'id' => 11, 'title' => 'Film test', 'overview' => 'Résumé', 'poster_path' => '/poster.jpg',
            'release_date' => '2025-02-03', 'vote_average' => 8.2, 'vote_count' => 100,
        ]]], 200)]);

        $result = app(TmdbService::class)->search('Film test', 'movie')[0];

        $this->assertSame(['external_id' => '11', 'api_source' => 'tmdb', 'type' => 'movie', 'title' => 'Film test', 'description' => 'Résumé', 'image_url' => 'https://image.tmdb.org/t/p/w500/poster.jpg', 'release_date' => '2025-02-03', 'external_rating' => 8.2, 'external_vote_count' => 100], $result);
    }

    public function test_missing_tmdb_metadata_is_not_invented(): void
    {
        Http::fake(['api.themoviedb.org/3/movie/12*' => Http::response(['id' => 12, 'title' => 'Sans affiche', 'release_date' => '2025'], 200)]);

        $result = app(TmdbService::class)->movie('12');

        $this->assertNull($result['description']);
        $this->assertNull($result['image_url']);
        $this->assertNull($result['release_date']);
    }

    public function test_musicbrainz_uses_release_groups_and_keeps_partial_dates_partial(): void
    {
        Http::fake([
            'musicbrainz.org/ws/2/release-group/mbid-1*' => Http::response(['id' => 'mbid-1', 'title' => 'Album test', 'first-release-date' => '1999-04'], 200),
            'musicbrainz.org/ws/2/release-group*' => Http::response(['release-groups' => [['id' => 'mbid-1', 'title' => 'Album test', 'first-release-date' => '1999-04']]], 200),
            'coverartarchive.org/release-group/mbid-1/front-500' => Http::response('image', 200),
        ]);

        $result = app(MusicBrainzService::class)->searchAlbums('Album test')[0];
        $detail = app(MusicBrainzService::class)->album('mbid-1');

        $this->assertSame('album', $result['type']);
        $this->assertNull($result['release_date']);
        $this->assertSame('https://coverartarchive.org/release-group/mbid-1/front-500', $detail['image_url']);
    }

    public function test_provider_error_and_missing_credentials_fail_gracefully(): void
    {
        Http::fake(['api.themoviedb.org/*' => Http::response([], 503)]);
        $this->assertSame([], app(TmdbService::class)->search('test', 'movie'));

        config(['services.tmdb.api_key' => null, 'services.tmdb.read_access_token' => null]);
        $this->assertSame([], app(TmdbService::class)->discoverMovies());
    }

    public function test_media_database_identity_is_unique_and_update_or_create_is_idempotent(): void
    {
        $attributes = ['api_source' => 'tmdb', 'type' => 'movie', 'external_id' => '44'];
        $values = ['title' => 'Film local', 'description' => 'Description', 'image_url' => 'https://example.test/poster.jpg', 'release_date' => '2025-01-01'];
        $first = Media::updateOrCreate($attributes, $values);
        $second = Media::updateOrCreate($attributes, ['title' => 'Film local modifié'] + $values);

        $this->assertSame($first->id, $second->id);
        $this->assertDatabaseCount('media', 1);
        $this->assertSame('Film local modifié', $second->fresh()->title);
    }
}
