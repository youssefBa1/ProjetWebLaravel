@extends('layouts.app')
@section('title', 'Administration')
@section('content')
<div class="space-y-7"><div><p class="cp-eyebrow">Espace sécurisé</p><h1 class="mt-2 text-4xl font-black text-white">Administration</h1><p class="mt-2 text-[#a6a19a]">Espace de modération protégé.</p></div><div class="flex flex-wrap gap-3"><a class="cp-button" href="{{ route('admin.reports.index') }}">Signalements ({{ $pendingReports }})</a><a class="cp-button-ghost" href="{{ route('admin.users.index') }}">Utilisateurs ({{ $usersCount }})</a><a class="cp-button-ghost" href="{{ route('admin.products.index') }}">Produits</a></div></div>
@endsection
