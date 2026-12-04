<?php

namespace Tests\Feature;

use App\Services\MusicBrainzService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MusicBrainzQualityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
    }

    public function test_artist_match_is_prioritized_and_cards_have_cover_thumbnails(): void
    {
        Http::fake(['musicbrainz.org/ws/2/release-group*' => Http::response(['release-groups' => [
            ['id' => 'wrong', 'title' => 'Michael', 'artist-credit' => [['name' => 'Another Artist']], 'primary-type' => 'Album', 'score' => 100],
            ['id' => 'thriller', 'title' => 'Thriller', 'artist-credit' => [['artist' => ['name' => 'Michael Jackson']]], 'primary-type' => 'Album', 'score' => 80],
        ]], 200)]);

        $results = app(MusicBrainzService::class)->searchAlbums('Michael Jackson');

        $this->assertSame('thriller', $results[0]['external_id']);
        $this->assertSame(['Michael Jackson'], $results[0]['artist_names']);
        $this->assertSame('https://coverartarchive.org/release-group/thriller/front-250', $results[0]['image_url']);
    }

    public function test_album_details_render_artist_metadata_and_tracklist(): void
    {
        Http::fake([
            'musicbrainz.org/ws/2/release-group/detail-1*' => Http::response([
                'id' => 'detail-1', 'title' => 'OK Computer', 'first-release-date' => '1997-05-21',
                'artist-credit' => [['artist' => ['name' => 'Radiohead']]],
                'genres' => [['name' => 'alternative rock']], 'tags' => [['name' => '90s']],
                'releases' => [['media' => [['tracks' => [['title' => 'Airbag'], ['title' => 'Paranoid Android']]]]]],
            ], 200),
            'coverartarchive.org/release-group/detail-1/front-500' => Http::response('image', 200),
        ]);

        $this->get('/media/album/detail-1')
            ->assertOk()
            ->assertSee('Radiohead')
            ->assertSee('alternative rock')
            ->assertSee('90s')
            ->assertSee('Paranoid Android');
    }
}
