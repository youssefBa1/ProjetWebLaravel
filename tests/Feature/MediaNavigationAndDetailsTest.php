<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MediaNavigationAndDetailsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        config(['services.tmdb.api_key' => 'test-key', 'services.tmdb.read_access_token' => null]);
    }

    public function test_guest_can_reach_media_navigation_from_homepage(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee(route('media.movie.index'))
            ->assertSee(route('media.tv.index'))
            ->assertSee(route('media.album.index'))
            ->assertSee(route('media.search'));
    }

    public function test_guest_can_open_every_media_page_from_the_navigation(): void
    {
        Http::fake([
            'api.themoviedb.org/3/discover/movie*' => Http::response(['results' => []], 200),
            'api.themoviedb.org/3/discover/tv*' => Http::response(['results' => []], 200),
            'musicbrainz.org/ws/2/release-group*' => Http::response(['release-groups' => []], 200),
            'api.themoviedb.org/3/search/movie*' => Http::response(['results' => []], 200),
        ]);

        $this->get('/movies')->assertOk();
        $this->get('/tv-shows')->assertOk();
        $this->get('/albums?q=test')->assertOk();
        $this->get('/media/search?q=test&type=movie')->assertOk();
    }

    public function test_albums_discovery_renders_live_shaped_release_groups(): void
    {
        Http::fake([
            'musicbrainz.org/ws/2/release-group*' => Http::response(['release-groups' => [[
                'id' => 'album-discovery-1', 'title' => 'Album découverte', 'primary-type' => 'Album',
            ]]], 200),
            'coverartarchive.org/*' => Http::response('', 404),
        ]);

        $this->get('/albums')->assertOk()->assertSee('Album découverte');
    }

    public function test_album_search_keeps_album_filter_selected_after_submission(): void
    {
        Http::fake(['musicbrainz.org/ws/2/release-group*' => Http::response(['release-groups' => [[
            'id' => 'abbey-road-1', 'title' => 'Abbey Road', 'primary-type' => 'Album',
        ]]], 200)]);

        $this->get('/media/search?q=Abbey+Road&type=album')
            ->assertOk()
            ->assertSee('Abbey Road')
            ->assertSee('value="album" selected', false)
            ->assertSee('name="type"', false);
    }

    public function test_movie_detail_page_renders_with_mocked_tmdb_response(): void
    {
        Http::fake(['api.themoviedb.org/3/movie/101*' => Http::response([
            'id' => 101, 'title' => 'Film detail', 'overview' => 'Resume du film', 'release_date' => '2024-01-02',
            'poster_path' => '/film.jpg', 'vote_average' => 7.5, 'vote_count' => 20,
        ], 200)]);

        $this->get('/media/movie/101')->assertOk()->assertSee('Film detail')->assertSee('Resume du film');
    }

    public function test_tv_detail_page_renders_with_mocked_tmdb_response(): void
    {
        Http::fake(['api.themoviedb.org/3/tv/202*' => Http::response([
            'id' => 202, 'name' => 'Serie detail', 'overview' => 'Resume de la serie', 'first_air_date' => '2023-03-04',
            'poster_path' => '/serie.jpg', 'vote_average' => 8.1, 'vote_count' => 30,
        ], 200)]);

        $this->get('/media/tv_show/202')->assertOk()->assertSee('Serie detail')->assertSee('Resume de la serie');
    }

    public function test_album_detail_page_renders_with_mocked_musicbrainz_and_cover_response(): void
    {
        Http::fake([
            'musicbrainz.org/ws/2/release-group/album-303*' => Http::response([
                'id' => 'album-303', 'title' => 'Album detail', 'first-release-date' => '2001-05-06',
            ], 200),
            'coverartarchive.org/release-group/album-303/front-500' => Http::response('image', 200),
        ]);

        $this->get('/media/album/album-303')->assertOk()->assertSee('Album detail')->assertSee('2001-05-06');
    }

    public function test_media_detail_eager_loads_like_state_without_one_query_per_review(): void
    {
        Http::fake(['api.themoviedb.org/3/movie/101*' => Http::response([
            'id' => 101, 'title' => 'Film avec avis', 'overview' => 'Résumé', 'release_date' => '2024-01-01',
        ], 200)]);
        $media = Media::factory()->create(['external_id' => '101', 'api_source' => 'tmdb', 'type' => 'movie']);
        $author = User::factory()->create();
        $other = User::factory()->create();
        $first = $author->reviews()->create(['media_id' => $media->id, 'rating' => 5]);
        User::factory()->create()->reviews()->create(['media_id' => $media->id, 'rating' => 4]);
        $first->likes()->attach($other->id, ['created_at' => now()]);
        $reviewLikeQueries = 0;
        DB::listen(function (QueryExecuted $query) use (&$reviewLikeQueries): void {
            if (str_contains($query->sql, 'review_likes')) {
                $reviewLikeQueries++;
            }
        });

        $this->get('/media/movie/101')->assertOk()->assertSee('Film avec avis');

        $this->assertLessThanOrEqual(2, $reviewLikeQueries);
    }
}
