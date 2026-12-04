<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function edit()
    {
        return view('account.edit', ['user' => request()->user()]);
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = $request->user();
        Gate::authorize('update', $user);
        $user->update($request->validated());

        return to_route('account.edit')->with('success', 'Profil mis à jour.');
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        $user = $request->user();
        Gate::authorize('update', $user);
        $user->update(['password' => Hash::make($request->validated('password'))]);

        return to_route('account.edit')->with('success', 'Mot de passe mis à jour.');
    }
}
