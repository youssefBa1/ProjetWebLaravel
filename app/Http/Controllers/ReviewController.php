<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportReviewRequest;
use App\Http\Requests\ReviewRequest;
use App\Models\Media;
use App\Models\Review;
use App\Services\MusicBrainzService;
use App\Services\TmdbService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(ReviewRequest $request, string $type, string $externalId, TmdbService $tmdb, MusicBrainzService $musicbrainz): RedirectResponse
    {
        $media = $this->persistMedia($type, $externalId, $tmdb, $musicbrainz);

        if ($media->reviews()->where('user_id', $request->user()->id)->exists()) {
            return back()->withErrors(['rating' => 'Vous avez déjà évalué ce média.']);
        }

        $request->user()->reviews()->create($request->validated() + ['media_id' => $media->id]);

        return back()->with('success', 'Votre évaluation a été publiée.');
    }

    public function update(ReviewRequest $request, Review $review): RedirectResponse
    {
        $this->authorize('update', $review);
        $review->update($request->validated());

        return back()->with('success', 'Votre évaluation a été mise à jour.');
    }

    public function like(Review $review): RedirectResponse
    {
        $this->authorize('like', $review);
        if (! $review->likes()->where('user_id', auth()->id())->exists()) {
            $review->likes()->attach(auth()->id(), ['created_at' => now()]);
        }

        return back();
    }

    public function unlike(Review $review): RedirectResponse
    {
        $this->authorize('like', $review);
        $review->likes()->detach(auth()->id());

        return back();
    }

    public function report(ReportReviewRequest $request, Review $review): RedirectResponse
    {
        $this->authorize('report', $review);
        if ($review->reports()->where('user_id', auth()->id())->exists()) {
            return back()->withErrors(['reason' => 'Vous avez déjà signalé cet avis.']);
        }

        auth()->user()->reviewReports()->create($request->validated() + ['review_id' => $review->id, 'status' => 'pending']);

        return back()->with('success', 'Le signalement a été transmis à la modération.');
    }

    private function persistMedia(string $type, string $externalId, TmdbService $tmdb, MusicBrainzService $musicbrainz): Media
    {
        $data = match ($type) {
            'movie' => $tmdb->movie($externalId),
            'tv_show' => $tmdb->tvShow($externalId),
            'album' => $musicbrainz->album($externalId),
            default => null,
        };
        abort_if(! $data || empty($data['release_date']), 404);

        return DB::transaction(fn (): Media => Media::updateOrCreate(
            ['api_source' => $data['api_source'], 'type' => $data['type'], 'external_id' => $data['external_id']],
            [
                'title' => $data['title'],
                'description' => $data['description'] ?? '',
                'image_url' => $data['image_url'] ?? '',
                'release_date' => $data['release_date'],
            ],
        ));
    }
}
