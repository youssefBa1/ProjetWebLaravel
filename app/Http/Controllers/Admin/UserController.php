<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', ['users' => User::with('roles')->latest()->paginate(20)]);
    }

    public function ban(User $user): RedirectResponse
    {
        $this->authorize('ban', $user);
        $user->forceFill(['is_banned' => true])->save();

        return back()->with('success', 'Utilisateur banni.');
    }

    public function unban(User $user): RedirectResponse
    {
        $this->authorize('unban', $user);
        $user->forceFill(['is_banned' => false])->save();

        return back()->with('success', 'Utilisateur débanni.');
    }
}
