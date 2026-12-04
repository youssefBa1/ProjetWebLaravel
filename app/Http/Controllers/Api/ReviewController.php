<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApiReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        return ReviewResource::collection(Review::with(['user', 'media'])->latest()->paginate(20));
    }

    public function show(Review $review): ReviewResource
    {
        return new ReviewResource($review->load(['user', 'media']));
    }

    public function store(ApiReviewRequest $request)
    {
        $data = $request->validated();
        if (Review::where('user_id', $request->user()->id)->where('media_id', $data['media_id'])->exists()) {
            abort(422, 'Vous avez déjà évalué ce média.');
        }
        $review = $request->user()->reviews()->create($data);

        return (new ReviewResource($review->load(['user', 'media'])))->response()->setStatusCode(201);
    }

    public function update(ApiReviewRequest $request, Review $review): ReviewResource
    {
        $this->authorize('update', $review);
        $review->update($request->safe()->only(['rating', 'content']));

        return new ReviewResource($review->load(['user', 'media']));
    }
}
