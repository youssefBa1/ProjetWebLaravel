<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View
    {
        $user = auth()->user();
        $reviews = $user->reviews()->with('media')->withCount('likes')->latest()->get();

        return view('profile.show', compact('user', 'reviews'));
    }
}
