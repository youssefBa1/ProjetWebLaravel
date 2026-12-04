@extends('layouts.app')

@section('title', 'Administration')

@section('content')
<div class="space-y-4">
    <h1 class="text-3xl font-semibold">Administration</h1>
    <p class="text-stone-600">Espace de modération protégé.</p>
    <div class="flex flex-wrap gap-3">
        <a class="rounded bg-slate-900 px-4 py-2 text-white" href="{{ route('admin.reports.index') }}">Signalements ({{ $pendingReports }})</a>
        <a class="rounded border px-4 py-2" href="{{ route('admin.users.index') }}">Utilisateurs ({{ $usersCount }})</a>
        <a class="rounded border px-4 py-2" href="{{ route('admin.products.index') }}">Produits</a>
    </div>
</div>
@endsection
