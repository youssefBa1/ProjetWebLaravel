@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('content')
<div class="space-y-6"><h1 class="text-3xl font-semibold">Utilisateurs</h1>
    <div class="space-y-3">@foreach ($users as $user)<article class="flex flex-wrap items-center justify-between gap-3 rounded border bg-white p-4"><div><strong>{{ $user->name }}</strong><span class="ml-2 text-sm text-stone-500">{{ $user->email }}</span>@if($user->is_banned)<span class="ml-2 text-red-700">Banni</span>@endif</div>@if(!$user->hasRole('admin')) @if($user->is_banned)<form method="POST" action="{{ route('admin.users.unban', $user) }}">@csrf @method('PATCH')<button class="rounded border px-3 py-1">Débannir</button></form>@else<form method="POST" action="{{ route('admin.users.ban', $user) }}">@csrf @method('PATCH')<button class="rounded bg-red-700 px-3 py-1 text-white">Bannir</button></form>@endif @endif</article>@endforeach</div>
    {{ $users->links() }}
</div>
@endsection
