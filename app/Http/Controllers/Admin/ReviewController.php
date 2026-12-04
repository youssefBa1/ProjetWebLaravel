<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function destroy(Review $review): RedirectResponse
    {
        $this->authorize('delete', $review);
        DB::transaction(function () use ($review): void {
            $review->delete();
            $review->reports()->where('status', 'pending')->update(['status' => 'resolved']);
        });

        return back()->with('success', 'L’avis a été modéré.');
    }
}
